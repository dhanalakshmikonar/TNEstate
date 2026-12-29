<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('estates:grant-admin {email}', function (string $email) {
    $user = User::where('email', $email)->first();

    if (! $user) {
        $this->error('No registered account matches that email address.');
        return 1;
    }

    if ($user->is_admin) {
        $this->info('This account already has admin access.');
        return 0;
    }

    if (! $this->confirm('Grant this account access to property management and visitor data?')) {
        $this->info('No changes made.');
        return 1;
    }

    $user->forceFill(['is_admin' => true])->save();
    $this->info('Admin access granted.');
    return 0;
})->purpose('Grant estate administration access to an existing account');
