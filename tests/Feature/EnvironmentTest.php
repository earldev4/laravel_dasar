<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    public function testGetEnv(){

        $nhentai = env('NHENTAI');

        $this->assertEquals('Netorare', $nhentai);
    }

    public function testDefaultEnv(){
        $nekopoi = env('NEKOPOI', 'Vanilla');

        $this->assertEquals('Vanilla', $nekopoi);
    }
}
