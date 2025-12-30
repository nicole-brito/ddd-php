<?php

namespace Core\Domain\Entity;

class Room
{
    public int $id;
    public string $name;
    public int $level;
    public bool $inMaintenance;

    public function isAvailable(): bool
    {
        if ($this->inMaintenance || $this->hasGuest()) {
            return false;
        }

        return true;
    }

    public function hasGuest(): bool
    {
        //TODO: Verificar se existem Bookings abertos para esta Room
        return true;
    }
}