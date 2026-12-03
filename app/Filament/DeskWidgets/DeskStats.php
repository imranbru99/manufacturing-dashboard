<?php

namespace App\Filament\DeskWidgets;

use App\Models\ManufacturingDashboardRecord;
use App\Models\ManufacturingDashboardParty;
use App\Models\ManufacturingDashboardCash;
use App\Models\ManufacturingDashboardCrew;
use App\Models\ManufacturingDashboardSupply;
use App\Models\ManufacturingDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Manufacturing Dashboard', (string) ManufacturingDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Manufacturing Dashboard', (string) ManufacturingDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Grovehouse', (string) ManufacturingDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) ManufacturingDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Manufacturing Dashboard', (string) ManufacturingDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Grovehouse', (string) ManufacturingDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
