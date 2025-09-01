<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CookieController extends Controller
{
    public function createCookie(Request $request)
    {
        return response ('Hello Cookie')
            ->cookie('X-Earl-Dev', 'Phantomhive', 1000, '/')
            ->cookie('Is-Member', 'true', 1000, '/');
    }
    public function getCookie(Request $request){
        return response()->json([
            'X-Earl-Dev' => $request->cookie('X-Earl-Dev'),
            'Is-Member' => $request->cookie('Is-Member'),
        ]);
    }
    public function clearCookie(Request $request){
        return response("Clear Cookie")
            ->withoutCookie('X-Earl-Dev')
            ->withoutCookie('Is-Member');
    }
}
