<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ParentController extends Controller
{
    /**
     * Show parent profile
     */
    public function profile(): View
    {
        $user = Auth::user();
        
        // Load parent accounts with student relationships
        $user->load([
            'parentAccounts.student.currentClassAssignment.classArm.schoolClass',
            'parentAccounts.student.currentClassAssignment.classArm.arm',
            'parentAccounts.student.currentClassAssignment.academicSession',
        ]);
        
        return view('parent.profile.show', [
            'user' => $user,
            'children' => $user->parentAccounts->map(fn($pa) => $pa->student),
        ]);
    }

    /**
     * Show edit parent profile form
     */
    public function edit(): View
    {
        return view('parent.profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Update parent profile
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);

        Auth::user()->update($validated);

        return redirect()
            ->route('parent.profile')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Show all children (linked students)
     */
    public function children(): View
    {
        $user = Auth::user();
        
        $user->load([
            'parentAccounts.student.currentClassAssignment.classArm.schoolClass',
            'parentAccounts.student.currentClassAssignment.classArm.arm',
            'parentAccounts.student.currentClassAssignment.academicSession',
            'parentAccounts.student.currentClassAssignment.term',
            'parentAccounts.student.transferHistory',
            'parentAccounts.student.promotionHistory',
        ]);
        
        $children = $user->parentAccounts->map(fn($pa) => $pa->student);
        
        return view('parent.children.index', [
            'children' => $children,
        ]);
    }

    /**
     * Show detailed student profile for parent
     */
    public function showChild(Student $student): View
    {
        // Authorization check
        abort_unless(
            Auth::user()->parentAccounts()->where('student_id', $student->id)->exists(),
            403,
            'You are not authorized to view this student.'
        );
        
        $student->load([
            'currentClassAssignment.classArm.schoolClass',
            'currentClassAssignment.classArm.arm',
            'currentClassAssignment.academicSession',
            'currentClassAssignment.term',
            'guardian',
            'transferHistory.oldClassArm.schoolClass',
            'transferHistory.oldClassArm.arm',
            'transferHistory.newClassArm.schoolClass',
            'transferHistory.newClassArm.arm',
            'transferHistory.oldSession',
            'transferHistory.newSession',
            'transferHistory.transferredBy',
            'promotionHistory.fromClassArm.schoolClass',
            'promotionHistory.fromClassArm.arm',
            'promotionHistory.toClassArm.schoolClass',
            'promotionHistory.toClassArm.arm',
            'promotionHistory.academicSession',
            'promotionHistory.promotedBy',
            'statusHistory',
        ]);
        
        return view('parent.children.show', [
            'student' => $student,
        ]);
    }
}

