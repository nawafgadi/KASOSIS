<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['student_id', 'meeting_id', 'amount', 'payment_date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}
