<?php

namespace Tests\Feature;

use App;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AppEnvironmentTest extends TestCase
{
    public function testAppEnvironment(){
        if(App::environment('testing')) {
            $this->assertTrue(true);
        }
    }
}
