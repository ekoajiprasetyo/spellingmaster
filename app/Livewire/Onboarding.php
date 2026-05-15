<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\GameSession;
use App\Models\Word;
use Livewire\Component;
use Livewire\Attributes\Validate;

class Onboarding extends Component
{
    public int $step = 1;

    #[Validate('required|min:2|max:60')]
    public string $studentName = '';

    public string $avatar = 'blaze';

    #[Validate('required|exists:categories,id')]
    public ?int $categoryId = null;

    #[Validate('required|in:practice,exam')]
    public string $mode = 'practice';

    public ?int $questionCount = null;

    public array $categories = [];
    /** Avatar characters - each has id, name, trait, color, and illustration path */
    public function getAvatarsProperty(): array
    {
        return [
            [
                'id'    => 'blaze',
                'name'  => 'Blaze Ranger',
                'trait' => 'Fearless',
                'color' => '#FF6B35',
                'bg'    => 'rgba(255,107,53,0.15)',
                'image' => 'images/avatars/blaze-ranger.svg',
            ],
            [
                'id'    => 'echo',
                'name'  => 'Echo Orbit',
                'trait' => 'Swift',
                'color' => '#00F5D4',
                'bg'    => 'rgba(0,245,212,0.12)',
                'image' => 'images/avatars/echo-orbit.svg',
            ],
            [
                'id'    => 'nova',
                'name'  => 'Nova Scout',
                'trait' => 'Curious',
                'color' => '#A78BFA',
                'bg'    => 'rgba(167,139,250,0.12)',
                'image' => 'images/avatars/nova-scout.svg',
            ],
            [
                'id'    => 'byte',
                'name'  => 'Byte Bot',
                'trait' => 'Brilliant',
                'color' => '#34D399',
                'bg'    => 'rgba(52,211,153,0.12)',
                'image' => 'images/avatars/byte-bot.svg',
            ],
            [
                'id'    => 'zen',
                'name'  => 'Zen Mystic',
                'trait' => 'Calm',
                'color' => '#F472B6',
                'bg'    => 'rgba(244,114,182,0.12)',
                'image' => 'images/avatars/zen-mystic.svg',
            ],
            [
                'id'    => 'ace',
                'name'  => 'Ace Champion',
                'trait' => 'Victorious',
                'color' => '#FBBF24',
                'bg'    => 'rgba(251,191,36,0.12)',
                'image' => 'images/avatars/ace-champion.svg',
            ],
        ];
    }

    public function mount(): void
    {
        $this->studentName = (string) session('onboarding_student_name', $this->studentName);
        $this->avatar = (string) session('player_avatar', $this->avatar);
        $requestedStep = (int) session('onboarding_step', 1);

        $this->categories = Category::where('is_active', true)
            ->withCount([
                'words as playable_word_count' => fn ($query) => $query->playable(),
            ])
            ->orderBy('name')
            ->get()
            ->map(fn ($c) => [
                'id'         => $c->id,
                'name'       => $c->name,
                'description'=> $c->description,
                'color'      => $c->color,
                'word_count' => $c->playable_word_count,
            ])
            ->toArray();

        if ($requestedStep >= 2 && trim($this->studentName) !== '') {
            $this->step = min($requestedStep, 3);
        }

        session()->forget([
            'onboarding_student_name',
            'onboarding_step',
        ]);
    }

    public function selectAvatar(string $id): void
    {
        $this->avatar = $id;
    }

    public function goToStep2(): void
    {
        $this->validateOnly('studentName');
        $this->step = 2;
    }

    public function goToStep3(): void
    {
        $this->validateOnly('categoryId');

        if ($this->maxQuestionCount < 1) {
            $this->addError('categoryId', 'This category has no playable words yet.');
            return;
        }

        $this->step = 3;
    }

    public function updatedCategoryId(): void
    {
        $this->resetErrorBag('categoryId');
        $this->questionCount = null;
    }

    public function goBack(): void
    {
        if ($this->step > 1) $this->step--;
    }

    public function startSession(): void
    {
        $this->validate();

        $maxQuestionCount = $this->maxQuestionCount;

        if ($maxQuestionCount < 1) {
            $this->addError('questionCount', 'This category has no playable words yet.');
            return;
        }

        $questionCount = max(1, min((int) $this->questionCount, $maxQuestionCount));
        $wordIds = Word::where('category_id', $this->categoryId)
            ->playable()
            ->inRandomOrder()
            ->limit($questionCount)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (count($wordIds) !== $questionCount) {
            $this->addError('questionCount', 'The available words changed. Please review the number of questions.');
            $this->questionCount = min($questionCount, count($wordIds));
            return;
        }

        $session = GameSession::create([
            'student_name' => trim($this->studentName),
            'category_id'  => $this->categoryId,
            'mode'         => $this->mode,
            'word_ids'     => $wordIds,
            'total_words'  => $questionCount,
            'started_at'   => now(),
        ]);

        session([
            'active_game_session' => $session->id,
            'player_avatar'       => $this->avatar,
        ]);

        $this->redirectRoute('game.play', ['session' => $session->id]);
    }

    public function render()
    {
        return view('livewire.onboarding')
            ->layout('layouts.game');
    }

    public function getMaxQuestionCountProperty(): int
    {
        if (! $this->categoryId) {
            return 0;
        }

        $category = collect($this->categories)->firstWhere('id', $this->categoryId);

        return (int) ($category['word_count'] ?? 0);
    }

    protected function rules(): array
    {
        return [
            'studentName' => 'required|min:2|max:60',
            'categoryId' => 'required|exists:categories,id',
            'mode' => 'required|in:practice,exam',
            'questionCount' => 'required|integer|min:1|max:' . max(1, $this->maxQuestionCount),
        ];
    }
}


