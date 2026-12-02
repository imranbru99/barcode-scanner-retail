<?php

namespace App\Filament\DeskWidgets;

use App\Models\BarcodeScannerRetailRecord;
use App\Models\BarcodeScannerRetailParty;
use App\Models\BarcodeScannerRetailCash;
use App\Models\BarcodeScannerRetailCrew;
use App\Models\BarcodeScannerRetailSupply;
use App\Models\BarcodeScannerRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Barcode Scanner Retail', (string) BarcodeScannerRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Barcode Scanner Retail', (string) BarcodeScannerRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenlane', (string) BarcodeScannerRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) BarcodeScannerRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Barcode Scanner Retail', (string) BarcodeScannerRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenlane', (string) BarcodeScannerRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
