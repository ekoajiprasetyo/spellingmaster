<?php

namespace Tests\Feature;

use App\Livewire\Onboarding;
use App\Livewire\SpellingGame;
use App\Models\Category;
use App\Models\GameSession;
use App\Models\SessionAnswer;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SpellingGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_game_session_persists_word_order_after_mount(): void
    {
        $category = Category::create([
            'name' => 'Animals',
            'color' => '#00F5D4',
            'is_active' => true,
        ]);

        $words = collect(['bird', 'dolphin', 'giraffe'])
            ->map(fn (string $word) => Word::create([
                'category_id' => $category->id,
                'word' => $word,
                'difficulty' => 'easy',
                'audio_path' => "audio/words/{$word}.mp3",
                'audio_status' => 'published',
                'is_published' => true,
            ]));

        $session = GameSession::create([
            'student_name' => 'Alya',
            'category_id' => $category->id,
            'mode' => 'practice',
            'started_at' => now(),
        ]);

        Livewire::test(SpellingGame::class, ['session' => $session]);

        $session->refresh();

        $this->assertCount(3, $session->word_ids);
        $this->assertEqualsCanonicalizing($words->pluck('id')->all(), $session->word_ids);
        $this->assertSame(3, $session->total_words);

        Livewire::test(SpellingGame::class, ['session' => $session])
            ->assertSet('wordIds', $session->word_ids);
    }

    public function test_answer_can_only_be_submitted_once_for_current_word(): void
    {
        $category = Category::create([
            'name' => 'Animals',
            'color' => '#00F5D4',
            'is_active' => true,
        ]);

        $word = Word::create([
            'category_id' => $category->id,
            'word' => 'bird',
            'difficulty' => 'easy',
            'audio_path' => 'audio/words/bird.mp3',
            'audio_status' => 'published',
            'is_published' => true,
        ]);

        $session = GameSession::create([
            'student_name' => 'Alya',
            'category_id' => $category->id,
            'mode' => 'practice',
            'word_ids' => [$word->id],
            'total_words' => 1,
            'started_at' => now(),
        ]);

        Livewire::test(SpellingGame::class, ['session' => $session])
            ->call('validateAnswer', 'BIRD', 1)
            ->call('validateAnswer', 'BIRD', 1)
            ->assertSet('score', SpellingGame::POINTS_CORRECT)
            ->assertSet('correctCount', 1);

        $this->assertSame(1, SessionAnswer::count());
    }

    public function test_exam_mode_can_skip_current_word_and_move_forward(): void
    {
        $category = Category::create([
            'name' => 'Animals',
            'color' => '#00F5D4',
            'is_active' => true,
        ]);

        $firstWord = Word::create([
            'category_id' => $category->id,
            'word' => 'bird',
            'difficulty' => 'easy',
            'audio_path' => 'audio/words/bird.mp3',
            'audio_status' => 'published',
            'is_published' => true,
        ]);

        $secondWord = Word::create([
            'category_id' => $category->id,
            'word' => 'eagle',
            'difficulty' => 'easy',
            'audio_path' => 'audio/words/eagle.mp3',
            'audio_status' => 'published',
            'is_published' => true,
        ]);

        $session = GameSession::create([
            'student_name' => 'Alya',
            'category_id' => $category->id,
            'mode' => 'exam',
            'word_ids' => [$firstWord->id, $secondWord->id],
            'total_words' => 2,
            'started_at' => now(),
        ]);

        Livewire::test(SpellingGame::class, ['session' => $session])
            ->call('skipCurrentWord', 1)
            ->assertSet('currentIndex', 1)
            ->assertSet('currentWordId', $secondWord->id)
            ->assertSet('score', 0)
            ->assertSet('correctCount', 0)
            ->assertSet('streak', 0);

        $session->refresh();
        $answer = SessionAnswer::query()->sole();

        $this->assertSame(1, $session->current_index);
        $this->assertSame($firstWord->id, $answer->word_id);
        $this->assertSame('', $answer->student_answer);
        $this->assertFalse($answer->is_correct);
        $this->assertSame(1, $answer->play_count);
    }

    public function test_finished_session_can_change_category(): void
    {
        $category = Category::create([
            'name' => 'Animals',
            'color' => '#00F5D4',
            'is_active' => true,
        ]);

        $word = Word::create([
            'category_id' => $category->id,
            'word' => 'bird',
            'difficulty' => 'easy',
            'audio_path' => 'audio/words/bird.mp3',
            'audio_status' => 'published',
            'is_published' => true,
        ]);

        $session = GameSession::create([
            'student_name' => 'Alya',
            'category_id' => $category->id,
            'mode' => 'practice',
            'word_ids' => [$word->id],
            'total_words' => 1,
            'current_index' => 1,
            'ended_at' => now(),
            'started_at' => now(),
        ]);

        Livewire::test(SpellingGame::class, ['session' => $session])
            ->call('changeCategory')
            ->assertRedirect(route('onboarding'));

        $this->assertSame('Alya', session('onboarding_student_name'));
        $this->assertSame('blaze', session('player_avatar'));
        $this->assertSame(2, session('onboarding_step'));
    }

    public function test_finished_session_can_play_again_with_same_player_settings(): void
    {
        $category = Category::create([
            'name' => 'Animals',
            'color' => '#00F5D4',
            'is_active' => true,
        ]);

        $words = collect(['bird', 'eagle', 'zebra'])
            ->map(fn (string $word) => Word::create([
                'category_id' => $category->id,
                'word' => $word,
                'difficulty' => 'easy',
                'audio_path' => "audio/words/{$word}.mp3",
                'audio_status' => 'published',
                'is_published' => true,
            ]));

        $session = GameSession::create([
            'student_name' => 'Alya',
            'category_id' => $category->id,
            'mode' => 'exam',
            'word_ids' => [$words[0]->id, $words[1]->id],
            'total_words' => 2,
            'current_index' => 2,
            'ended_at' => now(),
            'started_at' => now(),
        ]);

        session(['player_avatar' => 'nova']);

        Livewire::test(SpellingGame::class, ['session' => $session])
            ->call('playAgain');

        $this->assertSame(2, GameSession::count());

        $newSession = GameSession::query()
            ->whereKeyNot($session->id)
            ->sole();

        $this->assertSame('Alya', $newSession->student_name);
        $this->assertSame($category->id, $newSession->category_id);
        $this->assertSame('exam', $newSession->mode);
        $this->assertSame(2, $newSession->total_words);
        $this->assertCount(2, $newSession->word_ids);
        $this->assertNull($newSession->ended_at);
        $this->assertSame($newSession->id, session('active_game_session'));
        $this->assertSame('nova', session('player_avatar'));
    }

    public function test_onboarding_can_resume_at_category_step_with_saved_player_context(): void
    {
        Category::create([
            'name' => 'Animals',
            'color' => '#00F5D4',
            'is_active' => true,
        ]);

        session([
            'onboarding_student_name' => 'Alya',
            'player_avatar' => 'nova',
            'onboarding_step' => 2,
        ]);

        Livewire::test(Onboarding::class)
            ->assertSet('studentName', 'Alya')
            ->assertSet('avatar', 'nova')
            ->assertSet('step', 2);
    }

    public function test_onboarding_uses_selected_question_count_for_session(): void
    {
        $category = Category::create([
            'name' => 'Science',
            'color' => '#60A5FA',
            'is_active' => true,
        ]);

        foreach (['atom', 'cell', 'force'] as $word) {
            Word::create([
                'category_id' => $category->id,
                'word' => $word,
                'difficulty' => 'easy',
                'audio_path' => "audio/words/{$word}.mp3",
                'audio_status' => 'published',
                'is_published' => true,
            ]);
        }

        Livewire::test(Onboarding::class)
            ->set('studentName', 'Raka')
            ->set('categoryId', $category->id)
            ->set('mode', 'practice')
            ->set('questionCount', 2)
            ->call('startSession')
            ->assertHasNoErrors();

        $session = GameSession::query()->sole();

        $this->assertSame(2, $session->total_words);
        $this->assertCount(2, $session->word_ids);
        $this->assertCount(2, array_unique($session->word_ids));
    }

    public function test_onboarding_rejects_question_count_above_category_limit(): void
    {
        $category = Category::create([
            'name' => 'Nature',
            'color' => '#34D399',
            'is_active' => true,
        ]);

        foreach (['river', 'forest'] as $word) {
            Word::create([
                'category_id' => $category->id,
                'word' => $word,
                'difficulty' => 'easy',
                'audio_path' => "audio/words/{$word}.mp3",
                'audio_status' => 'published',
                'is_published' => true,
            ]);
        }

        Livewire::test(Onboarding::class)
            ->set('studentName', 'Rani')
            ->set('categoryId', $category->id)
            ->set('mode', 'exam')
            ->set('questionCount', 3)
            ->call('startSession')
            ->assertHasErrors(['questionCount']);

        $this->assertSame(0, GameSession::count());
    }
}
