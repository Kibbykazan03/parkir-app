<?php

namespace App\Filament\Widgets;

use App\Models\Parking;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class StatsOverview extends BaseWidget
{
    // 👇 TARUH DI SINI
    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->roles->pluck('name')->contains('admin');
    }



    protected function getCards(): array
    {
        return [
            Card::make(
                'Kendaraan Hari Ini',
                Parking::whereDate('time_in', today())->count()
            ),

            Card::make(
                'Masih Parkir',
                Parking::where('status', 'in')->count()
            ),

            Card::make(
                'Pendapatan Hari Ini',
                'Rp ' . number_format(
                    Parking::whereDate('time_out', today())->sum('price'),
                    0,
                    ',',
                    '.'
                )
            ),
        ];
    }
}
