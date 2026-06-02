<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    /**
     * Determine if the user can view any students
     */
    public function viewAny(User $user): bool
    {
        return $user->can('student.view');
    }

    /**
     * Determine if the user can view the student
     */
    public function view(User $user, Student $student): bool
    {
        return $user->can('student.view');
    }

    /**
     * Determine if the user can create students
     */
    public function create(User $user): bool
    {
        return $user->can('student.create');
    }

    /**
     * Determine if the user can update the student
     */
    public function update(User $user, Student $student): bool
    {
        return $user->can('student.update');
    }

    /**
     * Determine if the user can delete the student
     */
    public function delete(User $user, Student $student): bool
    {
        return $user->can('student.delete');
    }

    /**
     * Determine if the user can transfer the student
     */
    public function transfer(User $user, Student $student): bool
    {
        return $user->can('student.transfer');
    }
}
