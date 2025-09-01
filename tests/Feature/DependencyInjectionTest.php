<?php

namespace Test\Feature;

use App\Data\Fafa;
use App\Data\Fufu;
use Tests\TestCase;


class DependencyInjectionTest extends TestCase {

    public function testDependenyInjection(){
        $fufu = new Fufu();
        $fafa = new Fafa($fufu);

        self::assertInstanceOf(Fufu::class, $fufu);
        self::assertEquals("Fufu and Fafa", $fafa->Fafa());
        self::assertInstanceOf(Fafa::class, $fafa);
    }
    public function testDependencyInjectionSecond(){
        $fufu = $this->app->make(Fufu::class);
        $fafa = $this->app->make(Fafa::class);

        self::assertNotSame($fufu, $fafa->fufu);
    }
    public function testDependencyInjectionThird(){
        $this->app->singleton(Fufu::class, function ($app) {
            return new Fufu();
        });
        $fufu = $this->app->make(Fufu::class);
        $fafa = $this->app->make(Fafa::class);

        self::assertSame($fufu, $fafa->fufu);
    }
    public function testDependencyInjectionInClosure(){
        $this->app->singleton(Fufu::class, function ($app) {
            return new Fufu();
        });
        $this->app->singleton(Fafa::class, function ($app){
            return new Fafa($app->make(Fufu::class));
        });

        $fufu = $this->app->make(Fufu::class);
        $fafa1 = $this->app->make(Fafa::class);
        $fafa2 = $this->app->make(Fafa::class);

        self::assertSame($fufu, $fafa1->fufu);
        self::assertSame($fafa1, $fafa2);
    }
}