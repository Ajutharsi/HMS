<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'bed_id',
        'admitted_at', 'discharged_at',
        'admission_reason', 'discharge_summary', 'status'
    ];

    protected $casts = [
        'admitted_at'   => 'datetime',
        'discharged_at' => 'datetime',
    ];

    public function patient()  { return $this->belongsTo(Patient::class); }
    public function doctor()   { return $this->belongsTo(Doctor::class); }
    public function bed()      { return $this->belongsTo(Bed::class); }
}