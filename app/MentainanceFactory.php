<?php

namespace App;

abstract class MentainanceFactory
{

    abstract public function creatMentainance(): MaintenanceInterface;

    public function mentain()
    {
        $mintainance = $this->creatMentainance();
        $mintainance->handle();
    }
}
