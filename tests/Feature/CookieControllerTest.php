<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CookieControllerTest extends TestCase
{
    public function testCreateCookie(){
        $this->get('/cookie/set')
            ->assertCookie('X-Earl-Dev', 'Phantomhive')
            ->assertCookie('Is-Member', 'true');
    }
    public function testGetCookie(){
        $this->withCookie('X-Earl-Dev', 'Phantomhive')
            ->withCookie('Is-Member', 'true')
            ->get('/cookie/get')
            ->assertJson([
                'X-Earl-Dev' => 'Phantomhive',
                'Is-Member' => 'true',
            ]);
    }
    public function testClearCookie(){
        $this->get('/cookie/clear')
            ->assertCookie('X-Earl-Dev')
            ->assertCookie('Is-Member');
    }
}
