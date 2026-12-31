<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobVacancy;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CareerController extends Controller
{
    public function index()
    {
        $vacancies = JobVacancy::open()->with('position')->latest('posted_date')->get();

        return view('careers', compact('vacancies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vacancy_id' => ['required', Rule::in(JobVacancy::open()->pluck('vacancy_id'))],
            'full_name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9 \-]{8,}$/'],
            'resume' => 'required|file|mimes:pdf|extensions:pdf|max:2048',
        ], [
            'vacancy_id.required' => 'Pilih posisi yang dilamar.',
            'vacancy_id.in' => 'Lowongan ini sudah ditutup.',
            'full_name.required' => 'Isi nama lengkap.',
            'email.required' => 'Isi email.',
            'email.email' => 'Format email tidak benar.',
            'phone.required' => 'Isi nomor WhatsApp.',
            'phone.regex' => 'Nomor WhatsApp tidak benar.',
            'resume.required' => 'Unggah CV Anda.',
            'resume.mimes' => 'CV harus berupa file PDF.',
            'resume.extensions' => 'CV harus berupa file PDF.',
            'resume.max' => 'Ukuran CV maksimal 2 MB.',
            'resume.uploaded' => 'CV gagal diunggah. Ukuran maksimal 2 MB.',
        ]);

        // The "local" disk is private: CVs cannot be opened by guessing a URL
        $path = $request->file('resume')->store('resumes', 'local');

        try {
            DB::transaction(function () use ($data, $path) {
                $applicant = Applicant::create([
                    'full_name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'resume_path' => $path,
                ]);
                $applicant->applications()->create([
                    'vacancy_id' => $data['vacancy_id'],
                    'applied_date' => today(),
                ]);
                Notification::sendToAdmins('application', 'Lamaran baru dari ' . $applicant->full_name . '.');
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return redirect()->route('careers')->with('status', 'Lamaran terkirim. Terima kasih!');
    }
}
