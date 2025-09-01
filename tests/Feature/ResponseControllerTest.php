<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ResponseControllerTest extends TestCase
{
    public function testResponse(){
        $this->post('/response/hello')
            ->assertStatus(200)
            ->assertSeeText("Hello world");
    }
    public function testHeader(){
        $this->get('/response/header')
            ->assertStatus(200)
            ->assertSeeText('Earl')->assertSeeText('Dev')
            ->assertHeader('Content-Type', 'application/json')
            ->assertHeader('Author', 'Earl Dev Phantomhive')
            ->assertHeader('App', 'Laravel Dasar');
    }
    public function testView(){
        $this->get('/response/type/view')
            ->assertStatus(200)
            ->assertSeeText('Hello Earl Dev');
    }
    public function testJson(){
        $this->get('/response/type/json')
            ->assertJson(['firstName'=> 'Earl', 'lastName'=> 'Dev']);
    }
    public function testFile(){
        $this->get('/response/type/file')
            ->assertHeader('Content-Type', 'image/jpeg');
    }
    public function testDownload(){
        $this->get('/response/type/download')
            ->assertDownload('earldev.jpg');
    }
}
