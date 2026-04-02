<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\CargoQuote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Bookings (Pending)', Booking::where('status', 'pending')->count())
                ->description('Needs your attention')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
                
            Stat::make('Confirmed Bookings', Booking::where('status', 'confirmed')->count())
                ->description('Upcoming trips')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
                
            Stat::make('Pending Cargo Quotes', CargoQuote::where('status', 'pending')->count())
                ->description('Pending cargo requests')
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),
        ];
    }
}
