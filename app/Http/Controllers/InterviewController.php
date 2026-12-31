<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Interview;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InterviewController extends Controller
{
    public function index()
    {
        $interviews = Interview::with(['application.applicant', 'application.vacancy.position'])
            ->orderByDesc('scheduled_at')
            ->paginate(10);

        return view('admin.interviews.index', compact('interviews'));
    }

    public function create(Request $request)
    {
        return $this->form(new Interview(['application_id' => $request->integer('application')]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $request) {
            // user_id = the admin who made the schedule
            $interview = Interview::create($data + ['user_id' => $request->user()->user_id]);
            $interview->application->update(['status' => 'interview']);
            $this->notify('Wawancara dijadwalkan', $interview);
        });

        return redirect()->route('admin.interviews.index')->with('status', 'Wawancara dijadwalkan.');
    }

    public function edit(Interview $interview)
    {
        return $this->form($interview);
    }

    public function update(Request $request, Interview $interview)
    {
        $interview->update($this->validated($request, $interview));

        if ($interview->wasChanged(['scheduled_at', 'application_id'])) {
            $interview->load('application.applicant');
            $this->notify('Jadwal wawancara diubah', $interview);
        }

        return redirect()->route('admin.interviews.index')->with('status', 'Jadwal disimpan.');
    }

    // Passed, failed, or not decided yet
    public function result(Request $request, Interview $interview)
    {
        $data = $request->validate(['is_passed' => 'nullable|boolean']);
        $interview->update(['is_passed' => $data['is_passed'] ?? null]);

        return back()->with('status', 'Hasil disimpan.');
    }

    public function destroy(Interview $interview)
    {
        $interview->delete();

        return back()->with('status', 'Jadwal dihapus.');
    }

    private function notify(string $title, Interview $interview): void
    {
        Notification::sendToAdmins('interview', $title . ': ' . $interview->application->applicant->full_name
            . ', ' . $interview->scheduled_at->format('d/m/Y H:i') . '.');
    }

    // Applications that can still be interviewed, plus the one already chosen
    private function form(Interview $interview)
    {
        $applications = Application::with(['applicant', 'vacancy.position'])
            ->where(fn ($q) => $q->whereIn('status', ['new', 'reviewed', 'interview'])
                ->orWhere('application_id', $interview->application_id))
            ->latest('application_id')
            ->get();

        return view('admin.interviews.form', compact('interview', 'applications'));
    }

    private function validated(Request $request, ?Interview $interview = null): array
    {
        // A past time is only allowed if it is the one already saved
        $unchanged = $interview && $request->input('scheduled_at') === $interview->scheduled_at->format('Y-m-d\TH:i');

        return $request->validate([
            'application_id' => 'required|exists:applications,application_id',
            'scheduled_at' => 'required|date' . ($unchanged ? '' : '|after:now'),
        ], [
            'application_id.required' => 'Pilih nama pelamar.',
            'scheduled_at.required' => 'Isi tanggal dan jam.',
            'scheduled_at.after' => 'Pilih waktu yang belum lewat.',
        ]);
    }
}
