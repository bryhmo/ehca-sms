<?php

namespace Database\Seeders;

use App\Enums\ArmName;
use App\Enums\ClassName;
use App\Models\Arm;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class ClassArmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // -----------------------------------------------------------------------
        // Create SchoolClass records: JSS1, JSS2, JSS3
        // -----------------------------------------------------------------------
        $classes = [];
        foreach (ClassName::cases() as $className) {
            $classes[$className->value] = SchoolClass::firstOrCreate(
                ['name' => $className->value]
            );
        }

        // -----------------------------------------------------------------------
        // Create Arm records: A, B, C
        // -----------------------------------------------------------------------
        $arms = [];
        foreach (ArmName::cases() as $armName) {
            $arms[$armName->value] = Arm::firstOrCreate(
                ['name' => $armName->value]
            );
        }

        // -----------------------------------------------------------------------
        // Create all 9 ClassArm combinations
        // -----------------------------------------------------------------------
        foreach ($classes as $schoolClass) {
            foreach ($arms as $arm) {
                ClassArm::firstOrCreate([
                    'school_class_id' => $schoolClass->id,
                    'arm_id'          => $arm->id,
                ]);
            }
        }

        $this->command->info('Class arms seeded successfully (9 combinations: JSS1A–JSS3C).');
    }
}
