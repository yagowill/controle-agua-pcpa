<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Cria o usuário administrador inicial do SCEA/PCPA.
     * Executar apenas em ambiente de desenvolvimento/primeiro deploy.
     *
     * A senha inicial vem da variável de ambiente ADMIN_PASSWORD e nunca
     * deve ser versionada. Sem ela, o seeder falha em vez de criar um
     * administrador com senha conhecida.
     */
    public function run(): void
    {
        $username = env('ADMIN_USERNAME', 'yago.martins');

        // Verifica se já existe para evitar duplicatas
        if (User::where('username', $username)->exists()) {
            $this->command->info('Usuário admin já existe. Seeder ignorado.');

            return;
        }

        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            throw new RuntimeException(
                'Defina a variável de ambiente ADMIN_PASSWORD antes de executar o seeder do administrador inicial.'
            );
        }

        User::create([
            'name' => env('ADMIN_NAME', 'Yago Martins'),
            'username' => $username,
            'matricula' => null,
            'email' => env('ADMIN_EMAIL') ?: null,
            'password' => Hash::make($password),
            'role' => 'admin',
            'sector' => 'ALMOXARIFADO',
            'is_active' => true,
            // Por segurança, exige a troca da senha inicial no primeiro acesso
            'must_change_password' => true,
        ]);

        $this->command->info("Usuário admin criado: {$username} (troca de senha obrigatória no primeiro acesso)");
    }
}
