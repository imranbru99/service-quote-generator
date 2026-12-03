<?php

namespace App\Filament\DeskWidgets;

use App\Models\ServiceQuoteGeneratorRecord;
use App\Models\ServiceQuoteGeneratorParty;
use App\Models\ServiceQuoteGeneratorCash;
use App\Models\ServiceQuoteGeneratorCrew;
use App\Models\ServiceQuoteGeneratorSupply;
use App\Models\ServiceQuoteGeneratorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Service Quote Generator', (string) ServiceQuoteGeneratorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Service Quote Generator', (string) ServiceQuoteGeneratorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Goldenfield', (string) ServiceQuoteGeneratorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) ServiceQuoteGeneratorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Service Quote Generator', (string) ServiceQuoteGeneratorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Goldenfield', (string) ServiceQuoteGeneratorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
