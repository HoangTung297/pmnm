<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $table = 'accounts';

    protected $primaryKey = 'account_id';

    protected $fillable = [
        'username',
        'full_name',
        'password',
        'email',
        'phone',
        'created_date',
        'status',
        'last_login',
        'is_super_admin',
    ];

    protected $casts = [
        'status' => 'boolean',
        'is_super_admin' => 'boolean',
        'created_date' => 'datetime',
        'last_login' => 'datetime',
    ];
}
