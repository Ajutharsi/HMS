<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'patient_id', 'name', 'phone', 'email',
        'dob', 'gender', 'blood_group', 'address',
        'emergency_contact', 'status', 'patient_type'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }


    protected static function boot()
    {
        parent::boot();
        static::creating(function ($patient) {
            $last = static::latest('id')->first();
            $number = $last ? $last->id + 1 : 1;
            $patient->patient_id = 'P-' . str_pad($number, 4, '0', STR_PAD_LEFT);
        });
    }
}