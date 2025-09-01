<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RoutingTest extends TestCase
{
    public function testBasicRouting(){
        $this->get('/earl')
            ->assertStatus(200)
            ->assertSeeText('Hello Earl Dev');
    }
    public function testBasicRedirect(){
        $this->get('/youtube')
            ->assertRedirect('/earl');
    }
    public function testFallback(){
        $this->get('/none')
            ->assertSeeText('404 by Earl Dev');
    }
    public function testView(){
        $this->get('/hello')
            ->assertSeeText('Hello Earl');
    }
    public function testNestedRouting(){
        $this->get('/admin/profile')
            ->assertSeeText("Halaman Admin");
    }
    public function testTemplate(){
        $this->view('hello', ["name" => "Earl"])
            ->assertSeeText("Hello Earl");
        $this->view('admin.profile', ["admin" => "Admin"])
            ->assertSeeText("Halaman Admin");
    }

    public function testRouteParameterRegex(){
        $this->get('/categories/12345')
            ->assertSeeText("Category: 12345");

        $this->get('/categories/dfdrf4')
            ->assertSeeText("404 by Earl Dev");
    }

    public function testOptionalParameter(){
        $this->get('/users/666')
            ->assertSeeText("User: 666");

        $this->get('/users/')
            ->assertSeeText("User: 404");
    }

    public function testNamed(){
        $this->get('/produk/12345')->assertSeeText('products/12345');
        $this->get('/produk-redirect/12345')->assertRedirect('products/12345');
    }

    public function testController(){
        $this->get('/controller/greeting/Earl')
            ->assertSeeText('Selamat pagi, Earl!');
    }

    public function testRequest(){
        $this->get('/controller/greeting/request', [
            'Accept' => 'plain/text'
        ])->assertSeeText('controller/greeting/request')
        ->assertSeeText('http://localhost/controller/greeting/request')
        ->assertSeeText('GET')
        ->assertSeeText('plain/text');
    }
}
