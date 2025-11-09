<?php

namespace App;

class TiresMaintenance implements MaintenanceInterface
{
    public function handle()
    {
        //Tires logic
        \Log::info('Tires maintenance request sent to warehouse', );
    }


}
