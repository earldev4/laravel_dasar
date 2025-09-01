<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SessionControllerTest extends TestCase
{
    public function testCreateSession(){
        $this->get('/session/create')
             ->assertStatus(200)
             ->assertSeeText('OK')
             ->assertSessionHas('Username', 'Earl')
             ->assertSessionHas('isMember', true);
    }
    public function testGetSession(){
        $this->withSession([
            'user_id' => 'Earl Dev',
            'is_member' => 'True'
        ])->get('/session/get')->assertStatus(200)
             ->assertSeeText('User ID: Earl Dev isMember: True');
    }
}
