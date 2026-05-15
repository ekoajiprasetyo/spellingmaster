<?php

namespace App\Livewire;

use App\Models\GameSession;
use App\Models\SessionAnswer;
use App\Models\Word;
use Livewire\Component;

/**
 * Phase 3 spelling game component.
 *
 * Livewire owns persisted session state, scoring, and answer validation.
 * Alpine owns fast browser interactions: audio, STT, letter chips, and feedback.
 */
class SpellingGame extends Component
{
    public GameSession $gameSession;
    public string $mode = 'practice';
    public string $avatarId = 'blaze';
    public string $studentName = '';
    public string $categoryName = '';

    public array $wordIds = [];
    public int $currentIndex = 0;
    public int $totalWords = 0;

    public int $currentWordId = 0;
    public string $currentWordText = '';
    public string $currentWordAudioUrl = '';
    public string $currentWordDefinition = '';

    public int $score = 0;
    public int $streak = 0;
    public int $bestStreak = 0;
    public int $correctCount = 0;

    public bool $gameOver = false;
    public bool $answerSubmitted = false;
    public array $wrongAnswers = [];
    public array $leaderboard = [];
    public ?int $playerLeaderboardRank = null;

    public const WORDS_PER_SESSION = 10;
    public const POINTS_CORRECT = 10;

    public function mount(GameSession $session): void
    {
        session(['active_game_session' => $session->id]);

        $this->gameSession = $session;
        $this->mode = $session->mode;
        $this->avatarId = session('player_avatar', 'blaze');
        $this->studentName = $session->student_name;
        $this->categoryName = $session->category?->name ?? 'Unknown';

        if ($session->ended_at) {
            $this->restoreFinishedSession($session);
            return;
        }

        $this->wordIds = $this->resolveSessionWordIds($session);
        $this->totalWords = count($this->wordIds);
        $this->currentIndex = min((int) $session->current_index, max($this->totalWords - 1, 0));

        if ($this->totalWords === 0) {
            session()->flash('error', 'No published words found in this category. Ask your admin to add words.');
            $this->redirectRoute('onboarding');
            return;
        }

        $this->score = (int) $session->score;
        $this->correctCount = (int) $session->correct_count;
        $this->bestStreak = (int) $session->best_streak;
        $this->streak = $this->calculateCurrentStreak($session);
        $this->wrongAnswers = $this->loadWrongAnswers($session);

        $this->loadCurrentWord();
    }

    public function validateAnswer(string $studentAnswer, int $playCount = 1): void
    {
        if ($this->gameOver || $this->answerSubmitted || $this->currentWordId === 0) {
            return;
        }

        $alreadyAnswered = SessionAnswer::where('session_id', $this->gameSession->id)
            ->where('word_id', $this->currentWordId)
            ->exists();

        if ($alreadyAnswered) {
            $this->answerSubmitted = true;
            return;
        }

        $studentAnswer = strtoupper(trim($studentAnswer));
        $correctAnswer = strtoupper(trim($this->currentWordText));
        $isCorrect = $studentAnswer === $correctAnswer;

        SessionAnswer::create([
            'session_id' => $this->gameSession->id,
            'word_id' => $this->currentWordId,
            'student_answer' => $studentAnswer,
            'is_correct' => $isCorrect,
            'play_count' => max(1, $playCount),
        ]);

        if ($isCorrect) {
            $this->score += self::POINTS_CORRECT;
            $this->streak++;
            $this->correctCount++;
            $this->bestStreak = max($this->bestStreak, $this->streak);
        } else {
            $this->wrongAnswers[] = [
                'word' => $this->currentWordText,
                'studentAnswer' => $studentAnswer,
            ];
            $this->streak = 0;
        }

        $this->gameSession->update([
            'score' => $this->score,
            'correct_count' => $this->correctCount,
            'best_streak' => $this->bestStreak,
        ]);

        $this->answerSubmitted = true;

        $this->dispatch(
            'answer-validated',
            correct: $isCorrect,
            correctWord: $correctAnswer,
            score: $this->score,
            streak: $this->streak,
        );
    }

    public function skipCurrentWord(int $playCount = 0): void
    {
        if (
            $this->mode !== 'exam' ||
            $this->gameOver ||
            $this->answerSubmitted ||
            $this->currentWordId === 0
        ) {
            return;
        }

        $alreadyAnswered = SessionAnswer::where('session_id', $this->gameSession->id)
            ->where('word_id', $this->currentWordId)
            ->exists();

        if ($alreadyAnswered) {
            $this->answerSubmitted = true;
            return;
        }

        SessionAnswer::create([
            'session_id' => $this->gameSession->id,
            'word_id' => $this->currentWordId,
            'student_answer' => '',
            'is_correct' => false,
            'play_count' => max(0, $playCount),
        ]);

        $this->wrongAnswers[] = [
            'word' => $this->currentWordText,
            'studentAnswer' => '',
        ];
        $this->streak = 0;

        $this->gameSession->update([
            'score' => $this->score,
            'correct_count' => $this->correctCount,
            'best_streak' => $this->bestStreak,
        ]);

        $this->answerSubmitted = true;
        $this->nextWord();
    }

    public function nextWord(): void
    {
        if ($this->gameOver || ! $this->answerSubmitted) {
            return;
        }

        $this->currentIndex++;

        $this->gameSession->update([
            'current_index' => $this->currentIndex,
        ]);

        if ($this->currentIndex >= $this->totalWords) {
            $this->endSession();
            return;
        }

        $this->loadCurrentWord();

        $this->dispatch(
            'word-loaded',
            audioUrl: $this->currentWordAudioUrl,
            definition: $this->currentWordDefinition,
        );
    }

