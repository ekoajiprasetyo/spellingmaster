<div>
{{--
    SpellingGame — Phase 3 Full Implementation
    ============================================
    Architecture (hybrid):
      LIVEWIRE  : score, streak, progress, word meta  (updates via re-render)
      ALPINE.JS : STT, audio, letter chips, feedback  (wire:ignore section)

    Livewire → Alpine events:
      • answer-validated  { correct, correctWord, score, streak }
      • word-loaded       { audioUrl, definition }

    Alpine → Livewire calls:
      • $wire.validateAnswer(word, playCount)
      • $wire.nextWord()
--}}

{{-- ═══════════════════════════════════════════════════════════
     GAME OVER — SESSION SUMMARY SCREEN
     ═══════════════════════════════════════════════════════════ --}}
@if($gameOver)
<div style="min-height:100vh;display:flex;flex-direction:column;align-items:center;padding:1.25rem 1rem 3rem;">

    {{-- Logo --}}
    <div style="font-family:'Space Grotesk',sans-serif;font-size:1.3rem;font-weight:800;color:var(--neon-teal);text-shadow:0 0 20px rgba(0,245,212,.5);margin-bottom:1.5rem;padding-top:.5rem;display:flex;align-items:center;gap:.4rem;">
        <span>✦</span> SpellMaster
    </div>

    {{-- Trophy icon --}}
    <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,184,48,.12);border:2px solid rgba(255,184,48,.4);display:flex;align-items:center;justify-content:center;margin-bottom:1rem;box-shadow:0 0 30px rgba(255,184,48,.25);">
        <svg style="width:36px;height:36px;" fill="none" viewBox="0 0 24 24" stroke="var(--neon-amber)" stroke-width="1.75">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/>
        </svg>
    </div>

    <h1 style="font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:800;color:var(--chalk-white);margin-bottom:.3rem;">Session Complete!</h1>
    <p style="color:var(--chalk-dim);font-size:.9rem;margin-bottom:1.5rem;">
        {{ $studentName }} &nbsp;·&nbsp; {{ $categoryName }} &nbsp;·&nbsp;
        <span style="color:{{ $mode==='exam' ? 'var(--neon-amber)' : 'var(--neon-teal)' }};">{{ $mode==='exam' ? 'Exam' : 'Practice' }}</span>
    </p>

    {{-- Score cards --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;width:100%;max-width:480px;margin-bottom:1.25rem;">
        <div style="background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1rem;padding:1rem .75rem;text-align:center;">
            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:800;color:var(--neon-teal);">{{ $score }}</div>
            <div style="font-size:.7rem;color:var(--chalk-dim);margin-top:.2rem;">SCORE</div>
        </div>
        <div style="background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1rem;padding:1rem .75rem;text-align:center;">
            @php $accuracy = $totalWords > 0 ? round(($correctCount / $totalWords) * 100) : 0; @endphp
            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:800;color:var(--neon-amber);">{{ $accuracy }}%</div>
            <div style="font-size:.7rem;color:var(--chalk-dim);margin-top:.2rem;">ACCURACY</div>
        </div>
        <div style="background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1rem;padding:1rem .75rem;text-align:center;">
            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:800;color:var(--neon-coral);">×{{ $bestStreak }}</div>
            <div style="font-size:.7rem;color:var(--chalk-dim);margin-top:.2rem;">BEST STREAK</div>
        </div>
    </div>

    {{-- Words correct bar --}}
    <div style="width:100%;max-width:480px;background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.6rem;">
            <span style="font-size:.8rem;color:var(--chalk-dim);">Words Correct</span>
            <span style="font-family:'Space Grotesk',sans-serif;font-weight:700;color:var(--chalk-white);">{{ $correctCount }}/{{ $totalWords }}</span>
        </div>
        <div style="height:8px;background:var(--muted-border);border-radius:4px;overflow:hidden;">
            <div style="height:100%;width:{{ $totalWords > 0 ? ($correctCount/$totalWords*100) : 0 }}%;background:linear-gradient(90deg,var(--neon-teal),#00c4a9);border-radius:4px;transition:width .5s ease;"></div>
        </div>
    </div>

    {{-- Wrong answers --}}
    @if(count($wrongAnswers) > 0)
    <div style="width:100%;max-width:480px;background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.25rem;">
        <div style="font-size:.7rem;font-weight:600;color:var(--chalk-dim);letter-spacing:.08em;margin-bottom:.875rem;">WORDS TO REVIEW</div>
        <div style="display:flex;flex-direction:column;gap:.6rem;">
            @foreach($wrongAnswers as $wrong)
            <div style="display:flex;align-items:center;gap:.75rem;padding:.6rem .875rem;background:rgba(255,107,107,.06);border:1px solid rgba(255,107,107,.2);border-radius:.75rem;">
                <span style="width:20px;height:20px;border-radius:50%;background:rgba(255,107,107,.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:.7rem;">✗</span>
                <div style="flex:1;min-width:0;">
                    <div style="font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--neon-teal);font-size:.85rem;letter-spacing:.05em;">{{ strtoupper($wrong['word']) }}</div>
                    @if(!empty($wrong['studentAnswer']))
                    <div style="font-size:.72rem;color:var(--neon-coral);margin-top:.1rem;">Your answer: {{ $wrong['studentAnswer'] }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Leaderboard --}}
    @if(count($leaderboard) > 0)
    <div style="width:100%;max-width:480px;background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1rem;padding:1rem 1.25rem;margin-bottom:1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:.9rem;">
            <div>
                <div style="font-size:.7rem;font-weight:600;color:var(--chalk-dim);letter-spacing:.08em;">TOP 15 LEADERBOARD</div>
                <div style="font-size:.78rem;color:var(--chalk-dim);margin-top:.22rem;">Only the highest-scoring players make the list.</div>
            </div>
            @if($playerLeaderboardRank)
            <div style="padding:.35rem .65rem;border-radius:9999px;background:rgba(0,245,212,.09);border:1px solid rgba(0,245,212,.22);color:var(--neon-teal);font-family:'Space Grotesk',sans-serif;font-size:.72rem;font-weight:800;white-space:nowrap;">
                Rank #{{ $playerLeaderboardRank }}
            </div>
            @endif
        </div>

        <div style="display:flex;flex-direction:column;gap:.5rem;">
            @foreach($leaderboard as $entry)
            @php
                $isCurrentPlayer = $entry['student_name'] === $studentName;
                $rankColor = match (true) {
                    $entry['rank'] === 1 => 'var(--neon-amber)',
                    $entry['rank'] === 2 => '#C7D2FE',
                    $entry['rank'] === 3 => '#FDBA74',
                    default => 'var(--chalk-dim)',
                };
            @endphp
            <div style="display:flex;align-items:center;gap:.75rem;padding:.7rem .8rem;border-radius:.8rem;border:1px solid {{ $isCurrentPlayer ? 'rgba(0,245,212,.24)' : 'rgba(92,108,158,.2)' }};background:{{ $isCurrentPlayer ? 'rgba(0,245,212,.07)' : 'rgba(9,16,34,.26)' }};">
                <div style="width:32px;height:32px;border-radius:.75rem;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-family:'Space Grotesk',sans-serif;font-size:.85rem;font-weight:800;color:{{ $rankColor }};">
                    {{ $entry['rank'] }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-family:'Space Grotesk',sans-serif;font-size:.88rem;font-weight:700;color:{{ $isCurrentPlayer ? 'var(--neon-teal)' : 'var(--chalk-white)' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ $entry['student_name'] }}
                    </div>
                    <div style="font-size:.72rem;color:var(--chalk-dim);margin-top:.1rem;">
                        {{ $entry['correct_count'] }} correct answers
                    </div>
                </div>
                <div style="text-align:right;flex-shrink:0;">
                    <div style="font-family:'Space Grotesk',sans-serif;font-size:1rem;font-weight:800;color:var(--chalk-white);">{{ $entry['score'] }}</div>
                    <div style="font-size:.68rem;color:var(--chalk-dim);margin-top:.1rem;">points</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Action buttons --}}
    <div style="width:100%;max-width:480px;display:flex;flex-direction:column;gap:.75rem;">
        <button wire:click="playAgain" style="width:100%;padding:.95rem;background:var(--neon-teal);color:#0a1628;border:none;border-radius:.875rem;font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.5rem;box-shadow:0 0 20px rgba(0,245,212,.3);">
            <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653Z"/></svg>
            Play Again
        </button>
        <button wire:click="changeCategory" style="width:100%;padding:.875rem;background:rgba(255,184,48,.1);color:var(--neon-amber);border:1px solid rgba(255,184,48,.28);border-radius:.875rem;font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:.95rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.5rem;">
            <svg style="width:17px;height:17px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M6.75 12h10.5m-7.5 5.25h4.5"/></svg>
            Change Category
        </button>
        <a href="/" style="width:100%;padding:.875rem;background:transparent;color:var(--chalk-dim);border:1px solid var(--muted-border);border-radius:.875rem;font-family:'Space Grotesk',sans-serif;font-weight:600;font-size:.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.5rem;text-decoration:none;">
            ← Back to Home
        </a>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════
     GAME IN PROGRESS
     ═══════════════════════════════════════════════════════════ --}}
