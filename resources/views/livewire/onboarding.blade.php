<div style="min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:1.5rem 1rem;">

    <div style="font-family:'Space Grotesk',sans-serif;font-size:1.5rem;font-weight:800;color:var(--neon-teal);text-shadow:0 0 20px rgba(0,245,212,.5);margin-bottom:2rem;display:flex;align-items:center;gap:.4rem;">
        <span style="font-size:1.1rem;line-height:1;">&#10022;</span>
        SpellMaster
    </div>

    {{-- Step dots --}}
    <div style="display:flex;align-items:center;gap:.4rem;margin-bottom:2rem;">
        @for($i=1;$i<=3;$i++)
        <div style="height:8px;border-radius:4px;transition:all .3s;background:{{ $step >= $i ? 'var(--neon-teal)' : 'var(--muted-border)' }};width:{{ $step === $i ? '28px' : '10px' }};box-shadow:{{ $step >= $i ? '0 0 8px rgba(0,245,212,.5)' : 'none' }};"></div>
        @endfor
    </div>

    <div style="width:100%;max-width:480px;background:var(--slate-card);border:1px solid var(--muted-border);border-radius:1.5rem;padding:2rem;box-shadow:0 20px 50px rgba(0,0,0,.5);">

    {{-- STEP 1: Avatar + Name --}}
    @if($step === 1)
    <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:700;color:var(--chalk-white);margin-bottom:.4rem;">Pick your character</h2>
    <p style="color:var(--chalk-dim);font-size:.85rem;margin-bottom:1.5rem;">Choose your favorite hero, then enter your name.</p>

    {{-- Avatar grid --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;margin-bottom:1.5rem;">
        @foreach($this->avatars as $av)
        <button wire:click="selectAvatar('{{ $av['id'] }}')"
            style="display:flex;flex-direction:column;align-items:center;gap:.45rem;padding:.7rem .45rem;border-radius:1rem;border:2px solid {{ $avatar === $av['id'] ? $av['color'] : 'var(--muted-border)' }};background:{{ $avatar === $av['id'] ? $av['bg'] : 'rgba(30,42,74,0.5)' }};cursor:pointer;transition:all .2s;box-shadow:{{ $avatar === $av['id'] ? '0 0 16px '.$av['color'].'44' : 'none' }};">
            <div style="width:68px;height:68px;border-radius:1rem;background:linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.02));border:1px solid rgba(255,255,255,.08);padding:.2rem;overflow:hidden;">
                <img src="{{ asset($av['image']) }}" alt="{{ $av['name'] }}" style="width:100%;height:100%;object-fit:cover;border-radius:.8rem;display:block;">
            </div>
            <span style="font-family:'Space Grotesk',sans-serif;font-size:.68rem;font-weight:700;color:{{ $avatar === $av['id'] ? $av['color'] : 'var(--chalk-white)' }};line-height:1.2;text-align:center;">{{ $av['name'] }}</span>
            @if($avatar === $av['id'])
            <span style="font-size:.56rem;color:{{ $av['color'] }};opacity:.9;">{{ $av['trait'] }}</span>
            @endif
        </button>
        @endforeach
    </div>

    {{-- Name input --}}
    <label style="display:block;font-size:.72rem;font-weight:600;color:var(--chalk-dim);letter-spacing:.06em;margin-bottom:.5rem;">YOUR NAME</label>
    <input wire:model.live="studentName" type="text" placeholder="e.g. Alex Johnson" maxlength="60"
        wire:keydown.enter="goToStep2"
        style="width:100%;background:rgba(30,42,74,.8);border:2px solid {{ $errors->has('studentName') ? 'var(--neon-coral)' : 'var(--muted-border)' }};border-radius:.75rem;color:var(--chalk-white);font-family:'Space Grotesk',sans-serif;font-size:1rem;padding:.8rem 1rem;outline:none;"
        onfocus="this.style.borderColor='var(--neon-teal)'" onblur="this.style.borderColor='var(--muted-border)'">
    @error('studentName')<div style="color:var(--neon-coral);font-size:.78rem;margin-top:.4rem;">{{ $message }}</div>@enderror

    <button wire:click="goToStep2" style="width:100%;margin-top:1.25rem;padding:.9rem;background:var(--neon-teal);color:#0a1628;border:none;border-radius:.875rem;font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:.95rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.4rem;">
        Pick Category
        <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
    </button>

    {{-- STEP 2: Category --}}
    @elseif($step === 2)
    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
        <button wire:click="goBack" style="background:transparent;border:1px solid var(--muted-border);border-radius:.5rem;color:var(--chalk-dim);padding:.3rem .65rem;cursor:pointer;font-size:.8rem;">&larr; Back</button>
        @php $selAv = collect($this->avatars)->firstWhere('id', $avatar); @endphp
        @if($selAv)
        <div style="width:34px;height:34px;border-radius:.75rem;background:linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.02));border:1px solid {{ $selAv['color'] }}55;padding:.12rem;overflow:hidden;">
            <img src="{{ asset($selAv['image']) }}" alt="{{ $selAv['name'] }}" style="width:100%;height:100%;object-fit:cover;border-radius:.58rem;display:block;">
        </div>
        <span style="font-size:.82rem;color:var(--chalk-dim);">Hi, <strong style="color:var(--neon-teal);">{{ $studentName }}</strong></span>
        @endif
    </div>

    <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:700;color:var(--chalk-white);margin-bottom:.4rem;">Choose a category</h2>
    <p style="color:var(--chalk-dim);font-size:.85rem;margin-bottom:1.25rem;">Pick the word set you want to practice.</p>

    @if(count($categories) === 0)
    <div style="text-align:center;padding:2rem;color:var(--chalk-dim);border:1px dashed var(--muted-border);border-radius:1rem;margin-bottom:1.25rem;">
        <svg style="width:32px;height:32px;margin:0 auto .75rem;display:block;color:var(--chalk-dim);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H6.911a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661z"/></svg>
        No categories available. Ask your admin to add words.
    </div>
    @else
    <div style="display:flex;flex-direction:column;gap:.6rem;margin-bottom:1.25rem;max-height:320px;overflow-y:auto;">
        @foreach($categories as $cat)
        <button wire:click="$set('categoryId', {{ $cat['id'] }})"
            style="width:100%;padding:.875rem 1rem;background:{{ $categoryId == $cat['id'] ? 'rgba(0,245,212,.09)' : 'rgba(30,42,74,.6)' }};border:2px solid {{ $categoryId == $cat['id'] ? 'var(--neon-teal)' : 'var(--muted-border)' }};border-radius:.875rem;cursor:pointer;display:flex;align-items:center;gap:.875rem;transition:all .2s;text-align:left;">
            <div style="width:36px;height:36px;border-radius:8px;background:{{ $cat['color'] }}22;border:1px solid {{ $cat['color'] }}66;flex-shrink:0;display:flex;align-items:center;justify-content:center;">
                <div style="width:12px;height:12px;border-radius:50%;background:{{ $cat['color'] }};"></div>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-family:'Space Grotesk',sans-serif;font-weight:600;font-size:.9rem;color:{{ $categoryId == $cat['id'] ? 'var(--neon-teal)' : 'var(--chalk-white)' }};">{{ $cat['name'] }}</div>
                @if($cat['description'])<div style="font-size:.75rem;color:var(--chalk-dim);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $cat['description'] }}</div>@endif
            </div>
            <div style="font-size:.72rem;color:var(--chalk-dim);flex-shrink:0;">{{ $cat['word_count'] }} ready{{ $categoryId == $cat['id'] ? ' *' : '' }}</div>
        </button>
        @endforeach
    </div>
    @endif

    @error('categoryId')<div style="color:var(--neon-coral);font-size:.78rem;margin-bottom:.75rem;">{{ $message }}</div>@enderror

    @php $selectedCategory = collect($categories)->firstWhere('id', $categoryId); @endphp
    @if($selectedCategory && $selectedCategory['word_count'] < 1)
    <div style="color:var(--neon-amber);font-size:.78rem;margin-bottom:.75rem;">This category has no playable words yet.</div>
    @endif

    <button wire:click="goToStep3" @if(!$categoryId || ($selectedCategory && $selectedCategory['word_count'] < 1)) disabled @endif
        style="width:100%;padding:.9rem;background:{{ $categoryId && (!$selectedCategory || $selectedCategory['word_count'] > 0) ? 'var(--neon-teal)' : 'var(--muted-border)' }};color:{{ $categoryId && (!$selectedCategory || $selectedCategory['word_count'] > 0) ? '#0a1628' : 'var(--chalk-dim)' }};border:none;border-radius:.875rem;font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:.95rem;cursor:{{ $categoryId && (!$selectedCategory || $selectedCategory['word_count'] > 0) ? 'pointer' : 'not-allowed' }};display:flex;align-items:center;justify-content:center;gap:.4rem;">
        Continue
        <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
    </button>

    {{-- STEP 3: Mode --}}
    @elseif($step === 3)
    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem;">
        <button wire:click="goBack" style="background:transparent;border:1px solid var(--muted-border);border-radius:.5rem;color:var(--chalk-dim);padding:.3rem .65rem;cursor:pointer;font-size:.8rem;">&larr; Back</button>
    </div>

    <h2 style="font-family:'Space Grotesk',sans-serif;font-size:1.4rem;font-weight:700;color:var(--chalk-white);margin-bottom:.4rem;">Choose mode and question count</h2>
    <p style="color:var(--chalk-dim);font-size:.85rem;margin-bottom:1.25rem;">Set the session style, then decide how many words should appear.</p>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;margin-bottom:1.5rem;">
        <button wire:click="$set('mode','practice')" style="padding:1.25rem 1rem;background:{{ $mode === 'practice' ? 'rgba(0,245,212,.1)' : 'rgba(30,42,74,.6)' }};border:2px solid {{ $mode === 'practice' ? 'var(--neon-teal)' : 'var(--muted-border)' }};border-radius:1rem;cursor:pointer;text-align:center;transition:all .2s;">
            <div style="width:40px;height:40px;border-radius:10px;background:rgba(0,245,212,.12);display:flex;align-items:center;justify-content:center;margin:0 auto .6rem;">
                <svg style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="var(--neon-teal)" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/></svg>
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:.9rem;color:{{ $mode === 'practice' ? 'var(--neon-teal)' : 'var(--chalk-white)' }};margin-bottom:.3rem;">Practice</div>
            <div style="font-size:.72rem;color:var(--chalk-dim);line-height:1.5;">Unlimited replays. Learn at your pace.</div>
        </button>

        <button wire:click="$set('mode','exam')" style="padding:1.25rem 1rem;background:{{ $mode === 'exam' ? 'rgba(255,184,48,.08)' : 'rgba(30,42,74,.6)' }};border:2px solid {{ $mode === 'exam' ? 'var(--neon-amber)' : 'var(--muted-border)' }};border-radius:1rem;cursor:pointer;text-align:center;transition:all .2s;">
            <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,184,48,.12);display:flex;align-items:center;justify-content:center;margin:0 auto .6rem;">
                <svg style="width:20px;height:20px;" fill="none" viewBox="0 0 24 24" stroke="var(--neon-amber)" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
            </div>
            <div style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:.9rem;color:{{ $mode === 'exam' ? 'var(--neon-amber)' : 'var(--chalk-white)' }};margin-bottom:.3rem;">Exam</div>
            <div style="font-size:.72rem;color:var(--chalk-dim);line-height:1.5;">Max 2 plays per word. Like the real deal.</div>
        </button>
    </div>

    <div style="background:rgba(0,0,0,.2);border-radius:.875rem;padding:1rem;margin-bottom:1.25rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:.35rem;">
            <label for="questionCount" style="font-family:'Space Grotesk',sans-serif;font-weight:700;font-size:.9rem;color:var(--chalk-white);">Number of questions</label>
            <span style="font-size:.74rem;color:var(--chalk-dim);">Max {{ $this->maxQuestionCount }}</span>
        </div>
        <p style="font-size:.76rem;color:var(--chalk-dim);margin:0 0 .75rem 0;">Choose between 1 and {{ $this->maxQuestionCount }} words for this category.</p>
        <input
            id="questionCount"
            wire:model.live="questionCount"
            class="question-count-input"
            type="number"
            min="1"
            max="{{ $this->maxQuestionCount }}"
            inputmode="numeric"
            style="width:100%;background:rgba(30,42,74,.8);border:2px solid {{ $errors->has('questionCount') ? 'var(--neon-coral)' : 'var(--muted-border)' }};border-radius:.75rem;color:var(--chalk-white);font-family:'Space Grotesk',sans-serif;font-size:1rem;padding:.8rem 1rem;outline:none;"
            onfocus="this.style.borderColor='var(--neon-teal)'"
            onblur="this.style.borderColor='var(--muted-border)'"
        >
        @error('questionCount')<div style="color:var(--neon-coral);font-size:.78rem;margin-top:.45rem;">{{ $message }}</div>@enderror
    </div>

    @php
        $selAv2 = collect($this->avatars)->firstWhere('id', $avatar);
        $selCat = collect($categories)->firstWhere('id', $categoryId);
    @endphp
    <div style="background:rgba(0,0,0,.2);border-radius:.875rem;padding:.875rem 1rem;margin-bottom:1.25rem;">
        <div style="font-size:.65rem;color:var(--chalk-dim);letter-spacing:.08em;margin-bottom:.6rem;">SESSION SUMMARY</div>
        <div style="display:flex;flex-direction:column;gap:.35rem;font-size:.82rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;">
                <span style="color:var(--chalk-dim);">Player</span>
                <span style="display:inline-flex;align-items:center;gap:.55rem;color:var(--chalk-white);font-weight:600;text-align:right;">
                    @if($selAv2)
                    <span style="width:32px;height:32px;border-radius:.75rem;background:linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.02));border:1px solid {{ $selAv2['color'] }}55;padding:.12rem;overflow:hidden;flex-shrink:0;">
                        <img src="{{ asset($selAv2['image']) }}" alt="{{ $selAv2['name'] }}" style="width:100%;height:100%;object-fit:cover;border-radius:.58rem;display:block;">
                    </span>
                    @endif
                    <span>{{ $studentName }}</span>
                </span>
            </div>
            @if($selCat)<div style="display:flex;justify-content:space-between;"><span style="color:var(--chalk-dim);">Category</span><span style="color:var(--neon-teal);font-weight:600;">{{ $selCat['name'] }}</span></div>@endif
            <div style="display:flex;justify-content:space-between;"><span style="color:var(--chalk-dim);">Mode</span><span style="color:{{ $mode === 'exam' ? 'var(--neon-amber)' : 'var(--neon-teal)' }};font-weight:600;">{{ $mode === 'practice' ? 'Practice' : 'Exam' }}</span></div>
            <div style="display:flex;justify-content:space-between;"><span style="color:var(--chalk-dim);">Questions</span><span style="color:var(--chalk-white);font-weight:600;">{{ $questionCount ?: '-' }}</span></div>
        </div>
    </div>

    <button wire:click="startSession" wire:loading.attr="disabled" wire:target="startSession"
        style="width:100%;padding:.9rem;background:var(--neon-teal);color:#0a1628;border:none;border-radius:.875rem;font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:.95rem;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:.4rem;">
        <svg style="width:16px;height:16px;flex-shrink:0;display:block;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653Z"/></svg>
        <span>Let's Go!</span>
    </button>
    @endif

    </div>{{-- end card --}}

    <div style="margin-top:1.25rem;">
        <a href="/" style="color:var(--chalk-dim);font-size:.82rem;text-decoration:none;" onmouseover="this.style.color='var(--neon-teal)'" onmouseout="this.style.color='var(--chalk-dim)'">&larr; Back to home</a>
    </div>
</div>

<style>
    .question-count-input::-webkit-outer-spin-button,
    .question-count-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .question-count-input[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
    }
</style>


