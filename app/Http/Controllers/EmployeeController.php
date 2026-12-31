<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $employees = Employee::with('position')
            ->where('full_name', 'like', '%' . $search . '%')
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', compact('employees', 'search'));
    }

    // ?application=ID pre-fills the form when hiring an accepted applicant
    public function create(Request $request)
    {
        $employee = new Employee(['status' => 'active']);

        $application = Application::with(['applicant', 'vacancy.position'])
            ->where('status', 'accepted')
            ->doesntHave('employee')
            ->find($request->integer('application'));

        if ($application) {
            $employee->fill([
                'application_id' => $application->application_id,
                'position_id' => $application->vacancy->position_id,
                'full_name' => $application->applicant->full_name,
                'email' => $application->applicant->email,
                'phone' => $application->applicant->phone,
                'hire_date' => today(),
                'salary' => $application->vacancy->position->base_salary,
            ]);
        }

        return $this->form($employee);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, new Employee());

        if ($request->hasFile('photo')) {
            $data['photo_url'] = $request->file('photo')->store('employees', 'public');
        }
        Employee::create($data);

        return redirect()->route('admin.employees.index')->with('status', 'Karyawan ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return $this->form($employee);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, $employee);
        $old = $employee->photo_url;

        if ($request->hasFile('photo')) {
            $data['photo_url'] = $request->file('photo')->store('employees', 'public');
        }
        $employee->update($data);

        // Remove the old photo only after the new one is saved
        if ($old && $old !== $employee->photo_url) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('admin.employees.index')->with('status', 'Karyawan disimpan.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->photo_url) {
            Storage::disk('public')->delete($employee->photo_url);
        }
        $employee->delete();

        return redirect()->route('admin.employees.index')->with('status', 'Karyawan dihapus.');
    }

    private function form(Employee $employee)
    {
        $positions = Position::orderBy('title')->get();

        // Accepted applications that are not yet linked to another employee
        $applications = Application::with('applicant')
            ->where('status', 'accepted')
            ->where(fn ($q) => $q->doesntHave('employee')
                ->orWhere('application_id', $employee->application_id))
            ->get();

        return view('admin.employees.form', compact('employee', 'positions', 'applications'));
    }

    private function validated(Request $request, Employee $employee): array
    {
        return $request->validate([
            'position_id' => 'required|exists:positions,position_id',
            'application_id' => ['nullable', Rule::exists('applications', 'application_id')->where('status', 'accepted'),
                Rule::unique('employees')->ignore($employee)],
            'full_name' => 'required|string|max:150',
            'email' => ['nullable', 'email', 'max:150', Rule::unique('employees')->ignore($employee)],
            'phone' => 'nullable|string|max:30',
            'hire_date' => 'required|date',
            'salary' => 'required|numeric|min:0|max:9999999999',
            'status' => ['required', Rule::in(array_keys(Employee::STATUSES))],
            'photo' => 'nullable|image|max:2048',
        ], [
            'full_name.required' => 'Isi nama lengkap.',
            'position_id.required' => 'Pilih posisi.',
            'hire_date.required' => 'Isi tanggal masuk.',
            'salary.required' => 'Isi gaji.',
            'email.unique' => 'Email ini sudah dipakai.',
            'application_id.unique' => 'Lamaran ini sudah terhubung ke karyawan lain.',
            'photo.image' => 'Foto harus berupa JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }
}
