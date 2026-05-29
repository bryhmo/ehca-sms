<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'school_name'            => 'ECWA Hills Christian Academy',
            'school_motto'           => 'Walk in Wisdom',
            'school_address'         => '8, Tennessee Crescent, Off Panama Street, Maitama, Abuja',
            'school_phone_1'         => '+234 818 502 3677',
            'school_phone_2'         => '+234 806 330 3981',
            'school_email'           => 'info@ehca.edu.ng',
            'school_logo'            => 'images/school-logo.png',
            'sms_provider'           => '',
            'sms_api_key'            => '',
            'notification_email'     => 'notifications@ehca.edu.ng',
            'current_academic_year'  => '2025/2026',
        ];

        foreach ($settings as $key => $value) {
            SystemSetting::set($key, $value);
        }

        $this->command->info('System settings seeded successfully.');
    }
}
