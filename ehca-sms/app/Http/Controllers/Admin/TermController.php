<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTermRequest;
use App\Http\Requests\Admin\UpdateTermRequest;
use App\Models\AcademicSession;
use App\Models\Term;
use App\Services\AuditService;
use App\Services\TermService;
use App\Enums\TermName;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TermController extends Controller
{
    public function __construct(
        protected AuditService $audit,
        protected TermService $termService,
    ) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('manage-terms'), 403);

        $terms = Term::with('academicSession')
            ->when($request->session_id, fn ($q) => $q->where('academic_session_id', $request->session_id))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $sessions = AcademicSession::orderByDesc('label')->get();

        return view('admin.terms.index', compact('terms', 'sessions'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->can('manage-terms'), 403);

        $sessions  = AcademicSession::orderByDesc('label')->get();
        $termNames = TermName::cases();

        return view('admin.terms.create', compact('sessions', 'termNames'));
    }

    public function store(StoreTermRequest $request): RedirectResponse
    {
        $term = Term::create([
            'academic_session_id' => $request->academic_session_id,
            'name'                => $request->name,
            'opening_date'        => $request->opening_date,
            'closing_date'        => $request->closing_date,
            'is_active'           => false,
        ]);

        $this->audit->log('term_created', $term, [], $term->toArray());

        return redirect()->route('admin.terms.index')
            ->with('success', 'Term created successfully.');
    }

    public function edit(Term $term): View
    {
        abort_unless(auth()->user()->can('manage-terms'), 403);

        $sessions  = AcademicSession::orderByDesc('label')->get();
        $termNames = TermName::cases();

        return view('admin.terms.edit', compact('term', 'sessions', 'termNames'));
    }

    public function update(UpdateTermRequest $request, Term $term): RedirectResponse
    {
        $before = $term->toArray();

        $term->update([
            'academic_session_id' => $request->academic_session_id,
            'name'                => $request->name,
            'opening_date'        => $request->opening_date,
            'closing_date'        => $request->closing_date,
        ]);

        $this->audit->log('term_updated', $term, $before, $term->fresh()->toArray());

        return redirect()->route('admin.terms.index')
            ->with('success', 'Term updated successfully.');
    }

    public function destroy(Term $term): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-terms'), 403);

        if (! $this->termService->canDelete($term)) {
            return redirect()->route('admin.terms.index')
                ->with('error', 'This term cannot be deleted because it has linked records.');
        }

        $before = $term->toArray();
        $term->delete();

        $this->audit->log('term_deleted', $term, $before, []);

        return redirect()->route('admin.terms.index')
            ->with('success', 'Term deleted successfully.');
    }

    public function activate(Term $term): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-terms'), 403);

        $this->termService->activate($term);

        return redirect()->route('admin.terms.index')
            ->with('success', "Term activated successfully.");
    }

    public function deactivate(Term $term): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-terms'), 403);

        $this->termService->deactivate($term);

        return redirect()->route('admin.terms.index')
            ->with('success', "Term deactivated successfully.");
    }
}
