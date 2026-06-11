<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'appointment_id', 'patient_id', 'doctor_id',
        'appointment_date', 'appointment_time',
        'token_number', 'type', 'status', 'notes'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($apt) {
            $last = static::latest('id')->first();
            $number = $last ? $last->id + 1 : 1;
            $apt->appointment_id = 'APT-' . str_pad($number, 4, '0', STR_PAD_LEFT);
        });
    }
}