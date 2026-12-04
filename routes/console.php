<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


Artisan::command('sanad:create-admin', function () {
    $name = $this->ask('Admin name');
    $email = $this->ask('Admin email');
    $password = $this->secret('Password (at least 12 characters, mixed case, number and symbol)');
    $confirmation = $this->secret('Confirm password');

    $validator = \Illuminate\Support\Facades\Validator::make([
        'name' => $name,
        'email' => is_string($email) ? \Illuminate\Support\Str::lower(trim($email)) : $email,
        'password' => $password,
        'password_confirmation' => $confirmation,
    ], [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:admins,email'],
        'password' => ['required', 'string', 'max:72', 'confirmed', \Illuminate\Validation\Rules\Password::min(12)->mixedCase()->numbers()->symbols()],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }
        return 1;
    }

    $data = $validator->validated();
    $admin = new \App\Models\Admin;
    $admin->fill($data);
    $admin->super_admin = true;
    $admin->status = 'active';
    $admin->save();

    $this->info('Super Admin created. Verify email and enable 2FA on first sign-in.');
    return 0;
})->purpose('Create a Super Admin interactively without a shared default password');
