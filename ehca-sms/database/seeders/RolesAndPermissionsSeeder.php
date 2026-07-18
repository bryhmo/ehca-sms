<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // -----------------------------------------------------------------------
        // Create all permissions
        // -----------------------------------------------------------------------
        $permissions = [
            'manage-users',
            'manage-roles',
            'manage-sessions',
            'manage-terms',
            'manage-classes',
            'manage-subjects',
            'manage-admissions',
            'manage-students',
            'manage-staff',
            'manage-grading',
            'manage-fee-structures',
            'manage-payments',
            'manage-announcements',
            'manage-notifications',
            'manage-promotions',
            'manage-library',
            'manage-inventory',
            'manage-transport',
            'manage-settings',
            'view-audit-logs',
            'record-attendance',
            'enter-scores',
            'approve-scores',
            'approve-report-cards',
            'view-own-children',
            'download-report-cards',
            'view-invoices',
            'manage-discipline',
            'view-academic-reports',
            'view-financial-reports',
            'view-admin-reports',
            // Student-specific permissions
            'student.view',
            'student.create',
            'student.update',
            'student.delete',
            'student.transfer',
            'student.promote',
            'student.change_status',
            // Staff-specific permissions
            'staff.view',
            'staff.create',
            'staff.update',
            'staff.delete',
            'staff.change_status',
            // Department-specific permissions
            'department.manage',
            'department.view',
            // Qualification-specific permissions
            'qualification.view',
            'qualification.create',
            'qualification.update',
            'qualification.delete',
            // Employment history-specific permissions
            'employment.view',
            'employment.create',
            'employment.update',
            'employment.delete',
            // Attendance-specific permissions
            'attendance.view',
            'attendance.create',
            'attendance.update',
            'attendance.delete',
            // Examination-specific permissions
            'examination.view',
            'examination.create',
            'examination.update',
            'examination.delete',
            'examination.configure',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // -----------------------------------------------------------------------
        // Create roles and assign permissions
        // -----------------------------------------------------------------------

        // Super Administrator — all permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_administrator', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Principal
        $principal = Role::firstOrCreate(['name' => 'principal', 'guard_name' => 'web']);
        $principal->syncPermissions([
            'manage-announcements',
            'manage-promotions',
            'approve-report-cards',
            'view-academic-reports',
            'view-financial-reports',
            'view-admin-reports',
            'manage-discipline',
            'student.change_status',
            'student.transfer',
            'student.promote',
            'staff.change_status',
            'qualification.view',
            'qualification.create',
            'qualification.update',
            'qualification.delete',
            'employment.view',
            'employment.create',
            'employment.update',
            'employment.delete',
            'attendance.view',
            'attendance.create',
            'attendance.update',
            'attendance.delete',
            'examination.view',
            'examination.create',
            'examination.update',
            'examination.delete',
            'examination.configure',
        ]);

        // VP Academics
        $vpAcademics = Role::firstOrCreate(['name' => 'vp_academics', 'guard_name' => 'web']);
        $vpAcademics->syncPermissions([
            'manage-subjects',
            'approve-scores',
            'view-academic-reports',
            'enter-scores',
            'qualification.view',
            'employment.view',
            'attendance.view',
            'attendance.create',
            'attendance.update',
            'attendance.delete',
            'examination.view',
            'examination.create',
            'examination.update',
            'examination.delete',
            'examination.configure',
        ]);

        // VP Administration
        $vpAdministration = Role::firstOrCreate(['name' => 'vp_administration', 'guard_name' => 'web']);
        $vpAdministration->syncPermissions([
            'manage-discipline',
            'view-admin-reports',
            'qualification.view',
            'employment.view',
        ]);

        // Bursar
        $bursar = Role::firstOrCreate(['name' => 'bursar', 'guard_name' => 'web']);
        $bursar->syncPermissions([
            'manage-fee-structures',
            'manage-payments',
            'view-financial-reports',
        ]);

        // Teacher
        $teacher = Role::firstOrCreate(['name' => 'teacher', 'guard_name' => 'web']);
        $teacher->syncPermissions([
            'record-attendance',
            'enter-scores',
            'qualification.view', // Can view own qualifications (policy enforces own records only)
            'attendance.view',
            'attendance.create',
            'attendance.update',
            'examination.view', // Teachers can view examinations only
            // Note: Teachers do NOT have employment.view permission
            // They can view their own employment history via policy check in EmploymentHistoryPolicy::view()
            // Note: Teachers do NOT have attendance.delete permission
            // Teachers can mark attendance only for their assigned classes (policy enforced)
            // Note: Teachers do NOT have examination CRUD or configure permissions
        ]);

        // Parent
        $parent = Role::firstOrCreate(['name' => 'parent', 'guard_name' => 'web']);
        $parent->syncPermissions([
            'view-own-children',
            'download-report-cards',
            'view-invoices',
        ]);

        $this->command->info('Roles and permissions seeded successfully.');
    }
}
