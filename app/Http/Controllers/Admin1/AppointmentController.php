<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;


class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->latest()->get();
            return view('admin.appointments.index', compact('appointments'));
        //return Inertia::render('Admin/Appointments/Index', compact('appointments'));
    }

    public function create()
    {
        $patients = Patient::where('status', 'active')->get();
        $doctors  = Doctor::where('status', 'active')->get();
        return view('admin.appointments.create', compact('patients','doctors'));
       // return Inertia::render('Admin/Appointments/Create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required',
            'type'             => 'required|in:op,emergency',
            'status'           => 'required|in:scheduled,completed,cancelled,no_show',
            'notes'            => 'nullable|string',
        ]);

        // Auto token number per doctor per date
        $tokenCount = Appointment::where('doctor_id', $request->doctor_id)
            ->whereDate('appointment_date', $request->appointment_date)
            ->count();

        Appointment::create([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'token_number'     => $tokenCount + 1,
            'type'             => $request->type,
            'status'           => $request->status,
            'notes'            => $request->notes,
        ]);

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Appointment booked successfully!');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor']);
        return view('admin.appointments.show', compact('appointment'));
       // return Inertia::render('Admin/Appointments/Show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $appointment->load(['patient', 'doctor']);
        $patients = Patient::where('status', 'active')->get();
        $doctors  = Doctor::where('status', 'active')->get();
        return view('admin.appointments.edit', compact('appointment','patients','doctors'));
     //   return Inertia::render('Admin/Appointments/Edit', compact('appointment', 'patients', 'doctors'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'type'             => 'required|in:op,emergency',
            'status'           => 'required|in:scheduled,completed,cancelled,no_show',
            'notes'            => 'nullable|string',
        ]);

        $appointment->update($request->all());

        return redirect()->route('admin.appointments.index')
            ->with('success', 'Appointment updated successfully!');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Appointment deleted successfully!');
    }
}