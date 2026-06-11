<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Bed;
use App\Models\Appointment;


class DashboardController extends Controller
{
    public function index()
    {

    return view('admin.dashboard',
         [
            'patients' => Patient::latest()->take(5)->get(),
           'stats' => [
    [
        'label' => 'Total Patients',
        'value' => (string) Patient::count(),
        'bg'    => 'bg-blue-100',
    ],
    [
        'label' => 'Appointments Today',
        'value' => (string) Appointment::whereDate('appointment_date', today())->count(),
        'bg'    => 'bg-green-100',
    ],
    [
        'label' => 'Doctors',
        'value' => (string) Doctor::count(),
        'bg'    => 'bg-purple-100',
    ],
    [
        'label' => 'Available Beds',
        'value' => (string) Bed::where('status', 'available')->count(),
        'bg'    => 'bg-orange-100',
    ],
],
        ]);
    }
}
