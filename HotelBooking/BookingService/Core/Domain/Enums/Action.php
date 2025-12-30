<?php

namespace Core\Domain\Enums;

enum Action: string {
    case Pay = 'Pay';
    case Cancel = 'Cancel';
    case Finish = 'Finish';
    case Refound = 'Refound';
    case Reopen = 'Reopen';
}