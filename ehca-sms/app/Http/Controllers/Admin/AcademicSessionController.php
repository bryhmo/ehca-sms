<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAcademicSessionRequest;
use App\Http\Requests\Admin\UpdateAcademicSessionRequest;
use App\Models\AcademicSession;
use App\Services\AcademicSessionService;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicSessionController extends Controller
{
    public function __construct(
        protected AuditService $audit,
        protected AcademicSessionService $sessionService,
    ) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('manage-sessions'), 403);

        $sessions = AcademicSession::query()
            ->when($request->search, fn ($q) => $q->where('label', 'like', "%{$request->search}%"))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sessions.index', compact('sessions'));
    }

    public function create(): View
    {
        abort_unless(auth()->user()->can('manage-sessions'), 403);

        return view('admin.sessions.create');
    }

    public function store(StoreAcademicSessionRequest $request): RedirectResponse
    {
        $session = AcademicSession::create([
            'label'      => $request->label,
            'is_active'  => false,
            'created_by' => auth()->id(),
        ]);

        $this->audit->log('session_created', $session, [], $session->toArray());

        return redirect()->route('admin.sessions.index')
            ->with('success', "Session {$session->label} created successfully.");
    }

    public function edit(AcademicSession $session): View
    {
        abort_unless(auth()->user()->can('manage-sessions'), 403);

        return view('admin.sessions.edit', compact('session'));
    }

    public function update(UpdateAcademicSessionRequest $request, AcademicSession $session): RedirectResponse
    {
        $before = $session->toArray();
        $session->update(['label' => $request->label]);

        $this->audit->log('session_updated', $session, $before, $session->fresh()->toArray());

        return redirect()->route('admin.sessions.index')
            ->with('success', "Session updated successfully.");
    }

    public function destroy(AcademicSession $session): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-sessions'), 403);

        if (! $this->sessionService->canDelete($session)) {
            return redirect()->route('admin.sessions.index')
                ->with('error', 'This session cannot be deleted because it has linked records.');
        }

        $before = $session->toArray();
        $session->delete();

        $this->audit->log('session_deleted', $session, $before, []);

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Session deleted successfully.');
    }

    public function activate(AcademicSession $session): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-sessions'), 403);

        $this->sessionService->activate($session);

        return redirect()->route('admin.sessions.index')
            ->with('success', "Session {$session->label} is now active.");
    }

    public function deactivate(AcademicSession $session): RedirectResponse
    {
        abort_unless(auth()->user()->can('manage-sessions'), 403);

        $this->sessionService->deactivate($session);

        return redirect()->route('admin.sessions.index')
            ->with('success', "Session {$session->label} has been deactivated.");
    }
}
