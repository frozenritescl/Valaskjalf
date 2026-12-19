<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Every seeder is idempotent: safe to re-run in production without overwriting admin edits. */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CatalogSeeder::class,
            SettingSeeder::class,
            RitualSeeder::class,
            ConcertSeeder::class,
            FairSeeder::class,
        ]);

        if (app()->environment('local')) {
            $this->call(DemoShopSeeder::class);
        }
    }
}
