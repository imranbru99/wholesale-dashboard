<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleDashboardRecord;
use App\Models\WholesaleDashboardParty;
use App\Models\WholesaleDashboardCash;
use App\Models\WholesaleDashboardCrew;
use App\Models\WholesaleDashboardSupply;
use App\Models\WholesaleDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Dashboard', (string) WholesaleDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Dashboard', (string) WholesaleDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Hearthbarn', (string) WholesaleDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) WholesaleDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Dashboard', (string) WholesaleDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Hearthbarn', (string) WholesaleDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
