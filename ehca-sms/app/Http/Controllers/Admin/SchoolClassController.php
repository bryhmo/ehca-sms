<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()->can('manage-classes'), 403);

        $classes = SchoolClass::with(['classArms.arm', 'classArms.classArmTeachers.teacher'])->get();

        return view('admin.classes.index', compact('classes'));
    }
}
