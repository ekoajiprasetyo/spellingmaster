<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->favicon(asset('favicon.svg'))
            ->brandName('SpellMaster')
            ->brandLogo(new HtmlString(<<<'HTML'
                <div style="display:inline-flex;align-items:center;gap:0.4rem;font-weight:800;color:inherit;">
                    <span style="font-size:1.05rem;line-height:1;color:inherit;">&#10022;</span>
                    <span style="color:inherit;">SpellMaster</span>
                </div>
            HTML))
            ->spa()                           // Fix 5: SPA mode — navigasi tanpa full page reload (instant)
            ->colors([
                // Color::Teal = Tailwind teal scale (terstandarisasi, predictable di light & dark mode)
                // Teal-600 = #0d9488 → kontras 5.22:1 vs white ✅ WCAG AA (light mode button)
                // Teal-700 = #0f766e → kontras 6.72:1 vs white ✅ WCAG AA (dark mode / hover)
                // #00F5D4 (PRD neon teal) dipakai di Phase 2 public site (background gelap #1A1A2E)
                'primary' => Color::Teal,
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        .fi-panel-admin .fi-btn.fi-color:not(.fi-outlined) {
                            --bg: var(--color-300) !important;
                            --hover-bg: var(--color-400) !important;
                            --text: #111827 !important;
                            --hover-text: #111827 !important;
                        }

                        .dark .fi-panel-admin .fi-btn.fi-color:not(.fi-outlined) {
                            --dark-text: #ffffff !important;
                            --dark-hover-text: #ffffff !important;
                        }

                        .fi-panel-admin .fi-btn.fi-color:not(.fi-outlined) > .fi-icon {
                            color: var(--text) !important;
                        }

                        .dark .fi-panel-admin .fi-btn.fi-color:not(.fi-outlined) > .fi-icon {
                            color: var(--dark-text) !important;
                        }
                    </style>
                HTML)
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
