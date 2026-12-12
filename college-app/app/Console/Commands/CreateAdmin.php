<?php

namespace App\Console\Commands;

use App\Http\Controllers\Admin\ProfileController;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Creates an admin account, or gives an existing account admin rights:
 *
 *     php artisan admin:create
 *
 * The password is typed in hidden and stored hashed (bcrypt). It is never
 * written into the code, the .env file or the command line history.
 */
class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Create an admin account for the admin panel (asks for name, email and password)';

    public function handle(): int
    {
        $email = strtolower(trim((string) $this->ask('Email address')));
        $existing = User::where('email', $email)->first();

        $name = $existing?->name ?? (string) $this->ask('Full name');
        $password = (string) $this->secret('Password (min. 10 characters, upper and lower case letters and a number)');
        $confirm = (string) $this->secret('Type the password again');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password, 'password_confirmation' => $confirm],
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'confirmed', ProfileController::passwordRule()],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if ($existing && ! $this->confirm("An account with {$email} exists. Make it an admin and set this new password?")) {
            $this->info('Nothing changed.');

            return self::SUCCESS;
        }

        $user = $existing ?? new User(['email' => $email]);
        $user->name = $name;
        $user->password = $password;   // hashed by the model's "hashed" cast
        $user->is_admin = true;
        $user->save();

        $this->info(($existing ? 'Updated' : 'Created')." admin account for {$email}. Sign in at ".route('admin.login'));

        return self::SUCCESS;
    }
}
