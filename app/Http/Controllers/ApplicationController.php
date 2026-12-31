<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// Admin side: read, update and delete applications
class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $applications = Application::with(['applicant', 'vacancy.position', 'employee'])
            ->whereHas('applicant', fn ($q) => $q->where('full_name', 'like', '%' . $search . '%'))
            ->latest('application_id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications', compact('applications', 'search'));
    }

    public function cv(Application $application)
    {
        $path = $application->applicant->resume_path;
        abort_unless(Storage::disk('local')->exists($path), 404);

        $name = 'CV-' . (Str::slug($application->applicant->full_name) ?: $application->application_id) . '.pdf';

        return Storage::disk('local')->download($path, $name);
    }

    public function update(Request $request, Application $application)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Application::STATUSES))],
        ]);
        $application->update($data);

        return back()->with('status', 'Status disimpan.');
    }

    public function destroy(Application $application)
    {
        $applicant = $application->applicant;
        $application->delete();

        // Remove the personal data and CV once nothing else uses them
        if (! $applicant->applications()->exists()) {
            Storage::disk('local')->delete($applicant->resume_path);
            $applicant->delete();
        }

        return back()->with('status', 'Lamaran dihapus.');
    }
}