    public function playAgain(): void
    {
        $questionCount = max(1, (int) $this->gameSession->total_words);
        $wordIds = Word::where('category_id', $this->gameSession->category_id)
            ->playable()
            ->inRandomOrder()
            ->limit($questionCount)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        if (count($wordIds) < 1) {
            session([
                'onboarding_student_name' => $this->studentName,
                'player_avatar' => $this->avatarId,
                'onboarding_step' => 2,
            ]);

            session()->flash('error', 'This category has no playable words right now. Please choose another category.');
            $this->redirectRoute('onboarding');
            return;
        }

        $session = GameSession::create([
            'student_name' => $this->studentName,
            'category_id' => $this->gameSession->category_id,
            'mode' => $this->mode,
            'word_ids' => $wordIds,
            'total_words' => count($wordIds),
            'started_at' => now(),
        ]);

        session([
            'active_game_session' => $session->id,
            'player_avatar' => $this->avatarId,
        ]);

        $this->redirectRoute('game.play', ['session' => $session->id]);
    }

    public function changeCategory(): void
    {
        session([
            'onboarding_student_name' => $this->studentName,
            'player_avatar' => $this->avatarId,
            'onboarding_step' => 2,
        ]);

        $this->redirectRoute('onboarding');
    }

    public function exitGame(): void
    {
        if ($this->gameOver) {
            return;
        }

        $this->endSession();
    }

    protected function resolveSessionWordIds(GameSession $session): array
    {
        $savedWordIds = $session->word_ids;

        if (is_array($savedWordIds) && count($savedWordIds) > 0) {
            return array_values(array_map('intval', $savedWordIds));
        }

        $wordIds = Word::where('category_id', $session->category_id)
            ->playable()
            ->inRandomOrder()
            ->limit(self::WORDS_PER_SESSION)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $session->update([
            'word_ids' => $wordIds,
            'current_index' => 0,
            'total_words' => count($wordIds),
        ]);

        return $wordIds;
    }

    protected function loadCurrentWord(): void
    {
        $this->answerSubmitted = false;
        $wordId = $this->wordIds[$this->currentIndex] ?? null;

        if (! $wordId) {
            $this->endSession();
            return;
        }

        $word = Word::find($wordId);

        if (! $word) {
            $this->currentIndex++;
            $this->gameSession->update(['current_index' => $this->currentIndex]);
            $this->loadCurrentWord();
            return;
        }

        $this->currentWordId = $word->id;
        $this->currentWordText = $word->word;
        $this->currentWordAudioUrl = $word->audio_url ?? '';
        $this->currentWordDefinition = $word->definition ?? '';
    }

    protected function endSession(): void
    {
        $this->gameSession->update([
            'score' => $this->score,
            'correct_count' => $this->correctCount,
            'best_streak' => $this->bestStreak,
            'current_index' => $this->totalWords,
            'ended_at' => now(),
        ]);

        session()->forget('active_game_session');
        $this->gameOver = true;
        $this->loadLeaderboard();
    }

    protected function restoreFinishedSession(GameSession $session): void
    {
        $this->wordIds = is_array($session->word_ids) ? array_values($session->word_ids) : [];
        $this->totalWords = (int) $session->total_words;
        $this->currentIndex = max($this->totalWords - 1, 0);
        $this->score = (int) $session->score;
        $this->correctCount = (int) $session->correct_count;
        $this->bestStreak = (int) $session->best_streak;
        $this->wrongAnswers = $this->loadWrongAnswers($session);
        $this->gameOver = true;
        $this->loadLeaderboard();
    }

    protected function loadWrongAnswers(GameSession $session): array
    {
        return $session->answers()
            ->where('is_correct', false)
            ->with('word')
            ->get()
            ->map(fn (SessionAnswer $answer) => [
                'word' => $answer->word?->word ?? '',
                'studentAnswer' => $answer->student_answer ?? '',
            ])
            ->toArray();
    }

    protected function calculateCurrentStreak(GameSession $session): int
    {
        $answers = $session->answers()
            ->orderByDesc('id')
            ->get(['is_correct']);

        $streak = 0;

        foreach ($answers as $answer) {
            if (! $answer->is_correct) {
                break;
            }

            $streak++;
        }

        return $streak;
    }

    protected function loadLeaderboard(): void
    {
        $rows = GameSession::query()
            ->whereNotNull('ended_at')
            ->select('student_name')
            ->selectRaw('MAX(score) as best_score')
            ->selectRaw('MAX(correct_count) as best_correct_count')
            ->groupBy('student_name')
            ->orderByDesc('best_score')
            ->orderByDesc('best_correct_count')
            ->orderBy('student_name')
            ->limit(15)
            ->get();

        $this->leaderboard = $rows
            ->values()
            ->map(function (GameSession $row, int $index): array {
                return [
                    'rank' => $index + 1,
                    'student_name' => (string) $row->student_name,
                    'score' => (int) $row->best_score,
                    'correct_count' => (int) $row->best_correct_count,
                ];
            })
            ->all();

        $playerRow = collect($this->leaderboard)
            ->firstWhere('student_name', $this->studentName);

        $this->playerLeaderboardRank = $playerRow['rank'] ?? null;
    }

    public function render()
    {
        return view('livewire.spelling-game')
            ->layout('layouts.game');
    }
}
