<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {   
        $this->call(SubjectSeeder::class);
        $domain = config('app.school_email_domain');
        $domain = explode(',', $domain)[0]; // use the first domain if there are several

        User::create([
            'name' => 'Admin',
            'email' => 'admin' . $domain,
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Student One',
            'email' => 'student1' . $domain,
            'course' => 'BSIT',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Student Two',
            'email' => 'student2' . $domain,
            'course' => 'BSCS',
            'password' => Hash::make('password'),
        ]);
    }
}