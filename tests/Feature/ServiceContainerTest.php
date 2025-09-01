<?php

namespace Tests\Feature;

use App\Data\Fufu;
use App\Data\Person;
use App\Service\GreetingService;
use App\Service\GreetingServiceID;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use function PHPUnit\Framework\assertNotSame;

class ServiceContainerTest extends TestCase
{
    
    public function testDependencyInjection(){
        // $fufu = new Fufu();
        $fufu = $this->app->make(Fufu::class); // new Fufu();
        $fufu2 = $this->app->make(Fufu::class);

        self::assertEquals("Fufu", $fufu->Fufu());
        self::assertEquals("Fufu", $fufu2->Fufu());
        // self::assertNotEquals($fufu, $fufu2);
        self::assertNotSame($fufu, $fufu2);
    }

    public function testBind(){
        // $person = $this->app->make(Person::class);
        // self::assertNotNull($person);

        $this->app->bind(Person::class, function ($app) {
            return new Person("Earl", "Dev");
        });

        $person = $this->app->make(Person::class); // closure() // new Person("Earl", "Dev");
        $person2 = $this->app->make(Person::class); // closure() // new Person("Earl", "Dev");
        self::assertEquals("Earl", $person->getFirstName());
        self::assertEquals("Dev", $person->getLastName());
        self::assertNotSame($person, $person2);
        self::assertNotNull($person);
    }
    public function testSingleton(){

        $this->app->singleton(Person::class, function ($app) {
            return new Person("Earl", "Dev");
        });

        $person = $this->app->make(Person::class); // new Person("Earl", "Dev"); if not exists
        $person2 = $this->app->make(Person::class); // return existing
        self::assertEquals("Earl", $person->getFirstName());
        self::assertEquals("Dev", $person->getLastName());
        self::assertSame($person, $person2);
        self::assertNotNull($person);
    }
    public function testInstance(){

        $person = new Person("Earl", "Dev");
        $this->app->instance(Person::class, $person);

        $person1 = $this->app->make(Person::class); // $person
        $person2 = $this->app->make(Person::class); // $person
        self::assertEquals("Earl", $person1->getFirstName());
        self::assertEquals("Dev", $person1->getLastName());
        self::assertSame($person1, $person2);
        self::assertNotNull($person1);
    }

    public function testInterfaceToClass(){
        $this->app->bind(GreetingService::class, GreetingServiceID::class);

        $greeting1 = $this->app->make(GreetingService::class);
        self::assertEquals("Selamat pagi, Earl", $greeting1->goodMorning("Earl"));
    }
}
