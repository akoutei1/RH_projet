<?php

namespace App\Events;

use App\Models\Candidature;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CandidatureUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Candidature $candidature;
    public string $action;
    public array $extraData;

    public function __construct(Candidature $candidature, string $action, array $extraData = [])
    {
        $this->candidature = $candidature;
        $this->action = $action;
        $this->extraData = $extraData;
    }
}
