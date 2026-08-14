<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ResetAdmin extends Command
{
    protected $signature = 'tpv:reset-admin
                            {--email=admin@tpv.local : Correo del usuario a restablecer}
                            {--password=admin123 : Nueva contrasena}
                            {--pin=1234 : Nuevo PIN}';

    protected $description = 'Crea o restablece el usuario administrador (contrasena, PIN y activo=true).';

    public function handle(): int
    {
        $email = $this->option('email');
        $pass  = $this->option('password');
        $pin   = $this->option('pin');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => 'Administrador',
                'password' => $pass,   // el cast 'hashed' del modelo lo encripta
                'rol'      => 'admin',
                'pin'      => $pin,
                'activo'   => true,
            ]
        );

        $this->info('✅ Usuario administrador listo:');
        $this->line("   Email:    {$user->email}");
        $this->line("   Password: {$pass}");
        $this->line("   PIN:      {$pin}");
        $this->line("   Activo:   si");

        return self::SUCCESS;
    }
}
