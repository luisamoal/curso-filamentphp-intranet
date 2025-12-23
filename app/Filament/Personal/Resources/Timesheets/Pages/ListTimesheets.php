<?php

namespace App\Filament\Personal\Resources\Timesheets\Pages;

use App\Filament\Personal\Resources\Timesheets\TimesheetsResource;
use App\Models\Timesheet;
use Carbon\Carbon;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class ListTimesheets extends ListRecords
{
    protected static string $resource = TimesheetsResource::class;

    protected function getHeaderActions(): array
    {
        $lastTimesheet = Timesheet::where('user_id', Auth::user()->id)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastTimesheet === null) {
            return [
                Action::make('inwork')
                    ->label('Entrar a trabajar')
                    ->color('success')
                    ->icon('heroicon-o-play')
                    ->requiresConfirmation()
                    ->action(function () {
                        $user = Auth::user();

                        $timesheet = new Timesheet();
                        $timesheet->calendar_id = 1;
                        $timesheet->user_id = $user->id;
                        $timesheet->day_in = Carbon::now();
                        $timesheet->type = 'work';
                        $timesheet->save();
                    }),
            ];
        }

        return [
            Actions\CreateAction::make(),

            Action::make('inwork')
             
                ->label('Entrar a trabajar')
                ->color('success')
                ->icon('heroicon-o-play')
                ->requiresConfirmation()
                ->action(function () {
                    $user = Auth::user();

                    $timesheet = new Timesheet();
                    $timesheet->calendar_id = 1;
                    $timesheet->user_id = $user->id;
                    $timesheet->day_in = Carbon::now();
                    $timesheet->type = 'work';
                    $timesheet->save();

                    Notification::make()
                        ->title('has entrado a trabajar')
                        ->success()
                        ->send();
                }),

            Action::make('stopwork')
                ->label('parar de trabajar')
                ->color('success')
                ->icon('heroicon-o-stop')
                ->requiresConfirmation()
                ->action(function () use ($lastTimesheet) {
                    $lastTimesheet->day_out = Carbon::now(); 
                    $lastTimesheet->save();
                }),

            Action::make('inpause')
                ->label('Comenzar pausa')
                ->color('info')
                ->icon('heroicon-o-play')
                ->requiresConfirmation()
                ->action(function () use ($lastTimesheet) {
                    $lastTimesheet->day_out = Carbon::now();
                    $lastTimesheet->save();

                    $timesheet = new Timesheet();
                    $timesheet->calendar_id = 1;
                    $timesheet->user_id = Auth::user()->id;
                    $timesheet->day_in = Carbon::now();
                    $timesheet->type = 'pause';
                    $timesheet->save();
                }),

            Action::make('stopPause')
                ->label('Parar Pausa')
                ->color('info')
                ->icon('heroicon-o-stop')
                ->requiresConfirmation()
                ->action(function () use ($lastTimesheet) {
                    $lastTimesheet->day_out = Carbon::now();
                    $lastTimesheet->save();

                    $timesheet = new Timesheet();
                    $timesheet->calendar_id = 1;
                    $timesheet->user_id = Auth::user()->id;
                    $timesheet->day_in = Carbon::now();
                    $timesheet->type = 'work';
                    $timesheet->save();
                }),
        ];
    }
}
