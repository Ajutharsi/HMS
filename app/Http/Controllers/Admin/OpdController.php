<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpdRecord;
use App\Models\Prescription;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $records = OpdRecord::with(['patient', 'doctor'])
            ->latest()->get();
            return view('admin.opd.index', compact('records'));
       // return Inertia::render('Admin/Opd/Index', compact('records'));
    }

    public function create()
    {
        $patients     = Patient::where('status', 'active')->get();
        $doctors      = Doctor::where('status', 'active')->get();
        $appointments = Appointment::with(['patient', 'doctor'])
            ->where('status', 'scheduled')
            ->whereDate('appointment_date', today())
            ->get();


            return view('admin.opd.create', compact('patients','doctors','appointments'));
       // return Inertia::render('Admin/Opd/Create',
          //  compact('patients', 'doctors', 'appointments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'appointment_id'   => 'nullable|exists:appointments,id',
            'visit_date'       => 'required|date',
            'chief_complaint'  => 'required|string',
            'diagnosis'        => 'nullable|string',
            'treatment'        => 'nullable|string',
            'notes'            => 'nullable|string',
            'consultation_fee' => 'nullable|numeric',
            'status'           => 'required|in:pending,completed',
            'prescriptions'    => 'nullable|array',
            'prescriptions.*.medicine_name' => 'required|string',
            'prescriptions.*.dosage'        => 'nullable|string',
            'prescriptions.*.frequency'     => 'nullable|string',
            'prescriptions.*.duration'      => 'nullable|string',
            'prescriptions.*.instructions'  => 'nullable|string',
        ]);

        $record = OpdRecord::create([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'appointment_id'   => $request->appointment_id,
            'visit_date'       => $request->visit_date,
            'chief_complaint'  => $request->chief_complaint,
            'diagnosis'        => $request->diagnosis,
            'treatment'        => $request->treatment,
            'notes'            => $request->notes,
            'consultation_fee' => $request->consultation_fee ?? 0,
            'status'           => $request->status,
        ]);

        // Save prescriptions
        if ($request->prescriptions) {
            foreach ($request->prescriptions as $presc) {
                if (!empty($presc['medicine_name'])) {
                    Prescription::create([
                        'opd_record_id' => $record->id,
                        'patient_id'    => $request->patient_id,
                        'doctor_id'     => $request->doctor_id,
                        'medicine_name' => $presc['medicine_name'],
                        'dosage'        => $presc['dosage']        ?? null,
                        'frequency'     => $presc['frequency']     ?? null,
                        'duration'      => $presc['duration']       ?? null,
                        'instructions'  => $presc['instructions']  ?? null,
                    ]);
                }
            }
        }

        // Mark appointment as completed if linked
        if ($request->appointment_id) {
            Appointment::find($request->appointment_id)
                ->update(['status' => 'completed']);
        }

        return redirect()->route('admin.opd.index')
            ->with('success', 'OPD record created successfully!');
    }

    public function show(OpdRecord $opd)
    {
        $opd->load(['patient', 'doctor', 'prescriptions']);
        return view('admin.opd.show', compact('opd'));
      //  return Inertia::render('Admin/Opd/Show', compact('opd'));
    }

    public function edit(OpdRecord $opd)
    {
        $opd->load(['patient', 'doctor', 'prescriptions']);
        $patients = Patient::where('status', 'active')->get();
        $doctors  = Doctor::where('status', 'active')->get();

        return view('admin.opd.edit', compact('opd','patients','doctors'));
       // return Inertia::render('Admin/Opd/Edit',
        //    compact('opd', 'patients', 'doctors'));
    }

    public function update(Request $request, OpdRecord $opd)
    {
        $request->validate([
            'patient_id'       => 'required|exists:patients,id',
            'doctor_id'        => 'required|exists:doctors,id',
            'visit_date'       => 'required|date',
            'chief_complaint'  => 'required|string',
            'diagnosis'        => 'nullable|string',
            'treatment'        => 'nullable|string',
            'notes'            => 'nullable|string',
            'consultation_fee' => 'nullable|numeric',
            'status'           => 'required|in:pending,completed',
            'prescriptions'    => 'nullable|array',
            'prescriptions.*.medicine_name' => 'required|string',
        ]);

        $opd->update([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'visit_date'       => $request->visit_date,
            'chief_complaint'  => $request->chief_complaint,
            'diagnosis'        => $request->diagnosis,
            'treatment'        => $request->treatment,
            'notes'            => $request->notes,
            'consultation_fee' => $request->consultation_fee ?? 0,
            'status'           => $request->status,
        ]);

        // Delete old prescriptions and re-save
        $opd->prescriptions()->delete();
        if ($request->prescriptions) {
            foreach ($request->prescriptions as $presc) {
                if (!empty($presc['medicine_name'])) {
                    Prescription::create([
                        'opd_record_id' => $opd->id,
                        'patient_id'    => $request->patient_id,
                        'doctor_id'     => $request->doctor_id,
                        'medicine_name' => $presc['medicine_name'],
                        'dosage'        => $presc['dosage']       ?? null,
                        'frequency'     => $presc['frequency']    ?? null,
                        'duration'      => $presc['duration']      ?? null,
                        'instructions'  => $presc['instructions'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.opd.index')
            ->with('success', 'OPD record updated successfully!');
    }

    public function destroy(OpdRecord $opd)
    {
        $opd->prescriptions()->delete();
        $opd->delete();
        return back()->with('success', 'OPD record deleted successfully!');
    }
}