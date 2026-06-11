<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'opd_record_id', 'patient_id', 'doctor_id',
        'medicine_name', 'dosage', 'frequency',
        'duration', 'instructions'
    ];

    public function opdRecord()
    {
        return $this->belongsTo(OpdRecord::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}