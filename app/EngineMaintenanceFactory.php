<?php

namespace App;

class EngineMaintenanceFactory extends MentainanceFactory
{

    public function creatMentainance(): MaintenanceInterface
    {
        return new EngineMaintenance();
    }
    
}
