<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use App\Services\TtsService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class CreateWord extends CreateRecord
{
    protected static string $resource = WordResource::class;

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(
            '<span style="display:inline-flex;align-items:center;gap:0.5rem;">'
            . '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:2rem;height:2rem;flex-shrink:0;">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />'
            . '</svg>'
            . 'Create Word'
            . '</span>'
        );
    }

    public function generateAudioFromForm(): void
    {
        $this->authorizeAccess();

        $data = $this->form->getState();
        $data = $this->mutateFormDataBeforeCreate($data);

        $this->record = $this->handleRecordCreation($data);
        $this->form->model($this->getRecord())->saveRelationships();

        $record = $this->getRecord()->refresh();
        $success = app(TtsService::class)->generateForWord($record);

        $notification = Notification::make()
            ->title($success ? 'Word saved and audio generated' : 'Word saved, but audio generation failed')
            ->body($success
                ? '"' . $record->word . '" is ready to review on the edit page.'
                : 'The word was saved. Check the server log, then try generating audio again from edit.'
            );

        if ($success) {
            $notification->success();
        } else {
            $notification->danger();
        }

        $notification->send();

        $this->redirect($this->getResource()::getUrl('edit', ['record' => $record]));
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
