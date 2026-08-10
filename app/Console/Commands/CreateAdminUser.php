<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
                            {email : Email администратора}
                            {--name=Administrator : Имя администратора}';

    protected $description = 'Создать администратора или назначить существующему пользователю роль admin';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $name = (string) $this->option('name');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Указан некорректный email.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->role = User::ROLE_ADMIN;
            $user->save();

            $this->info("Пользователю {$email} назначена роль admin.");

            return self::SUCCESS;
        }

        $password = $this->secret('Введите пароль администратора');

        if (! $password || strlen($password) < 8) {
            $this->error('Пароль должен содержать минимум 8 символов.');

            return self::FAILURE;
        }

        $passwordConfirmation = $this->secret('Повторите пароль');

        if ($password !== $passwordConfirmation) {
            $this->error('Пароли не совпадают.');

            return self::FAILURE;
        }

        $user = new User();

        $user->name = $name;
        $user->email = $email;
        $user->password = Hash::make($password);
        $user->role = User::ROLE_ADMIN;

        $user->save();

        $this->info("Администратор {$email} успешно создан.");

        return self::SUCCESS;
    }
}