<?php

namespace App\Console\Commands;

use App\Mail\HolidayPending;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmails extends Command
{
    protected $signature = 'test:emails';
    protected $description = 'Enviar un email de prueba para vacaciones pendientes';

    public function handle()
    {
        $user = User::first(); 

        if (!$user) {
            $this->error('No se encontró ningún usuario.');
            return;
        }

        $this->info("Enviando a: {$user->email}");

        $dataToSend = [
            'day' => now()->format('Y-m-d'),
            'name' => $user->name,
            'email' => $user->email,
        ];
        
        // PASAMOS LOS DATOS AL CONSTRUCTOR
        Mail::to($user)->send(new HolidayPending($dataToSend));
        
        $this->info('¡Correo enviado!');
    }
}