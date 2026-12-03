<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search'));

        $patients = Patient::with('department')
            ->when($search, fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients', 'search'));
    }

    public function create()
    {
        return view('patients.create', [
            'patient' => new Patient(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Patient::create($data);

        return redirect()->route('patients.index')->with('success', 'تم تسجيل المريض بنجاح.');
    }

    public function show(Patient $patient)
    {
        return redirect()->route('patients.edit', $patient);
    }

    public function edit(Patient $patient)
    {
        return view('patients.edit', [
            'patient' => $patient,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Patient $patient)
    {
        $patient->update($this->validated($request));

        return redirect()->route('patients.index')->with('success', 'تم تحديث بيانات المريض.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'تم حذف سجل المريض.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'full_name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
