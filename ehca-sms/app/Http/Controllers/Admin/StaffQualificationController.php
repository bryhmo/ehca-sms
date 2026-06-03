<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QualificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffQualificationRequest;
use App\Http\Requests\Admin\UpdateStaffQualificationRequest;
use App\Models\StaffProfile;
use App\Models\StaffQualification;
use App\Services\StaffQualificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffQualificationController extends Controller
{
    public function __construct(
        protected StaffQualificationService $qualificationService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', StaffQualification::class);

        $query = StaffQualification::with(['staffProfile.user', 'staffProfile.department']);

        // Search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('qualification_name', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhereHas('staffProfile', function ($q) use ($search) {
                        $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by qualification type
        if ($qualificationType = $request->input('qualification_type')) {
            $query->where('qualification_type', $qualificationType);
        }

        // Filter by year obtained
        if ($yearObtained = $request->input('year_obtained')) {
            $query->where('year_obtained', $yearObtained);
        }

        // Filter by staff member
        if ($staffProfileId = $request->input('staff_profile_id')) {
            $query->where('staff_profile_id', $staffProfileId);
        }

        $qualifications = $query->latest()->paginate(15)->withQueryString();

        // Get all staff for filter dropdown
        $staffProfiles = StaffProfile::with('user')
            ->orderBy('first_name')
            ->get();

        return view('admin.qualifications.index', compact('qualifications', 'staffProfiles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', StaffQualification::class);

        $staffProfiles = StaffProfile::with('user')->orderBy('first_name')->get();
        $qualificationTypes = QualificationType::options();

        // Pre-select staff if provided
        $selectedStaffId = $request->input('staff_profile_id');

        return view('admin.qualifications.create', compact('staffProfiles', 'qualificationTypes', 'selectedStaffId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStaffQualificationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        $certificate = $request->hasFile('certificate_file') ? $request->file('certificate_file') : null;

        $qualification = $this->qualificationService->createQualification($validated, $certificate);

        return redirect()
            ->route('admin.qualifications.show', $qualification)
            ->with('success', 'Staff qualification added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(StaffQualification $qualification): View
    {
        $this->authorize('view', $qualification);

        $qualification->load(['staffProfile.user', 'staffProfile.department']);

        return view('admin.qualifications.show', compact('qualification'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StaffQualification $qualification): View
    {
        $this->authorize('update', $qualification);

        $qualification->load('staffProfile.user');
        $qualificationTypes = QualificationType::options();

        return view('admin.qualifications.edit', compact('qualification', 'qualificationTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStaffQualificationRequest $request, StaffQualification $qualification): RedirectResponse
    {
        $validated = $request->validated();
        
        $certificate = $request->hasFile('certificate_file') ? $request->file('certificate_file') : null;

        $qualification = $this->qualificationService->updateQualification($qualification, $validated, $certificate);

        return redirect()
            ->route('admin.qualifications.show', $qualification)
            ->with('success', 'Staff qualification updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StaffQualification $qualification): RedirectResponse
    {
        $this->authorize('delete', $qualification);

        $staffProfileId = $qualification->staff_profile_id;

        $this->qualificationService->deleteQualification($qualification);

        return redirect()
            ->route('admin.staff.show', $staffProfileId)
            ->with('success', 'Staff qualification deleted successfully.');
    }

    /**
     * Download certificate file
     */
    public function downloadCertificate(StaffQualification $qualification): StreamedResponse
    {
        $this->authorize('view', $qualification);

        if (!$qualification->certificate_file) {
            abort(404, 'Certificate file not found.');
        }

        $filePath = storage_path('app/public/' . $qualification->certificate_file);

        if (!file_exists($filePath)) {
            abort(404, 'Certificate file not found.');
        }

        return Storage::disk('public')->download(
            $qualification->certificate_file,
            $qualification->qualification_name . '_Certificate.' . pathinfo($qualification->certificate_file, PATHINFO_EXTENSION)
        );
    }

    /**
     * Delete certificate file only
     */
    public function deleteCertificate(StaffQualification $qualification): RedirectResponse
    {
        $this->authorize('update', $qualification);

        $this->qualificationService->deleteCertificate($qualification);

        return back()->with('success', 'Certificate file deleted successfully.');
    }
}
