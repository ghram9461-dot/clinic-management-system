<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('patients')->orderBy('name')->paginate(9);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create', ['department' => new Department()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:departments,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Department::create($data);

        return redirect()->route('departments.index')->with('success', 'تمت إضافة القسم بنجاح.');
    }

    public function show(Department $department)
    {
        return redirect()->route('departments.patients', $department);
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('departments', 'name')->ignore($department->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $department->update($data);

        return redirect()->route('departments.index')->with('success', 'تم تحديث بيانات القسم.');
    }

    public function destroy(Department $department)
    {
        if ($department->patients()->exists()) {
            return back()->with('error', 'لا يمكن حذف قسم يحتوي على مرضى. انقل المرضى إلى قسم آخر أولاً.');
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'تم حذف القسم.');
    }

    public function patients(Department $department)
    {
        $patients = $department->patients()->with('department')->latest()->paginate(10);

        return view('departments.patients', compact('department', 'patients'));
    }
}
