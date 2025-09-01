<?php

namespace App\Service;

interface GreetingService{

    public function goodMorning(string $name): string;
}