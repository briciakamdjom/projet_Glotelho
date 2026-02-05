<?php

namespace App\Events;

use App\Models\Creance;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CreanceCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $creance;

    public function __construct(Creance $creance)
    {
        $this->creance = $creance;
    }
}