<?php

namespace Tests\Feature;

use App\Data\Fufu;
use App\Data\Fafa;
use App\Service\GreetingService;
use App\Service\GreetingServiceID;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FufuFafaServiceProviderTest extends TestCase
{
   public function testServiceProvider(){
       $fufu1 = $this->app->make(Fufu::class);
       $fufu2 = $this->app->make(Fufu::class);

       self::assertSame($fufu1, $fufu2);

       $fafa1 = $this->app->make(Fafa::class);
       $fafa2 = $this->app->make(Fafa::class);

       self::assertSame($fafa1, $fafa2);

       self::assertSame($fufu1, $fafa1->fufu);
       self::assertSame($fufu1, $fafa2->fufu);
   }

   public function testPropertySingleton(){
       $helloService1 = $this->app->make(GreetingService::class);
       $helloService2 = $this->app->make(GreetingService::class);

       self::assertSame($helloService1, $helloService2);

       self::assertEquals("Selamat pagi, Earl", $helloService1->goodMorning("Earl"));
   }
}
