<?php

namespace App\Filament\Personal\Widgets;

use App\Models\Holiday;
use App\Models\Timesheet;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class PersonalWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();

        return [
            Stat::make('Pending Holidays', $this->getPendingHoliday($user)),
            Stat::make('Approved Holidays', $this->getApprovedHoliday($user)),
            Stat::make('Total work', $this->getTotalWork($user)),
        ];
    }

    protected function getPendingHoliday(User $user): int
    {
        return Holiday::where('user_id', $user->id)
            ->where('type', 'pending')
            ->count();
    }

    protected function getApprovedHoliday(User $user): int
    {
        return Holiday::where('user_id', $user->id)
            ->where('type', 'approved')
            ->count();
    }

    protected function getTotalWork(User $user)
    {
        $timesheets = Timesheet::where('user_id', $user->id)
            ->where('type', 'work')
            ->whereDate('created_at', Carbon::today())
            ->get();

        $sumSeconds = 0;

        foreach ($timesheets as $timesheet) {

            if (!$timesheet->day_out) {
                continue;
            }

            $startTime = Carbon::parse($timesheet->day_out);
            $finishTime = Carbon::parse($timesheet->day_in);

            $totalDuration = $finishTime->diffInSeconds($startTime);
            $sumSeconds += $totalDuration;
        }

        return gmdate('H:i:s', $sumSeconds);
    }
}
