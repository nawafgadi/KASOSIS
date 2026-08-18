<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialEvent extends Model
{
    protected $fillable = ['name', 'description', 'amount', 'deadline_date'];
    public function eventPayments() { return $this->hasMany(EventPayment::class); }
}
