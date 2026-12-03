<?php

namespace App\Filament\DeskWidgets;

use App\Models\HotelGrowthDashboardRecord;
use App\Models\HotelGrowthDashboardParty;
use App\Models\HotelGrowthDashboardCash;
use App\Models\HotelGrowthDashboardCrew;
use App\Models\HotelGrowthDashboardSupply;
use App\Models\HotelGrowthDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Hotel Growth Dashboard', (string) HotelGrowthDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Hotel Growth Dashboard', (string) HotelGrowthDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftmill', (string) HotelGrowthDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Warsaw', (string) HotelGrowthDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Hotel Growth Dashboard', (string) HotelGrowthDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftmill', (string) HotelGrowthDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PLN') . ' · live diary rows')->color('primary'),
        ];
    }
}
