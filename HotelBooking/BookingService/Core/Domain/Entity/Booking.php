<?php

namespace Core\Domain\Entity;

use Core\Domain\Enums\Status;
use Core\Domain\Enums\Action;
use DateTime;

class Booking
{
    public int $id;
    public DateTime $placedAt;
    public DateTime $start;
    public DateTime $end;
    public Status $currentStatus = Status::Created;

    //No código original tem $status (private) e $currentStatus

    public function changeState(Action $action): void
    {
        $this->currentStatus = match ([$this->currentStatus, $action]) {
            [Status::Created, Action::Pay] => Status::Paid,     //
            [Status::Created, Action::Cancel] => Status::Canceled, //
            [Status::Paid, Action::Finish] => Status::Finished, //
            [Status::Paid, Action::Refound] => Status::Refounded,//
            [Status::Canceled, Action::Reopen] => Status::Created,  //
            default => $this->currentStatus,
        };
    }
}