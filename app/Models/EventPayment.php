<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventPayment extends Model
{
    protected $fillable = ['student_id', 'special_event_id', 'amount', 'payment_date'];
    public function student() { return $this->belongsTo(Student::class); }
    public function specialEvent() { return $this->belongsTo(SpecialEvent::class); }
}
