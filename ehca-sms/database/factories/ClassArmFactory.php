<?php

namespace Database\Factories;

use App\Models\Arm;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassArmFactory extends Factory
{
    protected $model = ClassArm::class;

    public function definition(): array
    {
        // Get all existing school classes and arms
        $schoolClasses = SchoolClass::all();
        $arms = Arm::all();

        // If no data exists, this will fail - tests should seed first
        if ($schoolClasses->isEmpty() || $arms->isEmpty()) {
            throw new \RuntimeException('SchoolClass and Arm tables must be seeded before using ClassArm factory');
        }

        // Pick random school class and arm
        $schoolClass = $schoolClasses->random();
        $arm = $arms->random();

        return [
            'school_class_id' => $schoolClass->id,
            'arm_id' => $arm->id,
        ];
    }

    /**
     * Create or return an existing ClassArm.
     * Since the seeder creates all combinations, we reuse existing ones.
     */
    public function create($attributes = [], $parent = null)
    {
        // Check if we're creating a single model
        if (!isset($this->count) || $this->count === 1) {
            // Try to get an existing ClassArm first
            $existingClassArm = ClassArm::inRandomOrder()->first();
            
            if ($existingClassArm) {
                return $existingClassArm;
            }

            // If no existing ClassArm, try to create a new one using firstOrCreate
            $definition = $this->definition();
            $merged = is_array($attributes) ? array_merge($definition, $attributes) : $definition;

            return ClassArm::firstOrCreate([
                'school_class_id' => $merged['school_class_id'],
                'arm_id' => $merged['arm_id'],
            ]);
        }

        // For multiple models, use parent implementation
        return parent::create($attributes, $parent);
    }
}
