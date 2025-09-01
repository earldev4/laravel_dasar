<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContohMiddlewareTest extends TestCase
{
    public function testValid(){
        $this->withHeader('X-API-KEY', 'EARLDEV')
            ->get('/middleware/api')
            ->assertStatus(200)
            ->assertSee('OK');
    }
    public function testInvalid(){
        $this->get('/middleware/api')
            ->assertStatus(403)
            ->assertSee('Forbidden');
    }
}
