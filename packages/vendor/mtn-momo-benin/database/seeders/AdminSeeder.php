<?php

namespace Vendor\MtnMomoBenin\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('MTN_MOMO_ADMIN_PASSWORD', null);

        if (!$password) {
            $password = bin2hex(random_bytes(8));
            $this->command->warn('Aucun mot de passe défini (MTN_MOMO_ADMIN_PASSWORD). Mot de passe généré : ' . $password);
            $this->command->warn('⚠️  Notez ce mot de passe, il ne sera plus affiché !');
        }

        User::updateOrCreate(
            ['email' => 'admin@mtnmomo.local'],
            [
                'name'     => 'Administrateur MTN MOMO',
                'email'    => 'admin@mtnmomo.local',
                'password' => Hash::make($password),
            ]
        );

        $this->command->info('Administrateur créé/mis à jour : admin@mtnmomo.local');
    }
}
