<?php
use Illuminate\Support\Facades\Hash;

User::create([
    'username' => 'admin',
    'password' => Hash::make('admin123'),
    'nama' => 'Admin',
    'role' => 'admin',
]);
