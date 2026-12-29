<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Support\PropertyTransfer;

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

Artisan::command('estates:bootstrap-admin', function () {
    $email = env('BOOTSTRAP_ADMIN_EMAIL');
    $password = env('BOOTSTRAP_ADMIN_PASSWORD');
    $name = env('BOOTSTRAP_ADMIN_NAME', 'Administrator');
    $validator = Validator::make(
        compact('email', 'password', 'name'),
        ['email' => 'required|email|max:150', 'password' => 'required|string|min:12', 'name' => 'required|string|max:100']
    );

    if ($validator->fails()) {
        $this->error('Set a valid bootstrap email, name and password of at least 12 characters.');
        return 1;
    }

    return DB::transaction(function () use ($email, $password, $name) {
        $user = User::where('email', $email)->first();
        if ($user?->is_admin) {
            $this->info('Bootstrap administrator already exists.');
            return 0;
        }
        if ($user && ! Hash::check($password, $user->password)) {
            $this->error('An account with this email exists and the password does not match. No changes made.');
            return 1;
        }
        $user ??= User::create(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->forceFill(['is_admin' => true])->save();
        $this->info('Bootstrap administrator is ready.');
        return 0;
    });
})->purpose('Provision an administrator using private deployment environment variables');

Artisan::command('estates:export-properties {--include-samples}', function () {
    try {
        $path = app(PropertyTransfer::class)->export((bool) $this->option('include-samples'));
        $this->info('Property export saved to '.$path);
        return 0;
    } catch (\Throwable $error) {
        $this->error('Export failed: '.$error->getMessage());
        return 1;
    }
})->purpose('Export property details and uploaded photos for an admin import');
