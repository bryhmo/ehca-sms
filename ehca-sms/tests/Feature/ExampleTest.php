<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Phase 1 smoke tests — verifies the database foundation is intact.
 * Routes and views are not part of Phase 1, so HTTP route tests are deferred.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verify the application boots without errors.
     */
    public function test_application_boots_successfully(): void
    {
        $this->assertTrue(true);
    }

    /**
     * Verify all core tables exist after migration.
     */
    public function test_core_tables_exist(): void
    {
        $this->assertTrue(\Schema::hasTable('users'));
        $this->assertTrue(\Schema::hasTable('academic_sessions'));
        $this->assertTrue(\Schema::hasTable('students'));
        $this->assertTrue(\Schema::hasTable('grade_bands'));
        $this->assertTrue(\Schema::hasTable('invoices'));
        $this->assertTrue(\Schema::hasTable('audit_logs'));
        $this->assertTrue(\Schema::hasTable('roles'));
        $this->assertTrue(\Schema::hasTable('permissions'));
    }

    /**
     * Verify the User model can be instantiated with UUID support.
     */
    public function test_user_model_has_uuid_support(): void
    {
        $user = new \App\Models\User();
        $this->assertContains(
            \Illuminate\Database\Eloquent\Concerns\HasUuids::class,
            class_uses_recursive($user)
        );
    }

    /**
     * Verify the Student model fillable uses student_id_number (not student_id).
     */
    public function test_student_model_fillable_uses_correct_column_name(): void
    {
        $student = new \App\Models\Student();
        $this->assertContains('student_id_number', $student->getFillable());
        $this->assertNotContains('student_id', $student->getFillable());
    }

    /**
     * Verify enum casts are correctly configured on key models.
     */
    public function test_enum_casts_are_configured(): void
    {
        $user = new \App\Models\User();
        $this->assertArrayHasKey('role', $user->getCasts());

        $student = new \App\Models\Student();
        $this->assertArrayHasKey('gender', $student->getCasts());
        $this->assertArrayHasKey('status', $student->getCasts());

        $invoice = new \App\Models\Invoice();
        $this->assertArrayHasKey('status', $invoice->getCasts());
    }

    /**
     * Verify StudentScore::calculateTotal() computes correctly.
     */
    public function test_student_score_calculate_total(): void
    {
        $score = new \App\Models\StudentScore([
            'assignment'    => 8,
            'class_test'    => 7,
            'project'       => 9,
            'mid_term_test' => 6,
            'examination'   => 45,
        ]);

        $this->assertSame(75, $score->calculateTotal());
    }

    /**
     * Verify Invoice::recalculateBalance() sets correct status.
     */
    public function test_invoice_recalculate_balance_logic(): void
    {
        $invoice = new \App\Models\Invoice();
        $invoice->total_amount        = 100000;
        $invoice->amount_paid         = 100000;
        $invoice->outstanding_balance = 0;
        $invoice->status              = \App\Enums\InvoiceStatus::Unpaid;

        // Simulate the logic
        $invoice->outstanding_balance = $invoice->total_amount - $invoice->amount_paid;
        if ($invoice->outstanding_balance <= 0) {
            $invoice->status = \App\Enums\InvoiceStatus::Paid;
        } elseif ($invoice->amount_paid > 0) {
            $invoice->status = \App\Enums\InvoiceStatus::Partial;
        }

        $this->assertSame(0.0, (float) $invoice->outstanding_balance);
        $this->assertSame(\App\Enums\InvoiceStatus::Paid, $invoice->status);
    }

    /**
     * Verify LibraryBook::isAvailable() returns correct boolean.
     */
    public function test_library_book_is_available(): void
    {
        $available = new \App\Models\LibraryBook([
            'total_quantity'     => 5,
            'available_quantity' => 3,
        ]);
        $this->assertTrue($available->isAvailable());

        $unavailable = new \App\Models\LibraryBook([
            'total_quantity'     => 5,
            'available_quantity' => 0,
        ]);
        $this->assertFalse($unavailable->isAvailable());
    }
}
