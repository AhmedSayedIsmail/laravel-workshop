<?php

namespace App;

interface TripFactory
{
    public function tripCalculation(array $data): array;
}
