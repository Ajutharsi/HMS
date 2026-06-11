<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('user')->latest()->get();
        return view('admin.doctor.dashboard', compact('doctors'));
       // return Inertia::render('Admin/Doctors/Index', compact('doctors'));
    }

    public function create()
    {
        return view('admin.doctors.create');
        //return Inertia::render('Admin/Doctors/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:6',
            'specialization'   => 'required|string',
            'qualification'    => 'nullable|string',
            'phone'            => 'required|string',
            'consultation_fee' => 'nullable|numeric',
            'status'           => 'required|in:active,inactive',
        ]);

        // Create user account for doctor
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'doctor',
            'status'   => $request->status,
        ]);

        // Create doctor profile
        Doctor::create([
            'user_id'          => $user->id,
            'name'             => $request->name,
            'email'            => $request->email,
            'specialization'   => $request->specialization,
            'qualification'    => $request->qualification,
            'phone'            => $request->phone,
            'consultation_fee' => $request->consultation_fee ?? 0,
            'status'           => $request->status,
        ]);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor added successfully!');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load('user');
        return view('admin.doctors.show', compact('doctor'));
        //return Inertia::render('Admin/Doctors/Show', compact('doctor'));
    }

    public function edit(Doctor $doctor)
    {
        $doctor->load('user');
        return view('admin.doctors.edit', compact('doctor'));
      //  return Inertia::render('Admin/Doctors/Edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email,' . $doctor->user_id,
            'specialization'   => 'required|string',
            'qualification'    => 'nullable|string',
            'phone'            => 'required|string',
            'consultation_fee' => 'nullable|numeric',
            'status'           => 'required|in:active,inactive',
        ]);

        // Update user account
        $doctor->user->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'status' => $request->status,
            ...($request->password ? ['password' => Hash::make($request->password)] : []),
        ]);

        // Update doctor profile
        $doctor->update([
            'name'             => $request->name,
            'email'            => $request->email,
            'specialization'   => $request->specialization,
            'qualification'    => $request->qualification,
            'phone'            => $request->phone,
            'consultation_fee' => $request->consultation_fee ?? 0,
            'status'           => $request->status,
        ]);

        return redirect()->route('admin.doctors.index')
            ->with('success', 'Doctor updated successfully!');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->user->delete(); // deletes user + doctor (cascade)
        return back()->with('success', 'Doctor deleted successfully!');
    }
}