<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $seoTitle = config('spellmaster.seo.title');
        $seoDescription = config('spellmaster.seo.description');
        $seoKeywords = config('spellmaster.seo.keywords');
        $seoImage = str_starts_with(config('spellmaster.seo.image'), 'http')
            ? config('spellmaster.seo.image')
            : url(config('spellmaster.seo.image'));
        $canonicalUrl = url()->current();
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="{{ config('spellmaster.seo.robots') }}">
    <meta name="theme-color" content="{{ config('spellmaster.seo.theme_color') }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('spellmaster.seo.site_name') }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600;700;800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --ink: #1A1A2E; --ink2: #16213E; --border: #2A2D5E;
            --white: #F0EDE6; --dim: #9896A4;
            --teal: #00F5D4; --amber: #FFB830; --coral: #FF6B6B;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 16px; scroll-behavior: smooth; }
        body { background: var(--ink); color: var(--white); font-family: 'Inter', sans-serif; min-height: 100vh; overflow-x: hidden; }

        .font-display { font-family: 'Space Grotesk', sans-serif; }

        /* Grid bg */
        .bg-grid::before {
            content: '';
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image: linear-gradient(rgba(42,45,94,.35) 1px, transparent 1px), linear-gradient(90deg, rgba(42,45,94,.35) 1px, transparent 1px);
            background-size: 44px 44px;
        }

        /* Glow blobs */
        .blob { position: fixed; border-radius: 50%; pointer-events: none; z-index: 0; }

        .nav {
            position: relative; z-index: 10;
            padding: 1rem 1.25rem;
            display: flex; align-items: center; justify-content: center;
        }
        .logo {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.3rem; font-weight: 800; color: var(--teal);
            text-shadow: 0 0 20px rgba(0,245,212,.5);
            display: flex; align-items: center; gap: .4rem;
        }

        /* ── HERO ── */
        .hero {
            position: relative; z-index: 1;
            padding: 1.5rem 1.25rem 3rem;
            display: flex; flex-direction: column; align-items: center;
            text-align: center; gap: 1.75rem;
        }
        .badge {
            display: inline-flex; align-items: center; gap: .4rem;
            background: rgba(0,245,212,.08); border: 1px solid rgba(0,245,212,.25);
            border-radius: 9999px; padding: .3rem .9rem;
            font-size: .75rem; color: var(--teal); font-family: 'Space Grotesk', sans-serif;
            letter-spacing: .06em;
        }
        .hero h1 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(2.4rem, 8vw, 4rem);
            font-weight: 800; line-height: 1.1; color: var(--white);
        }
        .hero h1 span { color: var(--teal); }
        .hero p { color: var(--dim); font-size: .95rem; line-height: 1.7; max-width: 340px; }

        .btn-primary {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            background: var(--teal); color: #0a1628;
            font-family: 'Space Grotesk', sans-serif; font-weight: 800; font-size: 1rem;
            padding: .95rem 2rem; border-radius: .875rem; border: none; cursor: pointer;
            width: 100%; max-width: 320px;
            box-shadow: 0 0 25px rgba(0,245,212,.4); text-decoration: none;
            transition: all .2s ease; letter-spacing: .02em;
        }
        .btn-primary:hover { background: #00e0bf; box-shadow: 0 0 40px rgba(0,245,212,.65); transform: translateY(-2px); }

        .btn-secondary {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            background: transparent; color: var(--dim); border: 1px solid var(--border);
            font-family: 'Inter', sans-serif; font-weight: 500; font-size: .9rem;
            padding: .85rem 1.75rem; border-radius: .875rem; cursor: pointer;
            text-decoration: none; transition: all .2s ease;
        }
        .btn-secondary:hover { border-color: var(--teal); color: var(--teal); }

        /* Demo card — hidden mobile, shown desktop */
        .demo-wrap { display: none; }

        /* ── STATS ── */
        .stats { display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
        .stat {
            background: rgba(0,245,212,.06); border: 1px solid rgba(0,245,212,.15);
            border-radius: .75rem; padding: .75rem 1.25rem; text-align: center; min-width: 90px;
        }
        .stat-val { font-family: 'Space Grotesk', sans-serif; font-size: 1.3rem; font-weight: 800; color: var(--teal); }
        .stat-val.amber { color: var(--amber); }
        .stat-val.coral { color: var(--coral); }
        .stat-lbl { font-size: .72rem; color: var(--dim); margin-top: .2rem; }

        /* ── HOW TO PLAY ── */
        .section { position: relative; z-index: 1; padding: 3rem 1.25rem; }
        .section-title { font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; font-weight: 700; color: var(--white); text-align: center; margin-bottom: .5rem; }
        .section-sub { color: var(--dim); font-size: .875rem; text-align: center; margin-bottom: 2rem; }

        .steps { display: flex; flex-direction: column; gap: 1rem; }
        .step-card {
            background: var(--ink2); border: 1px solid var(--border);
            border-radius: 1rem; padding: 1.25rem;
            display: flex; align-items: flex-start; gap: 1rem;
            transition: all .3s ease;
        }
        .step-card:hover { border-color: rgba(0,245,212,.3); transform: translateY(-2px); }
        .step-icon {
            width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .step-card h3 { font-family: 'Space Grotesk', sans-serif; font-size: .95rem; font-weight: 700; color: var(--white); margin-bottom: .3rem; }
        .step-card p { color: var(--dim); font-size: .82rem; line-height: 1.6; }

        /* ── CTA BOTTOM ── */
        .cta-section {
            position: relative; z-index: 1;
            padding: 2rem 1.25rem 3rem; text-align: center;
        }
        .cta-section h2 { font-family: 'Space Grotesk', sans-serif; font-size: 1.6rem; font-weight: 800; color: var(--white); margin-bottom: .5rem; }
        .cta-section p { color: var(--dim); font-size: .875rem; margin-bottom: 1.5rem; }

        /* ── FOOTER ── */
        footer { position: relative; z-index: 1; border-top: 1px solid var(--border); padding: 1.25rem; text-align: center; }
        footer p { color: var(--dim); font-size: .75rem; }

        /* ── DESKTOP ── */
        @media (min-width: 768px) {
            .nav { justify-content: space-between; padding: 1.25rem 3rem; }
            .hero { padding: 3rem 3rem 4rem; flex-direction: row; text-align: left; justify-content: center; gap: 4rem; max-width: 1200px; margin: 0 auto; }
            .hero-text { flex: 1; max-width: 520px; }
            .hero h1 { font-size: clamp(3rem, 4vw, 4.5rem); }
            .hero p { max-width: 440px; font-size: 1.05rem; }
            .btn-primary { width: auto; }
            .hero-actions { flex-direction: row !important; }
            .demo-wrap { display: flex; flex: 1; justify-content: center; max-width: 420px; }
            .stats { justify-content: flex-start; }
            .section { padding: 4rem 3rem; max-width: 1200px; margin: 0 auto; }
            .section-title { font-size: 2rem; }
            .steps { flex-direction: row; }
            .step-card { flex-direction: column; text-align: center; align-items: center; flex: 1; }
            .cta-section { padding: 3rem 3rem 4rem; }
            .cta-section h2 { font-size: 2.2rem; }
        }

        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes neon-pulse { 0%,100% { box-shadow: 0 0 15px rgba(0,245,212,.4); } 50% { box-shadow: 0 0 35px rgba(0,245,212,.8); } }
        @keyframes slide-up { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }

        .anim-float { animation: float 4s ease-in-out infinite; }
        .anim-slide { animation: slide-up .6s ease both; }
        .anim-slide-d1 { animation: slide-up .6s .1s ease both; }
        .anim-slide-d2 { animation: slide-up .6s .2s ease both; }
        .neon-pulse { animation: neon-pulse 2.5s ease-in-out infinite; }
    </style>
</head>
<body class="bg-grid">

    {{-- Ambient blobs --}}
    <div class="blob" style="top:-15%;left:-10%;width:500px;height:500px;background:radial-gradient(circle,rgba(0,245,212,.06) 0%,transparent 70%);"></div>
    <div class="blob" style="bottom:-20%;right:-10%;width:600px;height:600px;background:radial-gradient(circle,rgba(96,165,250,.04) 0%,transparent 70%);"></div>

    {{-- NAV --}}
    <nav class="nav">
        <div class="logo">
            <span style="font-size:1.1rem;line-height:1;">✦</span>
            SpellMaster
        </div>
    </nav>

    {{-- HERO --}}
    <div class="hero">
        <div class="hero-text">
            <div class="badge anim-slide" style="margin-bottom:1.25rem;">
                <svg style="width:10px;height:10px;fill:var(--teal);" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                Spelling Bee App
            </div>

            <h1 class="anim-slide-d1">
                Listen.<br>
                <span>Spell.</span><br>
                Win.
            </h1>

            <p class="anim-slide-d2" style="margin:1.25rem 0 2rem;">
                Train your spelling with natural AI voices. Hear a word, spell it letter by letter, and track your score.
            </p>

            <div class="hero-actions anim-slide-d2" style="display:flex;flex-direction:column;align-items:center;gap:.75rem;">
                <a href="/play" class="btn-primary neon-pulse">
                    <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653Z"/></svg>
                    Start Practicing
                </a>
                <a href="#how-it-works" class="btn-secondary">
                    How it works
                    <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                </a>
            </div>

            {{-- Stats --}}
            <div class="stats" style="margin-top:2rem;">
                <div class="stat">
                    <div class="stat-val">Free</div>
                    <div class="stat-lbl">No account needed</div>
                </div>
                <div class="stat">
                    <div class="stat-val amber">Neural</div>
                    <div class="stat-lbl">AI voice quality</div>
                </div>
                <div class="stat">
                    <div class="stat-val coral">STT</div>
                    <div class="stat-lbl">Voice spelling input</div>
                </div>
            </div>
        </div>

        {{-- Demo card (desktop only) --}}
        <div class="demo-wrap anim-float">
            <div style="width:100%;background:var(--ink2);border:1px solid var(--border);border-radius:1.5rem;padding:1.75rem;box-shadow:0 25px 60px rgba(0,0,0,.5);">
                <div style="text-align:center;margin-bottom:1.5rem;">
                    <div style="font-size:.7rem;color:var(--dim);letter-spacing:.1em;margin-bottom:.75rem;">WORD #4 &nbsp;•&nbsp; ANIMALS</div>
                    <div style="width:68px;height:68px;border-radius:50%;background:rgba(0,245,212,.1);border:2px solid var(--teal);display:flex;align-items:center;justify-content:center;margin:0 auto;" class="neon-pulse">
                        <svg style="width:26px;height:26px;color:var(--teal);" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/></svg>
                    </div>
                    <div style="font-size:.78rem;color:var(--dim);margin-top:.6rem;">Tap PLAY to hear the word</div>
                </div>
                <div style="margin-bottom:1.25rem;">
                    <div style="font-size:.65rem;color:var(--dim);letter-spacing:.08em;margin-bottom:.6rem;">YOUR SPELLING:</div>
                    <div style="display:flex;gap:.35rem;flex-wrap:wrap;">
                        @foreach(['B','U','T','T','E','R','F','L'] as $l)
                        <div style="width:44px;height:44px;border-radius:8px;background:var(--ink);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-weight:700;font-size:1.1rem;color:var(--white);">{{ $l }}</div>
                        @endforeach
                        <div style="width:44px;height:44px;border-radius:8px;border:2px solid var(--teal);background:rgba(0,245,212,.06);display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-weight:700;font-size:1.1rem;color:var(--teal);animation:neon-pulse 1.5s ease-in-out infinite;">Y</div>
                    </div>
                </div>
                <div style="background:var(--border);border-radius:9999px;height:5px;margin-bottom:1.1rem;">
                    <div style="width:40%;height:100%;border-radius:9999px;background:linear-gradient(90deg,var(--teal),#00a8e8);"></div>
                </div>
                <div style="padding:.8rem;background:var(--teal);border-radius:.75rem;font-family:'Space Grotesk',sans-serif;font-weight:800;font-size:.95rem;color:#0a1628;text-align:center;">DONE</div>
            </div>
        </div>
    </div>

    {{-- HOW IT WORKS --}}
    <div id="how-it-works" class="section">
        <h2 class="section-title">How It Works</h2>
        <p class="section-sub">Three simple steps to improve your spelling</p>

        <div class="steps">
            <div class="step-card">
                <div class="step-icon" style="background:rgba(0,245,212,.1);border:1px solid rgba(0,245,212,.25);">
                    <svg style="width:22px;height:22px;" fill="none" viewBox="0 0 24 24" stroke="var(--teal)" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                </div>
                <div>
                    <h3>Pick Your Avatar</h3>
                    <p>Choose a character, enter your name, and select a word category to match your level.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-icon" style="background:rgba(255,184,48,.1);border:1px solid rgba(255,184,48,.25);">
                    <svg style="width:22px;height:22px;" fill="none" viewBox="0 0 24 24" stroke="var(--amber)" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"/></svg>
                </div>
                <div>
                    <h3>Listen &amp; Spell</h3>
                    <p>Hit PLAY to hear the word spoken naturally. Say each letter aloud — the app captures your voice.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-icon" style="background:rgba(255,107,107,.1);border:1px solid rgba(255,107,107,.25);">
                    <svg style="width:22px;height:22px;" fill="none" viewBox="0 0 24 24" stroke="var(--coral)" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/></svg>
                </div>
                <div>
                    <h3>Score &amp; Improve</h3>
                    <p>Get instant feedback. See your score, accuracy, and which words need more practice.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- CTA BOTTOM --}}
    <div class="cta-section">
        <h2>Ready to Compete?</h2>
        <p>Free. No sign-up. Start in seconds.</p>
        <a href="/play" class="btn-primary" style="max-width:280px;margin:0 auto;">
            <svg style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 010 1.972l-11.54 6.347a1.125 1.125 0 01-1.667-.986V5.653Z"/></svg>
            Start Now — It's Free
        </a>
    </div>

    <footer>
        <p>SpellMaster — Built for spelling bee competitors</p>
    </footer>

    @livewireScripts
</body>
</html>

