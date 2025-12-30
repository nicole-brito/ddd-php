<?php

namespace Core\Domain\Enums;

//: int??
enum Status: string {
    case Created = 'Created';
    case Paid = 'Paid';
    case Canceled = 'Canceled';
    case Finished = 'Finished';
    case Refounded = 'Refounded';

}
