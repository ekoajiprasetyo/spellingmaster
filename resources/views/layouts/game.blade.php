<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    @php
        $pageTitle = trim($__env->yieldContent('title', 'SpellMaster') . ' | Practice Makes Perfect');
        $seoDescription = $description ?? config('spellmaster.seo.description');
        $seoImage = str_starts_with(config('spellmaster.seo.image'), 'http')
            ? config('spellmaster.seo.image')
            : url(config('spellmaster.seo.image'));
        $canonicalUrl = url()->current();
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ config('spellmaster.seo.keywords') }}">
    <meta name="robots" content="{{ config('spellmaster.seo.robots') }}">
    <meta name="theme-color" content="{{ config('spellmaster.seo.theme_color') }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('spellmaster.seo.site_name') }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">

    {{-- Google Fonts: Space Grotesk + Inter + JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --ink-black:   #1A1A2E;
            --ink-black-2: #0F0F1E;
            --slate-card:  #16213E;
            --slate-card-2:#1E2A4A;
            --muted-border:#2A2D5E;
            --chalk-white: #F0EDE6;
            --chalk-dim:   #B8B4AC;
            --neon-teal:   #00F5D4;
            --neon-teal-dim: #00C4A9;
            --neon-amber:  #FFB830;
            --neon-coral:  #FF6B6B;
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0; padding: 0;
            background-color: var(--ink-black);
            color: var(--chalk-white);
            font-family: 'Inter', sans-serif;
            min-height: 100%;
        }

        /* Typography */
        .font-display  { font-family: 'Space Grotesk', sans-serif; }
        .font-mono     { font-family: 'JetBrains Mono', monospace; }

        /* Glow effects */
        .glow-teal  { text-shadow: 0 0 20px rgba(0,245,212,0.6), 0 0 40px rgba(0,245,212,0.3); }
        .glow-amber { text-shadow: 0 0 20px rgba(255,184,48,0.6); }

        /* Neon border */
        .border-neon-teal  { border-color: var(--neon-teal); }
        .border-neon-amber { border-color: var(--neon-amber); }

        /* Card style */
        .card-slate {
            background: var(--slate-card);
            border: 1px solid var(--muted-border);
            border-radius: 1rem;
        }

        /* Gradient text */
        .text-gradient-teal {
            background: linear-gradient(135deg, var(--neon-teal), #00a8e8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Neon CTA button */
        .btn-neon {
            background: var(--neon-teal);
            color: var(--ink-black);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            border: none;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 0 20px rgba(0,245,212,0.4), 0 4px 15px rgba(0,0,0,0.3);
            letter-spacing: 0.02em;
        }
        .btn-neon:hover {
            background: #00ddc0;
            box-shadow: 0 0 35px rgba(0,245,212,0.7), 0 6px 20px rgba(0,0,0,0.4);
            transform: translateY(-2px);
        }
        .btn-neon:active { transform: translateY(0); }

        /* Ghost button */
        .btn-ghost {
            background: transparent;
            color: var(--chalk-dim);
            border: 1px solid var(--muted-border);
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: 'Inter', sans-serif;
        }
        .btn-ghost:hover {
            border-color: var(--neon-teal);
            color: var(--neon-teal);
            background: rgba(0,245,212,0.05);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--ink-black); }
        ::-webkit-scrollbar-thumb { background: var(--muted-border); border-radius: 3px; }

        /* Animated background particles (CSS) */
        .bg-grid {
            background-image:
                linear-gradient(rgba(42,45,94,0.5) 1px, transparent 1px),
                linear-gradient(90deg, rgba(42,45,94,0.5) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Neon pulse animation */
        @keyframes neon-pulse {
            0%, 100% { box-shadow: 0 0 10px rgba(0,245,212,0.4); }
            50%       { box-shadow: 0 0 25px rgba(0,245,212,0.8), 0 0 50px rgba(0,245,212,0.3); }
        }
        .neon-pulse { animation: neon-pulse 2.5s ease-in-out infinite; }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-8px); }
        }
        .float { animation: float 3s ease-in-out infinite; }

        @keyframes slide-up {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .slide-up { animation: slide-up 0.5s ease forwards; }

        @keyframes fade-in {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        .fade-in { animation: fade-in 0.4s ease forwards; }

        /* Step indicator */
        .step-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--muted-border);
            transition: all 0.3s ease;
        }
        .step-dot.active {
            background: var(--neon-teal);
            box-shadow: 0 0 10px rgba(0,245,212,0.6);
            width: 28px;
            border-radius: 5px;
        }
        .step-dot.done {
            background: var(--neon-teal-dim);
        }

        /* Category pill button */
        .category-pill {
            background: var(--slate-card-2);
            border: 2px solid var(--muted-border);
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--chalk-white);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
        }
        .category-pill:hover {
            border-color: var(--neon-teal);
            background: rgba(0,245,212,0.08);
        }
        .category-pill.selected {
            border-color: var(--neon-teal);
            background: rgba(0,245,212,0.12);
            box-shadow: 0 0 15px rgba(0,245,212,0.3);
            color: var(--neon-teal);
        }

        /* Mode card */
        .mode-card {
            background: var(--slate-card-2);
            border: 2px solid var(--muted-border);
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .mode-card:hover { border-color: var(--neon-teal); background: rgba(0,245,212,0.06); }
        .mode-card.selected {
            border-color: var(--neon-teal);
            background: rgba(0,245,212,0.1);
            box-shadow: 0 0 20px rgba(0,245,212,0.25);
        }

        /* Input style */
        .input-dark {
            background: var(--slate-card-2);
            border: 2px solid var(--muted-border);
            border-radius: 0.75rem;
            color: var(--chalk-white);
            font-family: 'Space Grotesk', sans-serif;
            font-size: 1.1rem;
            transition: border-color 0.2s ease;
            outline: none;
            width: 100%;
            padding: 0.875rem 1.25rem;
        }
        .input-dark::placeholder { color: var(--chalk-dim); }
        .input-dark:focus {
            border-color: var(--neon-teal);
            box-shadow: 0 0 0 3px rgba(0,245,212,0.15);
        }
    </style>
</head>
<body>
    {{-- Floating background grid --}}
    <div class="bg-grid" style="position:fixed;inset:0;z-index:0;pointer-events:none;opacity:0.6;"></div>

    {{-- Ambient glow blobs --}}
    <div style="position:fixed;top:-20%;left:-10%;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(0,245,212,0.07) 0%,transparent 70%);pointer-events:none;z-index:0;"></div>
    <div style="position:fixed;bottom:-20%;right:-10%;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(0,168,232,0.05) 0%,transparent 70%);pointer-events:none;z-index:0;"></div>

    <div style="position:relative;z-index:1;min-height:100vh;">
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>

