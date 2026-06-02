<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSubjectRequest;
use App\Http\Requests\Admin\UpdateSubjectRequest;
use App\Models\Subject;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function __construct(protected AuditService $audit) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        $subjects = Subject::query()
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('code', 'like', "%{$request->search}%"))
            ->when($request->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.subjects.index', compact('subjects'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        return view('admin.subjects.create');
    }

    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        $subject = Subject::create([
            'name'      => $request->name,
            'code'      => $request->code,
            'is_active' => true,
        ]);

        $this->audit->log('subject_created', $subject, [], $subject->toArray());

        return redirect()->route('admin.subjects.index')
            ->with('success', "Subject '{$subject->name}' created successfully.");
    }

    public function edit(Subject $subject): View
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        return view('admin.subjects.edit', compact('subject'));
    }

    public function update(UpdateSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $before = $subject->toArray();

        $subject->update([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        $this->audit->log('subject_updated', $subject, $before, $subject->fresh()->toArray());

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        if ($subject->classArmSubjects()->exists()) {
            return redirect()->route('admin.subjects.index')
                ->with('error', 'This subject cannot be deleted because it has class assignments.');
        }

        $before = $subject->toArray();
        $subject->delete();

        $this->audit->log('subject_deleted', $subject, $before, []);

        return redirect()->route('admin.subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    public function toggleActive(Subject $subject): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-subjects'), 403);

        $before = ['is_active' => $subject->is_active];
        $subject->update(['is_active' => ! $subject->is_active]);

        $status = $subject->is_active ? 'activated' : 'deactivated';
        $this->audit->log("subject_{$status}", $subject, $before, ['is_active' => $subject->is_active]);

        return redirect()->route('admin.subjects.index')
            ->with('success', "Subject '{$subject->name}' has been {$status}.");
    }
}
