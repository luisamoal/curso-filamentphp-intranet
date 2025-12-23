<?php

namespace App\Filament\Personal\Resources\Holidays\Pages;

use App\Filament\Personal\Resources\Holidays\HolidayResource;
use App\Mail\HolidayPending;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;

class CreateHoliday extends CreateRecord
{
    protected static string $resource = HolidayResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $data['type'] = 'pending';

        return $data;
    }

    protected function afterCreate(): void
    {
        $userAdmin = User::first();

        $dataToSend = [
            'day'   => $this->record->day,
            'name'  => User::find($this->record->user_id)->name,
            'email' => User::find($this->record->user_id)->email,
        ];

        if ($userAdmin && $userAdmin->email) {
            Mail::to($userAdmin->email)
                ->send(new HolidayPending($dataToSend));
        }

    }
}
