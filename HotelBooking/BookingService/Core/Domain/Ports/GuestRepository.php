<?php

declare(strict_types=1);

namespace Domain\Ports;

use Domain\Entity\Guest;


interface GuestRepository
{
    public function get(int $id): ?Guest;
    public function save(Guest $guest): int;
}