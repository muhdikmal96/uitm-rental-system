<?php

namespace App\Http\Controllers;

use App\Models\LandlordReport;
use App\Models\LandlordReportEvidence;
use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LandlordReportController extends Controller
{
    /**
     * Display the student landlord report creation form (UC027).
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'student') {
            abort(403, 'Only authenticated students may submit landlord reports.');
        }

        $landlord = null;
        if ($request->filled('landlord_id')) {
            $landlord = User::where('role', 'landlord')->find($request->landlord_id);
        }

        $property = null;
        if ($request->filled('property_id')) {
            $property = Property::find($request->property_id);
            if ($property && !$landlord) {
                $landlord = $property->landlord;
            }
        }

        $categories = [
            'fraud_misrepresentation' => 'Fraud or Misrepresentation',
            'safety_concern' => 'Safety or Security Concern',
            'harassment' => 'Harassment or Intimidation',
            'payment_deposit_dispute' => 'Payment or Deposit Dispute',
            'unauthorized_listing' => 'Unauthorized or Deceptive Listing',
            'other' => 'Other Compliance Issue',
        ];

        $existingOpenReportsCount = $landlord
            ? LandlordReport::where('landlord_id', $landlord->id)
                ->whereIn('status', ['submitted', 'under_review'])
                ->count()
            : 0;

        $landlords = $landlord
            ? collect()
            : User::where('role', 'landlord')
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'email']);

        return view('reports.landlords.create', compact('landlord', 'landlords', 'property', 'categories', 'existingOpenReportsCount'));
    }

    /**
     * Store a new confidential landlord report (UC027).
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'student') {
            abort(403, 'Only authenticated students may submit landlord reports.');
        }

        // Rate limiting check: max 5 reports per student per hour
        $recentReportsCount = LandlordReport::where('reporter_id', $user->id)
            ->where('created_at', '>=', now()->subHour())
            ->count();
        if ($recentReportsCount >= 5) {
            return back()->withInput()->with('error', 'Rate limit exceeded. Please wait before submitting additional reports.');
        }

        $validated = $request->validate([
            'landlord_id' => 'required|exists:users,id',
            'property_id' => 'nullable|exists:properties,id',
            'category' => ['required', 'string', Rule::in([
                'fraud_misrepresentation',
                'safety_concern',
                'harassment',
                'payment_deposit_dispute',
                'unauthorized_listing',
                'other',
            ])],
            'incident_description' => 'required|string|min:15|max:3000',
            'evidence' => 'nullable|array|max:5',
            'evidence.*' => 'file|mimes:pdf,jpg,jpeg,png|max:5120', // max 5MB per file
        ]);

        $landlord = User::where('role', 'landlord')->findOrFail($validated['landlord_id']);

        if ((int)$landlord->id === (int)$user->id) {
            return back()->withInput()->with('error', 'You cannot report your own account.');
        }

        $property = null;
        if (!empty($validated['property_id'])) {
            $property = Property::where('user_id', $landlord->id)->find($validated['property_id']);
            if (!$property) {
                return back()->withInput()->withErrors([
                    'property_id' => 'The selected property does not belong to the specified landlord.',
                ]);
            }
        }

        $storedPaths = [];
        try {
            $report = DB::transaction(function () use ($request, $user, $landlord, $property, $validated, &$storedPaths) {
                $report = LandlordReport::create([
                    'reference' => (string) Str::uuid(),
                    'reporter_id' => $user->id,
                    'landlord_id' => $landlord->id,
                    'property_id' => $property ? $property->id : null,
                    'category' => $validated['category'],
                    'incident_description' => $validated['incident_description'],
                    'status' => 'submitted',
                    'submitted_at' => now(),
                ]);

                if ($request->hasFile('evidence')) {
                    foreach ($request->file('evidence') as $file) {
                        if (!$file->isValid()) {
                            throw new \RuntimeException('Invalid uploaded evidence file.');
                        }

                        $originalName = $file->getClientOriginalName();
                        $mimeType = $file->getClientMimeType() ?: 'application/octet-stream';
                        $sizeBytes = $file->getSize();
                        $sha256 = hash_file('sha256', $file->getRealPath());

                        $path = $file->store("private/landlord_reports/{$report->reference}", 'local');
                        if (!$path) {
                            throw new \RuntimeException('Failed to persist evidence file to private storage.');
                        }
                        $storedPaths[] = $path;

                        LandlordReportEvidence::create([
                            'report_id' => $report->id,
                            'original_name' => $originalName,
                            'storage_path' => $path,
                            'mime_type' => $mimeType,
                            'size_bytes' => $sizeBytes,
                            'sha256' => $sha256,
                            'created_at' => now(),
                        ]);
                    }
                }

                return $report;
            });
        } catch (\Throwable $e) {
            foreach ($storedPaths as $path) {
                Storage::disk('local')->delete($path);
            }
            return back()->withInput()->with('error', 'Failed to store report evidence. Please retry.');
        }

        // Notify URHP Admins (UC024 / UC027 integration)
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\LandlordReportSubmittedNotification($report));
        }

        return redirect()->route('landlord-reports.show', $report)
            ->with('success', "Report submitted successfully with reference: {$report->reference}. URHP administration will review your complaint confidentially.");
    }

    /**
     * Display student's own reports.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'student') {
            abort(403, 'Unauthorized.');
        }

        $reports = LandlordReport::where('reporter_id', $user->id)
            ->with(['landlord', 'property', 'evidence'])
            ->orderBy('submitted_at', 'desc')
            ->paginate(15);

        return view('reports.landlords.index', compact('reports'));
    }

    /**
     * Display details of a single report for the reporting student.
     */
    public function show(LandlordReport $report)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401);
        }

        // Only reporter or admin may view
        if ($user->role !== 'admin' && (int)$report->reporter_id !== (int)$user->id) {
            abort(403, 'Access denied: You can only view your own submitted reports.');
        }

        $report->load(['landlord', 'property', 'evidence']);

        return view('reports.landlords.show', compact('report'));
    }

    /**
     * URHP Admin view all landlord reports (UC012.1).
     */
    public function adminIndex(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $query = LandlordReport::with(['reporter', 'landlord', 'property', 'evidence']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('landlord_id')) {
            $query->where('landlord_id', $request->landlord_id);
        }

        $reports = $query->orderBy('submitted_at', 'desc')->paginate(20)->withQueryString();

        return view('admin.landlord_reports.index', compact('reports'));
    }

    /**
     * URHP Admin detailed inspection of report (UC012.1).
     */
    public function adminShow(LandlordReport $report)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $report->load(['reporter', 'landlord', 'property', 'evidence', 'assignedAdmin', 'auditLogs']);

        return view('admin.landlord_reports.show', compact('report'));
    }

    /**
     * URHP Admin update report resolution status (UC012.1).
     */
    public function updateStatus(Request $request, LandlordReport $report)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'status' => 'required|in:submitted,under_review,resolved,dismissed',
            'resolution_action' => 'nullable|string|max:50',
            'resolution_reason' => 'nullable|string|max:2000',
        ]);

        $updateData = [
            'status' => $validated['status'],
            'assigned_admin_id' => Auth::id(),
            'resolution_action' => $validated['resolution_action'] ?? $report->resolution_action,
            'resolution_reason' => $validated['resolution_reason'] ?? $report->resolution_reason,
        ];

        if ($validated['status'] === 'under_review' && !$report->reviewed_at) {
            $updateData['reviewed_at'] = now();
        } elseif (in_array($validated['status'], ['resolved', 'dismissed'])) {
            $updateData['resolved_at'] = now();
            if (!$report->reviewed_at) {
                $updateData['reviewed_at'] = now();
            }
        }

        $report->update($updateData);

        return back()->with('success', "Report status updated to '{$report->status}'.");
    }

    /**
     * Download or view private evidence attachment with strict authorization.
     */
    public function downloadEvidence($evidenceId)
    {
        $evidence = LandlordReportEvidence::findOrFail($evidenceId);
        $report = $evidence->report;
        $user = Auth::user();

        if (!$user) {
            abort(401);
        }

        // Only URHP Admin or the student reporter can download
        if ($user->role !== 'admin' && (int)$report->reporter_id !== (int)$user->id) {
            abort(403, 'Unauthorized access to confidential report evidence.');
        }

        if (!Storage::disk('local')->exists($evidence->storage_path)) {
            abort(404, 'Evidence file not found on disk.');
        }

        return Storage::disk('local')->download($evidence->storage_path, $evidence->original_name);
    }
}
