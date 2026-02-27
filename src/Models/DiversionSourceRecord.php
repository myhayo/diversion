<?php

namespace Myhayo\Diversion\Models;

use Illuminate\Database\Eloquent\Model;

class DiversionSourceRecord extends Model
{
    protected $casts = [
        'sys'           => 'integer',
        'actived_at'    => 'datetime',
        'registered_at' => 'datetime',
    ];

    protected $fillable = [
        'diversion_id',
        'source_app_id',
        'source_user_id',
        'sys',
        'aid',
        'gid',
        'ip_address',
        'actived_at',
        'registered_at',
    ];

}
