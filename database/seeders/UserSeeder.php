<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Source distributions do not create reusable login accounts.
        // Register an account only in a disposable, configured local environment.
    }
}
