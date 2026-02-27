<?php

namespace Myhayo\Diversion\Models;

use Illuminate\Database\Eloquent\Model;

class DiversionPartnerRecord extends Model
{
    protected $casts = [
        'actived_at'    => 'datetime',
        'registered_at' => 'datetime',
    ];

    protected $fillable = [
        'diversion_id',
        'partner_app_id',
        'source_user_id',
        'actived_at',
        'registered_at',
    ];

}
