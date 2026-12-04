<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Menampilkan kutipan penyemangat');

Artisan::command('admin:create', function () {
    $data = [
        'name' => $this->ask('Nama admin'),
        'email' => $this->ask('Email admin'),
        'password' => $this->secret('Kata sandi admin'),
    ];

    $validator = Validator::make($data, [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:12', 'max:72'],
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    $admin = new User;
    $admin->name = $data['name'];
    $admin->email = $data['email'];
    $admin->password = Hash::make($data['password']);
    $admin->is_admin = true;
    $admin->save();

    $this->info('Akun admin berhasil dibuat.');

    return 0;
})->purpose('Membuat akun admin Nada Academy');
