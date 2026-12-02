<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HourSheet extends Model
{
    protected $table = 'hour_sheets';

    protected $fillable = ['sheet_label', 'for_date', 'tradition', 'method_name', 'hours_text', 'verified', 'note'];

    protected $casts = ['for_date' => 'date', 'verified' => 'boolean'];
}
