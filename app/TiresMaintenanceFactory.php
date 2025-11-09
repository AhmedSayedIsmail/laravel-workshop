<?php

namespace App;

class TiresMaintenanceFactory extends MentainanceFactory
{

    public function creatMentainance(): MaintenanceInterface
    {
        return new TiresMaintenance();
    }
}
