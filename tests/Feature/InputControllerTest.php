<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InputControllerTest extends TestCase
{
    public function testInput(){
        $this->get('/input/hello?name=Earl&address=Indonesia')
            ->assertSeeText('Hello Earl from Indonesia');
        $this->post('/input/hello', [
            'name' => 'Earl',
            'address' => 'Indonesia'
        ])->assertSeeText('Hello Earl from Indonesia');
    }

    public function testNestedInput(){
        $this->post('/input/hello/first', ['name' => ['first' => 'Earl', 'last' => 'Dev']])
            ->assertSeeText('Hello Earl Dev');
    }

    public function testInputAll(){
        $this->post('/input/hello/input', [
            'name' => 'Earl',
            'address' => 'Indonesia'
        ])->assertSeeText('name')->assertSeeText('address')->assertSeeText('Earl')->assertSeeText('Indonesia');
    }

    public function testArrayInput(){
        $this->post('/input/hello/array', [
            "products"=>[
                ['name' => 'Apple Mac Book Pro'],
                ["name" => "Samsung Galaxy S23 Ultra"]
            ]
        ])->assertSeeText('Apple Mac Book Pro')->assertSeeText('Samsung Galaxy S23 Ultra');
    }

    public function testInputType(){
        $this->post('/input/type', [
            'name' => 'Earl',
            'married' => true,
            'birth_date' => '2000-01-01'
        ])->assertSeeText('name')->assertSeeText('married')->assertSeeText('birth_date');
    }

    public function testInputFilterOnly(){
        $this->post('/input/filter/only', [
            'name' => ['first' => 'Earl', 'last' => 'Dev'],
            'age' => 23
        ])->assertSeeText('first')->assertSeeText('last')->assertDontSeeText('age');
    }

    public function testInputFilterExcept(){
        $this->post('/input/filter/except', [
            'name' => ['first' => 'Earl', 'last' => 'Dev'],
            'age' => 23,
            'admin' => true,
        ])->assertSeeText('first')->assertSeeText('last')->assertSeeText('age')->assertDontSeeText('admin');
    }

    public function testInputFilterMerge(){
        $this->post('/input/filter/merge', [
            'name' => ['first' => 'Earl', 'last' => 'Dev'],
            'age' => 23,
            'admin' => true,
        ])->assertSeeText('first')->assertSeeText('last')->assertSeeText('age')->assertSeeText('admin')->assertSeeText('false');
    }
}
