<?php

namespace App\Filament\DeskWidgets;

use App\Models\ScanDoc;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Scans', (string) ScanDoc::query()->count())
                ->description('Scantray records')
                ->color('primary'),
        ];
    }
}
