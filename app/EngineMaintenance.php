<?php

namespace App;

class EngineMaintenance implements MaintenanceInterface
{
    public function handle()
    {
        //your logic of Engine Hear
        \Log::info('Engine maintenance request created');

    }
}
