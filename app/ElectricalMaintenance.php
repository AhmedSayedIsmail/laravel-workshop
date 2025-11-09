<?php

namespace App;

class ElectricalMaintenance implements MaintenanceInterface
{
    public function handle()
    {
        //logic Electrical
        \Log::info('Electrical maintenance sent to external workshop');
    }
}
