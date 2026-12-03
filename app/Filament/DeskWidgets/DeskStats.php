<?php

namespace App\Filament\DeskWidgets;

use App\Models\SalonDashboardRecord;
use App\Models\SalonDashboardParty;
use App\Models\SalonDashboardCash;
use App\Models\SalonDashboardCrew;
use App\Models\SalonDashboardSupply;
use App\Models\SalonDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Salon Dashboard', (string) SalonDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Salon Dashboard', (string) SalonDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Juniperfield', (string) SalonDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) SalonDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Salon Dashboard', (string) SalonDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Juniperfield', (string) SalonDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
