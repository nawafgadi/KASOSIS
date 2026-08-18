<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingGoal extends Model
{
    protected $fillable = ['name', 'target_amount', 'current_amount', 'image_path', 'deadline', 'motivation_quote'];
}
