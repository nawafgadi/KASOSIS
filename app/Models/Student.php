<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'class'];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function eventPayments()
    {
        return $this->hasMany(EventPayment::class);
    }
}
