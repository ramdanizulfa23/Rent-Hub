<?php

use App\Filament\Admin\AdminPanelProvider;
use App\Filament\Seller\SellerPanelProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    SellerPanelProvider::class,
];
