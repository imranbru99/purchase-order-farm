<?php

namespace App\Filament\DeskWidgets;

use App\Models\PurchaseOrderFarmRecord;
use App\Models\PurchaseOrderFarmParty;
use App\Models\PurchaseOrderFarmCash;
use App\Models\PurchaseOrderFarmCrew;
use App\Models\PurchaseOrderFarmSupply;
use App\Models\PurchaseOrderFarmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Purchase Order Farm', (string) PurchaseOrderFarmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Purchase Order Farm', (string) PurchaseOrderFarmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Civicpost', (string) PurchaseOrderFarmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) PurchaseOrderFarmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Purchase Order Farm', (string) PurchaseOrderFarmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Civicpost', (string) PurchaseOrderFarmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
