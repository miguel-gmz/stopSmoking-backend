<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    use HasFactory;

    //Solo estos campos pueden ser rellenados por el usuario
    protected $fillable = [
        "user_id",
        "log_date",
        "cigarettes_smoked",
        "mood",
        "notes"
    ];
}
