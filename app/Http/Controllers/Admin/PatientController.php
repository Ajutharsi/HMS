<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;


class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('admin.patients.index', compact('patients'));
       // return Inertia::render('Admin/Patients/Index', compact('patients'));
    }

    public function create()
    {
      //  return Inertia::render('Admin/Patients/Create');
      return view('admin.patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'phone'             => 'required|string|max:15',
            'email'             => 'nullable|email',
            'dob'               => 'nullable|date',
            'gender'            => 'required|in:male,female,other',
            'blood_group'       => 'nullable|string',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'patient_type'      => 'required|in:op,ip',
            'status'            => 'required|in:active,discharged,deceased',
        ]);

        Patient::create($request->all());

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient registered successfully!');
    }

    public function show(Patient $patient)
    {

    return view('admin.patients.show', compact('patient'));

        //return Inertia::render('Admin/Patients/Show', compact('patient'));
    }

    public function edit(Patient $patient)
    {

    return view('admin.patients.edit', compact('patient'));
        //return Inertia::render('Admin/Patients/Edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'phone'             => 'required|string|max:15',
            'email'             => 'nullable|email',
            'dob'               => 'nullable|date',
            'gender'            => 'required|in:male,female,other',
            'blood_group'       => 'nullable|string',
            'address'           => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'patient_type'      => 'required|in:op,ip',
            'status'            => 'required|in:active,discharged,deceased',
        ]);

        $patient->update($request->all());

        return redirect()->route('admin.patients.index')
            ->with('success', 'Patient updated successfully!');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return back()->with('success', 'Patient deleted successfully!');
    }
}