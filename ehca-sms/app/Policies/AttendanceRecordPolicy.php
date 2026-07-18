<?php

namespace App\Policies;

use App\Models\AttendanceRecord;
use App\Models\ClassArm;
use App\Models\User;

class AttendanceRecordPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('attendance.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, AttendanceRecord $attendanceRecord): bool
    {
        return $user->can('attendance.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('attendance.create');
    }

    /**
     * Determine whether the user can create attendance for a specific class arm.
     * Teachers can only create attendance for classes they are assigned to.
     */
    public function createForClassArm(User $user, ClassArm $classArm): bool
    {
        if (! $user->can('attendance.create')) {
            return false;
        }

        // Super Admin, Principal, VP Academics can create for any class
        if ($user->can('attendance.delete')) {
            return true;
        }

        // Teachers can only create for assigned classes
        // Check if teacher is assigned to this class arm (as class teacher or subject teacher)
        $isClassTeacher = $classArm->classArmTeachers()
            ->where('teacher_user_id', $user->id)
            ->exists();

        $hasSubjectInClass = $classArm->classArmSubjects()
            ->where('teacher_user_id', $user->id)
            ->exists();

        return $isClassTeacher || $hasSubjectInClass;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, AttendanceRecord $attendanceRecord): bool
    {
        if (! $user->can('attendance.update')) {
            return false;
        }

        // Super Admin, Principal, VP Academics can update any attendance
        if ($user->can('attendance.delete')) {
            return true;
        }

        // Teachers can only update attendance for assigned classes
        $classArm = $attendanceRecord->classArm;
        
        $isClassTeacher = $classArm->classArmTeachers()
            ->where('teacher_user_id', $user->id)
            ->exists();

        $hasSubjectInClass = $classArm->classArmSubjects()
            ->where('teacher_user_id', $user->id)
            ->exists();

        return $isClassTeacher || $hasSubjectInClass;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, AttendanceRecord $attendanceRecord): bool
    {
        return $user->can('attendance.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, AttendanceRecord $attendanceRecord): bool
    {
        return $user->can('attendance.delete');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, AttendanceRecord $attendanceRecord): bool
    {
        return $user->can('attendance.delete');
    }
}