@else
<div style="min-height:100vh;display:flex;flex-direction:column;max-width:520px;margin:0 auto;padding:0 1rem 2rem;">

    {{-- ── HEADER (Livewire-managed: score/progress update on re-render) ── --}}
    <div style="display:flex;align-items:center;justify-content:flex-start;flex-wrap:wrap;padding:.875rem 0;gap:.75rem;flex-shrink:0;">
        {{-- Logo --}}
        <div style="font-family:'Space Grotesk',sans-serif;font-size:1.1rem;font-weight:800;color:var(--neon-teal);text-shadow:0 0 15px rgba(0,245,212,.4);display:flex;align-items:center;gap:.3rem;flex-shrink:0;">
            <span style="font-size:.9rem;">✦</span> SpellMaster
        </div>

        {{-- Streak --}}
        @if($streak > 0)
        <div style="display:flex;align-items:center;gap:.3rem;background:rgba(255,184,48,.1);border:1px solid rgba(255,184,48,.3);border-radius:9999px;padding:.25rem .7rem;flex-shrink:0;">
            <span style="font-size:.75rem;">🔥</span>
            <span style="font-family:'Space Grotesk',sans-serif;font-size:.8rem;font-weight:700;color:var(--neon-amber);">×{{ $streak }}</span>
        </div>
        @endif

        {{-- Score --}}
        <div style="display:flex;align-items:center;gap:.3rem;background:rgba(0,245,212,.08);border:1px solid rgba(0,245,212,.2);border-radius:9999px;padding:.25rem .7rem;flex-shrink:0;">
            <span style="font-family:'Space Grotesk',sans-serif;font-size:.8rem;font-weight:700;color:var(--neon-teal);">{{ $score }} pts</span>
        </div>

        <button onclick="window.dispatchEvent(new CustomEvent('game-exit-requested'))"
            type="button"
            style="display:flex;align-items:center;gap:.35rem;background:rgba(255,107,107,.08);border:1px solid rgba(255,107,107,.24);border-radius:9999px;padding:.35rem .75rem;flex-shrink:0;color:var(--neon-coral);font-family:'Space Grotesk',sans-serif;font-size:.78rem;font-weight:800;cursor:pointer;margin-left:auto;">
            <svg style="width:15px;height:15px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-7.5a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 006 21h7.5a2.25 2.25 0 002.25-2.25V15m-6-3h11.25m0 0-3-3m3 3-3 3"/>
            </svg>
            <span>Exit</span>
        </button>
    </div>

    {{-- ── PROGRESS BAR (Livewire-managed) ── --}}
    <div style="margin-bottom:1rem;flex-shrink:0;">
        <div style="display:flex;justify-content:space-between;margin-bottom:.4rem;">
            <span style="font-size:.72rem;color:var(--chalk-dim);">Word {{ $currentIndex + 1 }} of {{ $totalWords }}</span>
            <span style="font-size:.72rem;color:var(--chalk-dim);">{{ $correctCount }} correct</span>
        </div>
        <div style="height:5px;background:var(--muted-border);border-radius:3px;overflow:hidden;">
            <div style="height:100%;width:{{ ($currentIndex / max($totalWords,1)) * 100 }}%;background:linear-gradient(90deg,var(--neon-teal),#00c4a9);border-radius:3px;transition:width .4s ease;"></div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════════════
         ALPINE.JS GAME AREA (wire:ignore — Livewire won't touch this)
         All updates happen via browser events:
           • answer-validated
           • word-loaded
         ══════════════════════════════════════════════════════ --}}
    <div wire:ignore
         x-data="spellingGame({
             audioUrl:   @js($currentWordAudioUrl),
             definition: @js($currentWordDefinition),
             mode:       @js($mode),
             componentId: @js($this->getId()),
         })"
         style="flex:1;display:flex;flex-direction:column;gap:1rem;position:relative;">

        {{-- ── PLAY BUTTON ZONE ── --}}
        <div style="background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1.25rem;padding:1.5rem;display:flex;flex-direction:column;align-items:center;gap:.875rem;">

            {{-- Play button --}}
            <button @click="playAudio()"
                aria-label="Play word audio"
                :disabled="!canPlay"
                :style="`
                    width:80px;height:80px;border-radius:50%;border:none;cursor:${canPlay ? 'pointer' : 'not-allowed'};
                    background:${canPlay ? 'var(--neon-teal)' : 'var(--muted-border)'};
                    color:${canPlay ? '#0a1628' : 'var(--chalk-dim)'};
                    display:flex;align-items:center;justify-content:center;
                    box-shadow:${canPlay ? '0 0 30px rgba(0,245,212,.45), 0 0 60px rgba(0,245,212,.15)' : 'none'};
                    transition:all .25s ease;
                    transform:${isPlaying ? 'scale(0.95)' : 'scale(1)'};
                    position:relative;overflow:visible;
                `">
                {{-- Ripple ring when playing --}}
                <template x-if="isPlaying">
                    <div style="position:absolute;inset:-10px;border-radius:50%;border:2px solid var(--neon-teal);animation:ring-pulse 1.2s ease-out infinite;pointer-events:none;"></div>
                </template>
                <template x-if="isPlaying">
                    <div style="position:absolute;inset:-20px;border-radius:50%;border:1px solid rgba(0,245,212,.3);animation:ring-pulse 1.2s ease-out infinite .4s;pointer-events:none;"></div>
                </template>

                {{-- Speaker icon --}}
                <svg style="width:34px;height:34px;position:relative;z-index:1;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/>
                </svg>
            </button>

            {{-- Play status --}}
            <div style="display:flex;flex-direction:column;align-items:center;gap:.25rem;">
                <span x-show="isLoadingAudio" style="font-size:.8rem;color:var(--neon-amber);font-weight:500;">
                    Loading audio...
                </span>
                <span x-show="isPlaying" style="font-size:.8rem;color:var(--neon-teal);font-weight:500;animation:pulse-text .8s ease-in-out infinite;">
                    ♪ Playing...
                </span>
                <span x-show="!isLoadingAudio && !isPlaying && playCount === 0" style="font-size:.8rem;color:var(--chalk-dim);">
                    Tap to hear the word
                </span>
                <span x-show="!isLoadingAudio && !isPlaying && playCount > 0 && canPlay" style="font-size:.8rem;color:var(--chalk-dim);">
                    Tap to replay
                </span>
                <span x-show="mode === 'exam' && !isLoadingAudio && !canPlay && playCount > 0" style="font-size:.8rem;color:var(--neon-coral);">
                    No more replays
                </span>

                {{-- Exam mode play counter --}}
                <template x-if="mode === 'exam'">
                    <div style="display:inline-flex;align-items:center;justify-content:center;gap:.55rem;margin-top:.2rem;height:16px;">
                        <div style="display:inline-flex;align-items:center;gap:.32rem;height:100%;">
                            <template x-for="i in [1,2]" :key="i">
                                <div :style="`width:8px;height:8px;border-radius:50%;background:${playCount >= i ? 'var(--neon-teal)' : 'var(--muted-border)'};transition:background .2s;flex:0 0 8px;`"></div>
                            </template>
                        </div>
                        <span style="font-size:.68rem;line-height:1;color:var(--chalk-dim);display:inline-flex;align-items:center;height:100%;" x-text="`${Math.max(0,2-playCount)} play${Math.max(0,2-playCount)===1?'':'s'} left`"></span>
                    </div>
                </template>
            </div>

            {{-- Hint: show/hide definition --}}
            <template x-if="definition">
                <div style="width:100%;border-top:1px solid rgba(92,108,158,.28);padding-top:1rem;">
                    <button @click="showHint = !showHint"
                        class="hint-button"
                        :class="showHint ? 'hint-button-active' : ''"
                        type="button">
                        <svg class="hint-button-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75a5.25 5.25 0 00-3.274 9.355c.444.35.774.82.92 1.366l.08.279h4.548l.08-.279c.146-.546.476-1.016.92-1.366A5.25 5.25 0 0012 3.75z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 18h4.5M10.5 20.25h3"/>
                        </svg>
                        <span class="hint-button-label">Hint</span>
                    </button>
                    <div x-show="showHint" x-transition:enter="slide-down-enter" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        style="margin-top:.7rem;padding:.95rem 1rem;background:linear-gradient(180deg,rgba(0,245,212,.08),rgba(0,245,212,.03));border-radius:.95rem;border:1px solid rgba(0,245,212,.16);box-shadow:inset 0 1px 0 rgba(255,255,255,.03);">
                        <p style="font-size:.83rem;color:var(--chalk-white);line-height:1.65;margin:0;" x-text="definition"></p>
                    </div>
                </div>
            </template>
            <div x-show="audioErrorMessage" style="width:100%;padding:.8rem .9rem;border-radius:.9rem;background:rgba(255,107,107,.08);border:1px solid rgba(255,107,107,.22);color:var(--neon-coral);font-size:.78rem;line-height:1.55;">
                <span x-text="audioErrorMessage"></span>
            </div>
        </div>

        {{-- ── LETTER CHIPS ZONE ── --}}
        <div style="background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1.25rem;padding:1.25rem;flex:1;display:flex;flex-direction:column;gap:1rem;">

            {{-- Letter chips display --}}
            <div style="min-height:56px;display:flex;flex-wrap:wrap;gap:.4rem;align-items:center;padding:.25rem 0;">
                {{-- Locked letters --}}
                <template x-for="(letter, idx) in letters" :key="idx">
                    <div x-text="letter"
                        style="min-width:44px;height:52px;border-radius:.625rem;background:var(--slate-card-2);border:2px solid var(--muted-border);color:var(--chalk-white);font-family:'JetBrains Mono',monospace;font-size:1.25rem;font-weight:700;display:flex;align-items:center;justify-content:center;animation:chip-enter .15s ease-out both;"
                    ></div>
                </template>

                {{-- Active/pending letter (being recognized) --}}
                <template x-if="pendingLetter">
                    <div x-text="pendingLetter"
                        style="min-width:44px;height:52px;border-radius:.625rem;background:rgba(0,245,212,.08);border:2px solid var(--neon-teal);color:var(--neon-teal);font-family:'JetBrains Mono',monospace;font-size:1.25rem;font-weight:700;display:flex;align-items:center;justify-content:center;animation:neon-pulse 1s ease-in-out infinite;"
                    ></div>
                </template>

                {{-- Listening placeholder --}}
                <template x-if="isListening && !pendingLetter && letters.length === 0">
                    <div style="min-width:44px;height:52px;border-radius:.625rem;background:rgba(0,245,212,.05);border:2px dashed var(--neon-teal);display:flex;align-items:center;justify-content:center;">
                        <div style="width:8px;height:8px;border-radius:50%;background:var(--neon-teal);animation:mic-dot 1s ease-in-out infinite;"></div>
                    </div>
                </template>

                {{-- Empty state placeholder --}}
                <template x-if="!isListening && !pendingLetter && letters.length === 0">
                    <div style="color:var(--chalk-dim);font-size:.82rem;font-style:italic;padding:.25rem;">
                        Tap 🎤 to start spelling...
                    </div>
                </template>
            </div>

            {{-- STT / Controls row --}}
            <div style="display:flex;align-items:center;gap:.625rem;">

                {{-- Mic toggle button --}}
                <button @click="toggleListening()"
                    :aria-label="isListening ? 'Stop microphone' : 'Start microphone'"
                    x-show="sttSupported"
                    :disabled="submitting || (!isListening && !canStartMic)"
                    :style="`
                        flex-shrink:0;width:52px;height:52px;border-radius:.75rem;border:2px solid ${isListening ? 'var(--neon-teal)' : 'var(--muted-border)'};
                        background:${isListening ? 'rgba(0,245,212,.12)' : 'rgba(30,42,74,.6)'};
                        cursor:${submitting || (!isListening && !canStartMic) ? 'not-allowed' : 'pointer'};display:flex;align-items:center;justify-content:center;padding:0;
                        transition:all .2s;
                        opacity:${submitting || (!isListening && !canStartMic) ? '.5' : '1'};
                        box-shadow:${isListening ? '0 0 15px rgba(0,245,212,.3)' : 'none'};
                    `">
                    <div style="width:100%;height:100%;display:grid;place-items:center;flex-shrink:0;">
                        <svg style="width:28px;height:28px;display:block;" :style="`color:${isListening ? 'var(--neon-teal)' : 'var(--chalk-dim)'};`" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 14.75c1.9 0 3.45-1.55 3.45-3.45V6.2c0-1.9-1.55-3.45-3.45-3.45S8.55 4.3 8.55 6.2v5.1c0 1.9 1.55 3.45 3.45 3.45Z"/>
                            <path d="M17.75 10.7a.85.85 0 0 0-1.7 0v.45a4.05 4.05 0 1 1-8.1 0v-.45a.85.85 0 0 0-1.7 0v.45a5.76 5.76 0 0 0 4.9 5.68v2.12H9.4a.85.85 0 0 0 0 1.7h5.2a.85.85 0 1 0 0-1.7h-1.75v-2.12a5.76 5.76 0 0 0 4.9-5.68v-.45Z"/>
                        </svg>
                    </div>
                </button>

                {{-- STT status label --}}
                <div x-show="sttSupported" style="flex:1;min-width:0;">
                    <div x-show="isListening" style="font-size:.78rem;color:var(--neon-teal);font-weight:500;display:flex;align-items:center;gap:.4rem;">
                        <span style="width:6px;height:6px;border-radius:50%;background:var(--neon-teal);animation:mic-dot .8s ease-in-out infinite;display:inline-block;"></span>
                        Listening... say a letter
                    </div>
                    <div x-show="!isListening && playCount === 0 && !isPlaying && !submitting" style="font-size:.78rem;color:var(--chalk-dim);">
                        Listen first, then spell
                    </div>
                    <div x-show="!isListening && isPlaying && !submitting" style="font-size:.78rem;color:var(--chalk-dim);">
                        Audio is playing
                    </div>
                    <div x-show="!isListening && canStartMic && !submitting" style="font-size:.78rem;color:var(--chalk-dim);">
                        Tap mic to spell
                    </div>
                    <div x-show="submitting" style="font-size:.78rem;color:var(--neon-amber);">
                        Checking...
                    </div>
                    <div x-show="micErrorMessage" style="margin-top:.35rem;font-size:.76rem;color:var(--neon-coral);line-height:1.45;">
                        <span x-text="micErrorMessage"></span>
                    </div>
                </div>

                {{-- No STT warning --}}
                <div x-show="!sttSupported" style="flex:1;">
                    <span style="font-size:.78rem;color:var(--neon-amber);">⚠ STT not supported — use keyboard</span>
                </div>

                {{-- Quick backspace --}}
                <button @click="backspace()"
                    aria-label="Delete last letter"
                    :disabled="letters.length===0||submitting"
                    :style="`
                        flex-shrink:0;width:52px;height:52px;border-radius:.75rem;border:1px solid ${letters.length===0||submitting ? 'var(--muted-border)' : 'rgba(255,107,107,.28)'};
                        background:${letters.length===0||submitting ? 'rgba(30,42,74,.45)' : 'rgba(255,107,107,.08)'};cursor:${letters.length===0||submitting ? 'not-allowed' : 'pointer'};padding:0;
                        display:grid;place-items:center;transition:all .2s;opacity:${letters.length===0||submitting ? '.5' : '1'};
                    `">
                    <span style="width:100%;height:100%;display:grid;place-items:center;">
                        <svg style="width:21px;height:21px;display:block;" :style="`color:${letters.length===0||submitting ? 'var(--chalk-dim)' : 'var(--neon-coral)'};`" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 6.75H8.25L3 12l5.25 5.25H21a1.5 1.5 0 001.5-1.5v-7.5A1.5 1.5 0 0021 6.75Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12.25 9.75l4.5 4.5m0-4.5-4.5 4.5"/>
                        </svg>
                    </span>
                </button>

                {{-- Toggle keyboard --}}
                <button @click="showKeyboard = !showKeyboard"
                    :aria-label="showKeyboard ? 'Hide keyboard' : 'Show keyboard'"
                    :style="`
                        flex-shrink:0;width:52px;height:52px;border-radius:.75rem;border:1px solid ${showKeyboard?'rgba(0,245,212,.4)':'var(--muted-border)'};
                        background:${showKeyboard?'rgba(0,245,212,.08)':'rgba(30,42,74,.6)'};cursor:pointer;padding:0;
                        display:flex;align-items:center;justify-content:center;transition:all .2s;
                    `">
                    <svg style="width:30px;height:30px;display:block;" :style="`color:${showKeyboard?'var(--neon-teal)':'var(--chalk-dim)'};`" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5.75 5.25A3.25 3.25 0 002.5 8.5v7A3.25 3.25 0 005.75 18.75h12.5a3.25 3.25 0 003.25-3.25v-7a3.25 3.25 0 00-3.25-3.25H5.75Zm.35 3.15h1.55a.85.85 0 110 1.7H6.1a.85.85 0 110-1.7Zm4.1 0h1.55a.85.85 0 010 1.7H10.2a.85.85 0 010-1.7Zm4.1 0h1.55a.85.85 0 010 1.7H14.3a.85.85 0 010-1.7Zm-8.2 3.15h1.55a.85.85 0 110 1.7H6.1a.85.85 0 110-1.7Zm4.1 0h1.55a.85.85 0 010 1.7H10.2a.85.85 0 010-1.7Zm4.1 0h3.6a.85.85 0 010 1.7h-3.6a.85.85 0 010-1.7Zm-8.2 3.15h11.8a.85.85 0 010 1.7H6.1a.85.85 0 010-1.7Z"/>
                    </svg>
                </button>
            </div>

            {{-- On-screen keyboard --}}
            <div x-show="showKeyboard" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 transform -translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0"
                style="border-top:1px solid var(--muted-border);padding-top:.875rem;">
                <div class="keyboard-row keyboard-row-10">
                    @foreach(str_split('QWERTYUIOP') as $k)
                    <button @click="addLetter('{{ $k }}')"
                        :disabled="submitting"
                        class="keyboard-key"
                        onmousedown="this.style.transform='scale(.92)'" onmouseup="this.style.transform='scale(1)'">{{ $k }}</button>
                    @endforeach
                </div>
                <div class="keyboard-row keyboard-row-9">
                    @foreach(str_split('ASDFGHJKL') as $k)
                    <button @click="addLetter('{{ $k }}')"
                        :disabled="submitting"
                        class="keyboard-key"
                        onmousedown="this.style.transform='scale(.92)'" onmouseup="this.style.transform='scale(1)'">{{ $k }}</button>
                    @endforeach
                </div>
                <div class="keyboard-row keyboard-row-bottom">
                    @foreach(str_split('ZXCVBNM') as $k)
                    <button @click="addLetter('{{ $k }}')"
                        :disabled="submitting"
                        class="keyboard-key"
                        onmousedown="this.style.transform='scale(.92)'" onmouseup="this.style.transform='scale(1)'">{{ $k }}</button>
                    @endforeach
                </div>
            </div>

            <div :style="`display:grid;grid-template-columns:${mode === 'exam' ? 'minmax(112px, .36fr) minmax(0, 1fr)' : 'minmax(0, 1fr)'};gap:.75rem;align-items:stretch;`">
                <template x-if="mode === 'exam'">
                    <button @click="skipWord()"
                        :disabled="submitting"
                        :style="`
                            padding:1rem .85rem;border-radius:.875rem;cursor:${submitting?'not-allowed':'pointer'};
                            border:1px solid rgba(255,184,48,.35);background:rgba(255,184,48,.1);
                            color:${submitting?'var(--chalk-dim)':'var(--neon-amber)'};
                            font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:.95rem;
                            display:flex;align-items:center;justify-content:center;gap:.45rem;
                            transition:all .2s;opacity:${submitting?'.55':'1'};
                        `">
                        <svg style="width:16px;height:16px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 5l14 14M19 5L5 19"/>
                        </svg>
                        <span>Skip</span>
                    </button>
                </template>

                {{-- Done button --}}
                <button @click="submitAnswer()"
                    :disabled="!canSubmit"
                    :style="`
                        width:100%;padding:1rem;border:none;border-radius:.875rem;cursor:${canSubmit?'pointer':'not-allowed'};
                        background:${canSubmit?'var(--neon-teal)':'var(--muted-border)'};
                        color:${canSubmit?'#0a1628':'var(--chalk-dim)'};
                        font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:1.05rem;
                        display:flex;align-items:center;justify-content:center;gap:.5rem;
                        transition:all .2s;
                        box-shadow:${canSubmit?'0 0 20px rgba(0,245,212,.3)':'none'};
                    `">
                    <template x-if="!submitting">
                        <span style="display:flex;align-items:center;gap:.5rem;">
                            <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Done
                        </span>
                    </template>
                    <template x-if="submitting">
                        <span style="display:flex;align-items:center;gap:.4rem;">
                            <svg style="width:16px;height:16px;animation:spin 1s linear infinite;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                            Checking...
                        </span>
                    </template>
                </button>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════
             FEEDBACK OVERLAY (Alpine-controlled, full screen overlay)
             ══════════════════════════════════════════════════════ --}}
        <div x-show="showFeedback"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             style="position:fixed;inset:0;z-index:50;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2rem;backdrop-filter:blur(4px);"
             :style="`background:${feedbackCorrect ? 'rgba(0,245,212,.12)' : 'rgba(255,107,107,.1)'};`">

            {{-- Confetti particles (correct only) --}}
            <template x-if="feedbackCorrect">
                <div style="position:fixed;inset:0;pointer-events:none;overflow:hidden;">
                    <template x-for="p in confettiParticles" :key="p.id">
                        <div :style="`
                            position:absolute;
                            left:calc(50% + ${p.ox}px);
                            top:45%;
                            width:${p.size}px;height:${p.size * 0.5}px;
                            border-radius:2px;
                            background:${p.color};
                            animation:confetti-fly ${p.dur}ms ease-out both;
                            --tx:${p.tx}px;--ty:${p.ty}px;--rot:${p.rot}deg;
                        `"></div>
                    </template>
                </div>
            </template>

            {{-- Feedback card --}}
            <div :style="`
                background:${feedbackCorrect ? 'rgba(0,245,212,.12)' : 'rgba(255,107,107,.12)'};
                border:2px solid ${feedbackCorrect ? 'rgba(0,245,212,.5)' : 'rgba(255,107,107,.5)'};
                border-radius:1.5rem;padding:2rem 1.5rem;width:min(100%,520px);text-align:center;
                box-shadow:0 20px 60px rgba(0,0,0,.5);
                animation:feedback-pop .3s cubic-bezier(.175,.885,.32,1.275) both;
            `">
                {{-- Icon --}}
                <div :style="`
                    width:72px;height:72px;border-radius:50%;margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;
                    background:${feedbackCorrect ? 'rgba(0,245,212,.15)' : 'rgba(255,107,107,.15)'};
                    border:2px solid ${feedbackCorrect ? 'rgba(0,245,212,.5)' : 'rgba(255,107,107,.5)'};
                    font-size:2rem;
                `">
                    <span x-text="feedbackCorrect ? '✓' : '✗'"
                        :style="`color:${feedbackCorrect ? 'var(--neon-teal)' : 'var(--neon-coral)'};font-family:'Space Grotesk',sans-serif;font-weight:900;font-size:2rem;`">
                    </span>
                </div>

                {{-- Result label --}}
                <div :style="`font-family:'Space Grotesk',sans-serif;font-size:1.6rem;font-weight:900;letter-spacing:.05em;color:${feedbackCorrect?'var(--neon-teal)':'var(--neon-coral)'};margin-bottom:.5rem;`"
                     x-text="feedbackCorrect ? 'CORRECT!' : 'WRONG'">
                </div>

                {{-- Correct answer (shown on wrong) --}}
                <template x-if="!feedbackCorrect">
                    <div style="margin-top:.75rem;">
                        <div style="font-size:.72rem;color:var(--chalk-dim);letter-spacing:.08em;margin-bottom:.5rem;">CORRECT SPELLING</div>
                        <div style="display:flex;flex-wrap:wrap;gap:.3rem;justify-content:center;">
                            <template x-for="(letter, i) in correctWordDisplay.split('')" :key="i">
                                <div x-text="letter"
                                    :style="`
                                        min-width:36px;height:44px;border-radius:.5rem;
                                        background:rgba(0,245,212,.1);border:1.5px solid var(--neon-teal);
                                        color:var(--neon-teal);font-family:'JetBrains Mono',monospace;
                                        font-size:1.1rem;font-weight:700;display:flex;align-items:center;justify-content:center;
                                        animation:chip-enter .12s ease-out ${i*60}ms both;
                                    `">
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                {{-- Next word hint --}}
                <p style="font-size:.78rem;color:var(--chalk-dim);margin-top:1rem;" x-text="feedbackCorrect ? 'Next word coming up...' : 'Keep going!'"></p>
            </div>
        </div>

        <div x-show="showExitConfirm"
             x-transition.opacity
             style="position:fixed;inset:0;z-index:60;display:grid;place-items:center;padding:1.25rem;background:rgba(6,12,24,.7);backdrop-filter:blur(6px);">
            <div @click.outside="cancelExit()"
                style="width:min(100%,420px);background:var(--slate-card);border:1px solid rgba(255,107,107,.22);border-radius:1.35rem;padding:1.35rem;box-shadow:0 22px 60px rgba(0,0,0,.45);display:flex;flex-direction:column;align-items:center;text-align:center;">
                <div style="width:54px;height:54px;border-radius:50%;background:rgba(255,107,107,.12);border:1px solid rgba(255,107,107,.22);display:grid;place-items:center;margin:0 auto 1rem;color:var(--neon-coral);">
                    <svg style="width:24px;height:24px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008Zm9-3.758c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9Z"/>
                    </svg>
                </div>
                <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:800;color:var(--chalk-white);margin:0 0 .4rem;">End this game now?</h2>
                <p style="font-size:.86rem;line-height:1.6;color:var(--chalk-dim);margin:0 0 1.1rem;">
                    Your current progress will be ended immediately and this session will move to the summary screen.
                </p>
                <div style="width:100%;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.7rem;">
                    <button @click="cancelExit()"
                        type="button"
                        style="padding:.9rem 1rem;border-radius:.9rem;border:1px solid var(--muted-border);background:transparent;color:var(--chalk-white);font-family:'Space Grotesk',sans-serif;font-size:.9rem;font-weight:700;cursor:pointer;">
                        Continue Playing
                    </button>
                    <button @click="confirmExit()"
                        type="button"
                        style="padding:.9rem 1rem;border-radius:.9rem;border:1px solid rgba(255,107,107,.28);background:rgba(255,107,107,.12);color:var(--neon-coral);font-family:'Space Grotesk',sans-serif;font-size:.9rem;font-weight:800;cursor:pointer;">
                        Exit
                    </button>
                </div>
            </div>
        </div>

    </div>{{-- end wire:ignore Alpine area --}}

</div>{{-- end game container --}}
@endif

{{-- ═══════════════════════════════════════════════════════════
     STYLES
     ═══════════════════════════════════════════════════════════ --}}
<style>
    /* Slate card 2 variable (used in JS inline styles) */
    :root { --slate-card-2: #1E2A4A; }

    @keyframes chip-enter {
        from { opacity:0; transform:translateY(8px) scale(.85); }
        to   { opacity:1; transform:translateY(0) scale(1); }
    }
    @keyframes ring-pulse {
        0%   { opacity:.8; transform:scale(1); }
        100% { opacity:0;  transform:scale(1.7); }
    }
    @keyframes mic-dot {
        0%,100% { opacity:1; transform:scale(1); }
        50%     { opacity:.4; transform:scale(.7); }
    }
    @keyframes pulse-text {
        0%,100% { opacity:1; }
        50%     { opacity:.5; }
    }
    @keyframes feedback-pop {
        from { transform:scale(.85); opacity:0; }
        to   { transform:scale(1); opacity:1; }
    }
    @keyframes confetti-fly {
        0%   { transform:translate(0,0) rotate(0deg) scale(1); opacity:1; }
        100% { transform:translate(var(--tx),var(--ty)) rotate(var(--rot)) scale(.4); opacity:0; }
    }
    @keyframes spin {
        from { transform:rotate(0deg); }
        to   { transform:rotate(360deg); }
    }

    .hint-button {
        width:auto;
        min-width:82px;
        height:36px;
        padding:0 .78rem;
        border:0;
        border-radius:.75rem;
        background:var(--neon-amber);
        color:#0a1628;
        cursor:pointer;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        flex-direction:row;
        gap:.42rem;
        white-space:nowrap;
        font-family:'Space Grotesk',sans-serif;
        font-size:.8rem;
        font-weight:800;
        line-height:1;
        box-shadow:0 0 14px rgba(255,184,48,.18);
        transition:background .2s ease, box-shadow .2s ease, transform .2s ease;
        vertical-align:middle;
    }

    .hint-button-active {
        background:#f59e0b;
        box-shadow:0 0 18px rgba(255,184,48,.28);
    }

    .hint-button:active {
        transform:scale(.98);
    }

    .hint-button-icon {
        width:14px;
        height:14px;
        flex:0 0 14px;
        display:block;
    }

    .hint-button-label {
        display:block;
        line-height:1;
    }

    .keyboard-row {
        display:flex;
        justify-content:center;
        gap:.3rem;
        margin-bottom:.3rem;
        width:100%;
    }

    .keyboard-row-bottom {
        margin-bottom:0;
        align-items:center;
    }

    .keyboard-key {
        width:38px;
        height:38px;
        border-radius:.4rem;
        background:var(--slate-card-2);
        border:1px solid var(--muted-border);
        color:var(--chalk-white);
        font-family:'JetBrains Mono',monospace;
        font-size:.8rem;
        font-weight:700;
        cursor:pointer;
        transition:all .12s;
        display:flex;
        align-items:center;
        justify-content:center;
        flex:0 0 38px;
    }

    .keyboard-backspace {
        background:rgba(255,107,107,.1);
        border-color:rgba(255,107,107,.25);
        color:var(--neon-coral);
    }

    /* Smooth chip wrap */
    [wire\:ignore] { position: relative; }
</style>

{{-- ═══════════════════════════════════════════════════════════
     ALPINE.JS COMPONENT DEFINITION
     ═══════════════════════════════════════════════════════════ --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('spellingGame', (config) => ({

        // ── Config ──────────────────────────────────────────
        audioUrl:   config.audioUrl   || '',
        definition: config.definition || '',
        mode:       config.mode       || 'practice',
        componentId: config.componentId,

        // ── Audio ────────────────────────────────────────────
        audio:     null,
        isPlaying: false,
        isLoadingAudio: false,
        playCount: 0,
        audioContext: null,
        audioErrorMessage: '',

        // ── STT ──────────────────────────────────────────────
        recognition:  null,
        sttSupported: false,
        isListening:  false,
        micErrorMessage: '',
        pendingLetter:'',
        silenceTimer: null,
        committedLetterCounts: {},
        lastSpeechLetter: '',
        lastSpeechAt: 0,
        shouldRestartRecognition: false,
        hasRecognitionStarted: false,
        isStoppingRecognition: false,
        showExitConfirm: false,

        // ── Letters ──────────────────────────────────────────
        letters: [],

        // ── UI ───────────────────────────────────────────────
        showHint:    false,
        showKeyboard:false,
        submitting:  false,

        // ── Feedback ─────────────────────────────────────────
        showFeedback:       false,
        feedbackCorrect:    false,
        correctWordDisplay: '',
        confettiParticles:  [],

        // ── Letter normalization map ──────────────────────────
        // Handles how browser STT transcribes single letters
        normalizeMap: {
            // A
            'a':'A','ay':'A','aye':'A',
            // B
            'b':'B','be':'B','bee':'B',
            // C
            'c':'C','see':'C','sea':'C','cee':'C','si':'C',
            // D
            'd':'D','de':'D','dee':'D',
            // E
            'e':'E','ee':'E','he':'E','eat':'E',
            // F
            'f':'F','ef':'F','eff':'F',
            // G
            'g':'G','gee':'G','je':'G','jee':'G',
            // H
            'h':'H','aitch':'H','haitch':'H','age':'H',
            // I
            'i':'I','eye':'I','ai':'I',
            // J
            'j':'J','jay':'J','jaye':'J',
            // K
            'k':'K','kay':'K',
            // L
            'l':'L','el':'L','ell':'L',
            // M
            'm':'M','em':'M',
            // N
            'n':'N','en':'N',
            // O
            'o':'O','oh':'O','owe':'O',
            // P
            'p':'P','pee':'P','pea':'P','pe':'P',
            // Q
            'q':'Q','cue':'Q','que':'Q','queue':'Q',
            // R
            'r':'R','are':'R','ar':'R',
            // S
            's':'S','es':'S','ess':'S',
            // T
            't':'T','tee':'T','te':'T','tea':'T',
            // U
            'u':'U','you':'U','yew':'U','ew':'U',
            // V
            'v':'V','vee':'V','ve':'V',
            // W
            'w':'W','double u':'W','double-u':'W','doubleyou':'W','double you':'W',
            // X
            'x':'X','ex':'X','eks':'X',
            // Y
            'y':'Y','why':'Y','wye':'Y',
            // Z
            'z':'Z','zee':'Z','zed':'Z','ze':'Z',
        },

        // ══════════════════════════════════════════════════
        // Init
        // ══════════════════════════════════════════════════
        init() {
            this.setupSTT();
            this.setupLivewireListeners();
        },

        // ══════════════════════════════════════════════════
        // STT Setup
        // ══════════════════════════════════════════════════
        setupSTT() {
            const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SR) {
                this.sttSupported = false;
                this.showKeyboard = true;
                this.micErrorMessage = 'Speech input is not supported here. Type the letters with the keyboard.';
                return;
            }
            this.sttSupported = true;
            this.micErrorMessage = '';

            this.recognition = new SR();
            this.recognition.lang = 'en-US';
            this.recognition.continuous = true;
            this.recognition.interimResults = true;
            this.recognition.maxAlternatives = 5;

            const GrammarList = window.SpeechGrammarList || window.webkitSpeechGrammarList;
            if (GrammarList) {
                const grammar = '#JSGF V1.0; grammar letters; public <letter> = a | ay | b | bee | c | see | d | dee | e | ee | f | eff | g | gee | h | aitch | i | eye | j | jay | k | kay | l | ell | m | em | n | en | o | oh | p | pee | pea | q | cue | r | are | s | ess | t | tee | u | you | v | vee | w | double u | x | ex | y | why | z | zee ;';
                const speechRecognitionList = new GrammarList();
                speechRecognitionList.addFromString(grammar, 1);
                this.recognition.grammars = speechRecognitionList;
            }

            this.recognition.onstart = () => {
                this.hasRecognitionStarted = true;
                this.isStoppingRecognition = false;
                this.committedLetterCounts = {};
                this.micErrorMessage = '';
            };

            this.recognition.onresult = (event) => {
                clearTimeout(this.silenceTimer);

                for (let i = event.resultIndex; i < event.results.length; i++) {
                    this.syncSpeechResult(i, event.results[i]);
                }
            };

            this.recognition.onend = () => {
                this.pendingLetter = '';

                if (!this.isListening) {
                    this.isStoppingRecognition = false;
                    return;
                }

                if (this.isListening && this.shouldRestartRecognition) {
                    this.silenceTimer = setTimeout(() => {
                        try { this.recognition.start(); } catch(e) {}
                    }, 80);
                }
            };

            this.recognition.onerror = (event) => {
                if (event.error === 'aborted' || event.error === 'invalid-state') {
                    return;
                }

                if (event.error === 'no-speech' && this.isListening) {
                    setTimeout(() => {
                        try { this.recognition.start(); } catch(e) {}
                    }, 120);
                    return;
                }

                if (event.error === 'network' && this.isListening) {
                    setTimeout(() => {
                        try { this.recognition.start(); } catch(e) {}
                    }, 120);
                    return;
                }

                if (event.error === 'audio-capture') {
                    this.isListening = false;
                    this.shouldRestartRecognition = false;
                    this.micErrorMessage = 'Microphone is unavailable in this browser right now. Check your mic device and browser input settings.';
                    return;
                }

                if (event.error === 'not-allowed' || event.error === 'service-not-allowed') {
                    this.sttSupported = false;
                    this.isListening  = false;
                    this.showKeyboard = true;
                    this.micErrorMessage = 'Microphone access was blocked. Use the keyboard or allow microphone access.';
                    return;
                }

                if (!this.hasRecognitionStarted) {
                    this.micErrorMessage = 'Speech input ran into a problem. Please use the keyboard if needed.';
                }
            };
        },

        // ══════════════════════════════════════════════════
        // Livewire event listeners
        // ══════════════════════════════════════════════════
        setupLivewireListeners() {
            window.addEventListener('game-exit-requested', () => {
                this.requestExit();
            });

            // Answer validated → show feedback
            window.addEventListener('answer-validated', (e) => {
                this.showExitConfirm = false;
                this.feedbackCorrect    = e.detail.correct;
                this.correctWordDisplay = e.detail.correctWord || '';
                this.submitting = false;
                this.stopListening();
                this.playFeedbackTone(e.detail.correct);

                if (e.detail.correct) {
                    this.generateConfetti();
                }

                this.showFeedback = true;

                const delay = e.detail.correct ? 2500 : 3200;
                setTimeout(() => {
                    this.showFeedback = false;
                    this.letters      = [];
                    this.pendingLetter= '';
                    this.callLivewire('nextWord');
                }, delay);
            });

            // New word loaded → reset Alpine state
            window.addEventListener('word-loaded', (e) => {
                this.showExitConfirm = false;
                this.stopListening();
                this.audioUrl   = e.detail.audioUrl   || '';
                this.definition = e.detail.definition || '';
                this.letters    = [];
                this.pendingLetter = '';
                this.playCount  = 0;
                this.isPlaying  = false;
                this.isLoadingAudio = false;
                this.audioErrorMessage = '';
                this.showHint   = false;
                this.submitting = false;
                this.committedLetterCounts = {};
                this.lastSpeechLetter = '';
                this.lastSpeechAt = 0;
                this.shouldRestartRecognition = false;
                if (this.audio) { this.audio.pause(); this.audio = null; }
            });
        },

        // ══════════════════════════════════════════════════
        // Letter normalization
        // ══════════════════════════════════════════════════
        normalizeLetter(transcript, result) {
            const clean = transcript.toLowerCase().trim().replace(/[^a-z\s]/g, '');

            // Single character
            if (clean.length === 1 && /[a-z]/.test(clean)) {
                return clean.toUpperCase();
            }

            // Known mapping
            if (this.normalizeMap[clean]) {
                return this.normalizeMap[clean];
            }

            // If result has alternatives, try them
            if (result) {
                for (let a = 1; a < result.length; a++) {
                    const alt = result[a].transcript.toLowerCase().trim().replace(/[^a-z\s]/g,'');
                    if (this.normalizeMap[alt]) return this.normalizeMap[alt];
                    if (alt.length === 1 && /[a-z]/.test(alt)) return alt.toUpperCase();
                }
            }

            return null;
        },

        // ══════════════════════════════════════════════════
        // STT control
        // ══════════════════════════════════════════════════
        startListening() {
            if (!this.canStartMic || this.isListening || this.submitting) return;
            this.micErrorMessage = '';
            this.isListening = true;
            this.shouldRestartRecognition = true;
            this.hasRecognitionStarted = false;
            this.isStoppingRecognition = false;
            try { this.recognition.start(); } catch(e) {
                this.isListening = false;
                this.shouldRestartRecognition = false;
                this.micErrorMessage = 'Microphone could not start. Try again or use the keyboard.';
            }
        },

        stopListening() {
            this.isListening  = false;
            this.shouldRestartRecognition = false;
            this.isStoppingRecognition = true;
            this.pendingLetter= '';
            clearTimeout(this.silenceTimer);
            try { this.recognition.abort(); } catch(e) {}
        },

        toggleListening() {
            this.isListening ? this.stopListening() : this.startListening();
        },

        // ══════════════════════════════════════════════════
        // Audio playback
        // ══════════════════════════════════════════════════
        playAudio() {
            if (!this.canPlay) return;
            this.stopListening();
            this.audioErrorMessage = '';
            this.isLoadingAudio = true;

            if (this.audio) {
                this.audio.pause();
                this.audio.currentTime = 0;
            }

            this.audio = new Audio(this.audioUrl);
            this.playCount++;
            this.audio.preload = 'auto';

            this.audio.oncanplaythrough = () => {
                this.isLoadingAudio = false;
            };
            this.audio.onplay = () => {
                this.isLoadingAudio = false;
                this.isPlaying = true;
            };
            this.audio.onended = () => {
                this.isPlaying = false;
                this.isLoadingAudio = false;
            };
            this.audio.onerror = () => {
                this.isPlaying = false;
                this.isLoadingAudio = false;
                this.audioErrorMessage = 'Audio could not be played. Please try again.';
            };
            this.audio.play().catch(() => {
                this.isPlaying = false;
                this.isLoadingAudio = false;
                this.audioErrorMessage = 'Audio playback was blocked. Tap the button again to retry.';
            });
        },

        ensureAudioContext() {
            if (this.audioContext) return this.audioContext;

            const Context = window.AudioContext || window.webkitAudioContext;
            if (!Context) return null;

            this.audioContext = new Context();
            return this.audioContext;
        },

        playToneSequence(steps) {
            const context = this.ensureAudioContext();
            if (!context) return;

            if (context.state === 'suspended') {
                context.resume().catch(() => {});
            }

            let cursor = context.currentTime + 0.01;

            steps.forEach((step) => {
                const oscillator = context.createOscillator();
                const gain = context.createGain();

                oscillator.type = step.type || 'sine';
                oscillator.frequency.setValueAtTime(step.frequency, cursor);

                gain.gain.setValueAtTime(0.0001, cursor);
                gain.gain.exponentialRampToValueAtTime(step.volume || 0.08, cursor + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, cursor + step.duration);

                oscillator.connect(gain);
                gain.connect(context.destination);

                oscillator.start(cursor);
                oscillator.stop(cursor + step.duration);

                cursor += step.duration + (step.gap || 0.03);
            });
        },

        playFeedbackTone(isCorrect) {
            if (isCorrect) {
                this.playToneSequence([
                    { frequency: 620, duration: 0.12, type: 'triangle', volume: 0.05 },
                    { frequency: 820, duration: 0.16, type: 'triangle', volume: 0.06, gap: 0.02 },
                    { frequency: 1040, duration: 0.22, type: 'sine', volume: 0.07, gap: 0.01 },
                ]);
                return;
            }

            this.playToneSequence([
                { frequency: 330, duration: 0.16, type: 'sawtooth', volume: 0.045, gap: 0.015 },
                { frequency: 250, duration: 0.22, type: 'sawtooth', volume: 0.05, gap: 0.01 },
            ]);
        },

        // ══════════════════════════════════════════════════
        // Letter manipulation
        // ══════════════════════════════════════════════════
        addLetter(letter) {
            if (this.submitting) return;
            this.letters = [...this.letters, letter.toUpperCase()];
        },

        syncSpeechResult(resultIndex, result) {
            if (this.submitting) return;

            const recognizedLetters = this.extractLettersFromResult(result);
            if (!result.isFinal) {
                this.pendingLetter = recognizedLetters[recognizedLetters.length - 1] || '';
                return;
            }

            const committedCount = this.committedLetterCounts[resultIndex] || 0;

            if (recognizedLetters.length <= committedCount) {
                this.pendingLetter = '';
                return;
            }

            const newLetters = this.filterSpeechDuplicates(recognizedLetters.slice(committedCount));
            if (newLetters.length === 0) {
                this.committedLetterCounts[resultIndex] = recognizedLetters.length;
                this.pendingLetter = '';
                return;
            }

            this.letters = [...this.letters, ...newLetters];
            this.committedLetterCounts[resultIndex] = recognizedLetters.length;
            this.pendingLetter = '';
        },

        extractLettersFromResult(result) {
            let bestCandidate = [];
            let bestScore = -1;

            for (let a = 0; a < result.length; a++) {
                const candidate = this.extractLettersFromTranscript(result[a].transcript || '');
                const letters = candidate.letters;

                if (letters.length > 0) {
                    const confidence = Number.isFinite(result[a].confidence) ? result[a].confidence : 0;
                    const score = candidate.quality + (letters.length * 2) + confidence - a;

                    if (score > bestScore) {
                        bestScore = score;
                        bestCandidate = letters;
                    }
                }
            }

            return bestCandidate;
        },

        extractLettersFromTranscript(transcript) {
            const clean = transcript
                .toLowerCase()
                .replace(/[^a-z\s-]/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();

            if (!clean) return { letters: [], quality: 0 };

            if (this.normalizeMap[clean]) {
                return {
                    letters: [this.normalizeMap[clean]],
                    quality: this.transcriptQuality(clean),
                };
            }

            const tokens = clean.split(' ');
            const letters = [];
            let quality = 0;

            for (let i = 0; i < tokens.length; i++) {
                const token = tokens[i];
                const nextToken = tokens[i + 1] || '';
                const twoWords = nextToken ? `${token} ${nextToken}` : '';

                if (twoWords && this.normalizeMap[twoWords]) {
                    letters.push(this.normalizeMap[twoWords]);
                    quality += this.transcriptQuality(twoWords);
                    i++;
                    continue;
                }

                if (this.normalizeMap[token]) {
                    letters.push(this.normalizeMap[token]);
                    quality += this.transcriptQuality(token);
                    continue;
                }

                if (/^[a-z]{2,4}$/.test(token)) {
                    letters.push(...token.toUpperCase().split(''));
                }
            }

            return { letters, quality };
        },

        transcriptQuality(value) {
            const highConfidenceAliases = [
                'ay','aye','bee','cee','see','sea','dee','ee','eff','gee','aitch','haitch',
                'eye','jay','kay','ell','em','en','oh','owe','pee','pea','cue','queue','are',
                'ess','tee','tea','you','yew','vee','double u','double-u','doubleyou',
                'double you','ex','why','wye','zee','zed'
            ];

            if (highConfidenceAliases.includes(value)) return 18;
            if (value.length > 1) return 8;
            return 1;
        },

        filterSpeechDuplicates(newLetters) {
            if (newLetters.length === 0) return [];

            const now = Date.now();
            const filteredLetters = [...newLetters];

            if (
                filteredLetters.length === 1 &&
                filteredLetters[0] === this.lastSpeechLetter &&
                now - this.lastSpeechAt < 650
            ) {
                return [];
            }

            this.lastSpeechLetter = filteredLetters[filteredLetters.length - 1];
            this.lastSpeechAt = now;

            return filteredLetters;
        },

        backspace() {
            if (this.submitting || this.letters.length === 0) return;
            this.letters = this.letters.slice(0, -1);
        },

        // ══════════════════════════════════════════════════
        // Submit answer
        // ══════════════════════════════════════════════════
        submitAnswer() {
            if (!this.canSubmit) return;
            this.submitting = true;
            this.stopListening();
            const assembled = this.letters.join('');
            this.callLivewire('validateAnswer', assembled, this.playCount);
        },

        skipWord() {
            if (this.mode !== 'exam' || this.submitting) return;
            this.submitting = true;
            this.stopListening();
            this.pendingLetter = '';
            this.letters = [];
            this.callLivewire('skipCurrentWord', this.playCount);
        },

        requestExit() {
            if (this.submitting) return;
            this.stopListening();
            this.showExitConfirm = true;
        },

        cancelExit() {
            this.showExitConfirm = false;
        },

        confirmExit() {
            if (this.submitting) return;
            this.showExitConfirm = false;
            this.submitting = true;
            this.stopListening();
            this.callLivewire('exitGame');
        },

        callLivewire(method, ...params) {
            const component = window.Livewire?.find(this.componentId);

            if (!component || typeof component[method] !== 'function') {
                this.submitting = false;
                return;
            }

            component[method](...params);
        },

        // ══════════════════════════════════════════════════
        // Confetti
        // ══════════════════════════════════════════════════
        generateConfetti() {
            const colors = ['#00F5D4','#FFB830','#FF6B6B','#A78BFA','#60A5FA','#34D399','#FBBF24'];
            this.confettiParticles = Array.from({ length: 28 }, (_, i) => ({
                id:   i,
                ox:   (Math.random() - 0.5) * 40,
                tx:   (Math.random() - 0.5) * 320,
                ty:   -(Math.random() * 280 + 80),
                rot:  (Math.random() - 0.5) * 720,
                size: Math.random() * 10 + 6,
                dur:  Math.random() * 800 + 1200,
                color:colors[Math.floor(Math.random() * colors.length)],
            }));
            setTimeout(() => { this.confettiParticles = []; }, 2600);
        },

        // ══════════════════════════════════════════════════
        // Computed getters
        // ══════════════════════════════════════════════════
        get canPlay() {
            if (this.isPlaying)  return false;
            if (this.isLoadingAudio) return false;
            if (!this.audioUrl)  return false;
            if (this.mode === 'exam' && this.playCount >= 2) return false;
            return true;
        },

        get canStartMic() {
            return this.sttSupported && !this.isPlaying && !this.isLoadingAudio && this.playCount > 0;
        },

        get canSubmit() {
            return this.letters.length > 0 && !this.submitting;
        },
    }));
});
</script>
</div>
