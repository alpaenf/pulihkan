<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Journal;
use App\Models\AiResult;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered users')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
                
            Stat::make('Total Journals', Journal::count())
                ->description('Journal entries')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
                
            Stat::make('AI Analyses', AiResult::count())
                ->description('Completed analyses')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('warning'),
                
            Stat::make('Avg Burnout Score', number_format(AiResult::avg('burnout_score') ?? 0, 1))
                ->description('Average burnout level')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color(AiResult::avg('burnout_score') > 60 ? 'danger' : 'success'),
        ];
    }
}
