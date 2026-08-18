<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    protected $fillable = ['name', 'date', 'time', 'location', 'amount'];

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
