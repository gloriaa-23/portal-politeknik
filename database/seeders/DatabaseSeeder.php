<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            InstitutionProfileSeeder::class,
            StudyProgramSeeder::class,
            PartnerSeeder::class,
            InternshipSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            FacilitySeeder::class,
        ]);
    }
}
