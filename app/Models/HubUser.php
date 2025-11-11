<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HubUser extends Model
{
    use HasFactory;
    protected $table = 'hub_users';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'type',
        'ins_id',
    ];

    protected $hidden = [
        'password',
    ];
}
