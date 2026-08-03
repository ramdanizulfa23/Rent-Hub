<?php

namespace App\Filament\Seller;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationItem;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;

class SellerPanelProvider extends \Filament\PanelProvider
{
    protected function buildSidebarPremiumHtml(): string
    {
        $user = auth()->user();
        if (! $user) {
            return '';
        }

        $seller = $user->seller;
        if (! $seller) {
            return '';
        }

        $tier = $seller->tier ?? 'free';
        $isPremium = in_array($tier, ['silver', 'premium']);

        if ($isPremium) {
            return '<div class="p-3 mx-3 mb-3 rounded-lg bg-emerald-50 border border-emerald-200 text-center">'
                .'<span class="material-symbols-outlined text-emerald-600 text-xl align-middle" style="font-variation-settings: \'FILL\' 1;">verified</span>'
                .' <span class="text-sm font-semibold text-emerald-700">' . ucfirst($tier) . ' Aktif</span>'
                .'</div>';
        }

        return '<a href="/pricing" class="fi-sidebar-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-primary-600 hover:bg-primary-50 transition-colors mx-3 mb-3 cursor-pointer">'
            .'<span class="material-symbols-outlined text-lg" style="font-variation-settings: \'FILL\' 1;">rocket_launch</span>'
            .'Upgrade ke Pro'
            .'</a>';
    }

    protected function buildTopbarActionsHtml(): string
    {
        $user = auth()->user();
        if (! $user) {
            return '';
        }

        $seller = $user->seller;
        if (! $seller) {
            return '';
        }

        $tier = $seller->tier ?? 'free';
        $isPremium = in_array($tier, ['silver', 'premium']);

        $html = '<div class="flex items-center gap-2">';

        if ($isPremium) {
            $html .= '<span class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-sm font-semibold text-emerald-700 bg-emerald-100 border border-emerald-200">'
                .'<span class="material-symbols-outlined text-lg" style="font-variation-settings: \'FILL\' 1;">verified</span>'
                .ucfirst($tier)
                .'</span>';
        } else {
            $html .= '<a href="/pricing" class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 transition-colors cursor-pointer">'
                .'<span class="material-symbols-outlined text-lg" style="font-variation-settings: \'FILL\' 1;">rocket_launch</span>'
                .'Upgrade Pro'
                .'</a>';
        }

        $html .= '<a href="/" class="inline-flex items-center justify-center rounded-lg p-1.5 text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition-colors cursor-pointer" title="Kembali ke Website">'
            .'<span class="material-symbols-outlined text-lg" style="font-variation-settings: \'FILL\' 1;">exit_to_app</span>'
            .'</a>';

        $html .= '</div>';

        return $html;
    }

    protected function buildHeadAssetsHtml(): string
    {
        return '<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />';
    }

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('seller')
            ->path('vendor')
            ->login()
            ->authGuard('web')
            ->brandName('RentHub')
            ->brandLogo(asset('images/logo.svg'))
            ->brandLogoHeight('2.5rem')
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): HtmlString => new HtmlString($this->buildSidebarPremiumHtml())
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_END,
                fn (): HtmlString => new HtmlString($this->buildTopbarActionsHtml())
            )
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString($this->buildHeadAssetsHtml())
            )
            ->resources([
                \App\Filament\Seller\Resources\ItemResource::class,
                \App\Filament\Seller\Resources\RentalResource::class,
                \App\Filament\Seller\Resources\PayoutResource::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Seller/Widgets'), for: 'App\Filament\Seller\Widgets')
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}