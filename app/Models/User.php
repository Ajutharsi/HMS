<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'status'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

   
    public function isAdmin()       { return $this->role === 'admin'; }
    public function isDoctor()      { return $this->role === 'doctor'; }
    public function isNurse()       { return $this->role === 'nurse'; }
    public function isReceptionist(){ return $this->role === 'receptionist'; }

    
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }
}