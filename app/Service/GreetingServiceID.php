<?php

namespace App\Service;

class GreetingServiceID implements GreetingService
{
    public function goodMorning(string $name): string
    {
        return "Selamat pagi, $name!";
    }
}