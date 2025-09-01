<?php

namespace App\Http\Controllers;

use App\Service\GreetingService;
use Illuminate\Http\Request;

class GreetingController extends Controller
{
    private GreetingService $greetingService;

    public function __construct(GreetingService $greetingService)
    {
        $this->greetingService = $greetingService;
    }

    public function greet(Request $request, string $name): string
    {
        return $this->greetingService->goodMorning($name);
    }

    public function request(Request $request){
        return $request->path() . PHP_EOL .
            $request->url() . PHP_EOL .
            $request->fullUrl() . PHP_EOL.
            $request->method() . PHP_EOL .
            $request->header('Accept');
    }
}
