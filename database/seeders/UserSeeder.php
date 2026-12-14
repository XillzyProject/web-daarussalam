<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // TODO: 2 Deferred Users (admin & kepsek) - awaiting school-provided email/password
        // When school provides credentials, uncomment and fill in:
        // \App\Models\User::updateOrCreate(
        //     ['email' => 'admin@radaarussalam.sch.id'],
        //     [
        //         'nama' => 'Admin RA Daarussalam',
        //         'password' => bcrypt('school_provided_password'),
        //         'peran' => 'admin',
        //     ]
        // );
        //
        // \App\Models\User::updateOrCreate(
        //     ['email' => 'kepsek@radaarussalam.sch.id'],
        //     [
        //         'nama' => 'Kepala Sekolah RA Daarussalam',
        //         'password' => bcrypt('school_provided_password'),
        //         'peran' => 'kepsek',
        //     ]
        // );
    }
}