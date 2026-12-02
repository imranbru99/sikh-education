<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GurmatClass extends Model
{
    protected $table = 'gurmat_classes';

    protected $fillable = ['class_name', 'text_name', 'teacher_name', 'taught_on', 'homework_pauri', 'ready', 'plan'];

    protected $casts = ['taught_on' => 'date', 'ready' => 'boolean'];
}
