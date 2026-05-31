<?php
namespace App\Events;

use App\Models\Conge;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaveApproved
{
    use Dispatchable, SerializesModels;

    public $conge;

    public function __construct(Conge $conge)
    {
        $this->conge = $conge;
    }
}
