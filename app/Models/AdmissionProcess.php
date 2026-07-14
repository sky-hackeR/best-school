<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdmissionProcess extends Model
{
    use SoftDeletes;

    protected $fillable = [

        'step_order',
        'title',
        'description',
        'icon',
        'status'

    ];
}