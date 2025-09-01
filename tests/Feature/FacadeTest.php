<?php

namespace Tests\Feature;

use Config;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FacadeTest extends TestCase
{
    public function testConfig(){
        $firstName = config('contoh.name.first');
        $firstName2 = Config::get('contoh.name.first');

        self::assertEquals($firstName, $firstName2);

        // var_dump(Config::all());
    }

    public function testConfigDependency(){
        $config = $this->app->make('config');
        $firstName3 = $config->get('contoh.name.first');

        $firstName1 = config('contoh.name.first');
        $firstName2 = Config::get('contoh.name.first');

        self::assertEquals($firstName1, $firstName2);
        self::assertEquals($firstName1, $firstName3);

        // var_dump($config->all());
    }

    public function testConfigMock(){
        Config::shouldReceive("get")->with("contoh.name.first")->andReturn("Earl");

        $firstName = Config::get('contoh.name.first');

        self::assertEquals("Earl", $firstName);
    }
}
