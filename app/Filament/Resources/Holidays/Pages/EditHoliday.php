<?php

namespace App\Filament\Resources\Holidays\Pages;

use App\Filament\Resources\Holidays\HolidayResource;
use App\Mail\HolidayApproved;
use App\Mail\HolidayDecline;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;

class EditHoliday extends EditRecord
{
    protected static string $resource = HolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        if ($record->type === 'approved') {
            $user = User::find($record->user_id);

            $mailData = [
                'name'  => $user->name,
                'email' => $user->email,
                'day'   => $record->day,
            ];

            Mail::to($user->email)
                ->send(new HolidayApproved($mailData));

            Notification::make()
                ->title('Solicitud de vacaciones')
                ->body('El día ' . $record->day . ' está aprobado')
                ->sendToDatabase($user);
        }

        if ($record->type === 'decline') {
            $user = User::find($record->user_id);

            $mailData = [
                'name'  => $user->name,
                'email' => $user->email,
                'day'   => $record->day,
            ];

            Mail::to($user->email)
                ->send(new HolidayDecline($mailData));

            Notification::make()
                ->title('Solicitud de vacaciones')
                ->body('El día ' . $record->day . ' está rechazado')
                ->sendToDatabase($user);
        }

        return $record;
    }
}
