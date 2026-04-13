<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        About::create([
            'full_name' => 'John Doe',
            'job_title' => 'Full Stack Developer',
            'description' => 'Experienced IT professional with 5+ years in web development...',
            'email' => 'john.doe@example.com',
            'phone' => '+62 812 3456 7890',
            'address' => 'Jakarta, Indonesia',
            'profile_image' => null,
            'cv_file' => null,
        ]);
    }
}