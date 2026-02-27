<?php

namespace Myhayo\Diversion\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DiversionMatched
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @param $user_id
     * @param $partner_app_id
     * @param $event
     */
    public function __construct(public $user_id, public $partner_app_id, public $event)
    {
    }
}