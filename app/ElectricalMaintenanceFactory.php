<?php

namespace App;

class ElectricalMaintenanceFactory extends MentainanceFactory
{

    public function creatMentainance(): MaintenanceInterface
    {
        return new ElectricalMaintenance();
    }

    public function electricalGo()
    {
        \Log::info('Go');
    }
}
