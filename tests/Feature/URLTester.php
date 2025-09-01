<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class URLTester extends TestCase
{
    public function testCurrent(){
        $this->get('/url/current?name=Deva')
             ->assertStatus(200)
             ->assertSee('/url/current?name=Deva');
    }
}
