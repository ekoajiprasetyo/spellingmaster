<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use App\Services\TtsService;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

class EditWord extends EditRecord
{
    protected static string $resource = WordResource::class;

    public function getTitle(): string|Htmlable
    {
        return new HtmlString(
            '<span style="display:inline-flex;align-items:center;gap:0.5rem;">'
            . '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:2rem;height:2rem;flex-shrink:0;">'
            . '<path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />'
            . '</svg>'
            . 'Edit Word'
            . '</span>'
        );
    }

    public function generateAudioFromForm(): void
    {
        $this->save(shouldRedirect: false, shouldSendSavedNotification: false);

        $record = $this->getRecord()->refresh();
        $success = app(TtsService::class)->generateForWord($record);

        $this->fillFormWithDataAndCallHooks($record->refresh());

        if ($success) {
            Notification::make()
                ->title('Audio generated and published')
                ->body('"' . $record->word . '" has a fresh audio file now.')
                ->success()
                ->send();

            return;
        }

        Notification::make()
            ->title('Audio generation failed')
            ->body('The latest word changes were saved. Check the server log and try again.')
            ->danger()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->icon('heroicon-o-trash'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
