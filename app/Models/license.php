<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class License extends Model
{
    protected $table = 'license';

    protected $fillable = [
        'nric',
        'name',
        'license_type',
        'issue_date',
        'expiry_date',
        'status',
    ];
}
