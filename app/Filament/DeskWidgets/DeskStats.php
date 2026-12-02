<?php

namespace App\Filament\DeskWidgets;

use App\Models\PayRun;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Payroll', (string) PayRun::query()->count())
                ->description('Payrun records')
                ->color('primary'),
        ];
    }
}
