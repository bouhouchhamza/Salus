<?php

namespace App\Models;

use App\Models\Appointment;

use Illuminate\Database\Eloquent\Model;
use App\Models\Appointments;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Doctor extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'specialty',
        'city',
        'years_of_experience',
        'consultation_price',
        'available_days'
    ];
    public function Appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
