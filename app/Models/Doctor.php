<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id', 'doctor_id', 'name', 'specialization',
        'qualification', 'phone', 'email',
        'consultation_fee', 'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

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
        static::creating(function ($doctor) {
            $last = static::latest('id')->first();
            $number = $last ? $last->id + 1 : 1;
            $doctor->doctor_id = 'D-' . str_pad($number, 4, '0', STR_PAD_LEFT);
        });
    }
}