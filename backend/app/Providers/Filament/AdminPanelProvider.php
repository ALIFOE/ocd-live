<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/** Back-office Église Baptiste SHALOM : inscriptions, validation, paiements, planning des événements. */
class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->profile()
            ->brandName('Église Baptiste SHALOM · Administration')
            ->brandLogo(asset('images/brand/logo-shalom.svg'))
            ->darkModeBrandLogo(asset('images/brand/logo-shalom-white.svg'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('images/brand/favicon.svg'))
            ->colors([
                // Palette du gabarit AdminBite (themedesigner.in)
                'primary' => Color::hex('#7460ee'),
                'info' => Color::hex('#4798e8'),
                'success' => Color::hex('#22c6ab'),
                'warning' => Color::hex('#ffbc34'),
                'danger' => Color::hex('#ef6e6e'),
                'gray' => Color::Slate,
            ])
            ->font('Montserrat')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->navigationGroups(['Contenus', 'Inscriptions', 'Catalogue', 'Horaires', 'Participants'])
            ->navigationItems([
                NavigationItem::make('Voir le site')
                    ->url('/', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->sort(99),
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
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
