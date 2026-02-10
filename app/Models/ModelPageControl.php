<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelPageControl extends Model
{
    //
    use HasFactory;
    protected $table = 'page_statuses';

    protected $fillable = [
        'pretest_active',
        'postest_active',
        '3d_active',
        'main_active',
    ];

    protected $casts = [
        'pretest_active' => 'boolean',
        'postest_active' => 'boolean',
        '3d_active' => 'boolean',
        'main_active' => 'boolean',
    ];

}
