<?php

namespace Tests\Feature;

use Tests\TestCase;

class ConfigurationTest extends TestCase{

    public function testConfiguration(){
        $firstName = config('contoh.name.first');
        $lastName = config('contoh.name.last');
        $email = config('contoh.email');
        $website = config('contoh.website');

        self::assertEquals("Earl", $firstName);
        self::assertEquals("Dev", $lastName);
        self::assertEquals("Fb8L2@example.com", $email);
        self::assertEquals("https://github.com/EarlDev", $website);
    }
}