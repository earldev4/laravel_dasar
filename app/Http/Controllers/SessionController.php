<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function createSession(Request $request){
        $request->session()->put('Username', 'Earl');
        $request->session()->put('isMember', true);

        return "OK";
    }
    public function getSession(Request $request){
        $user_id = $request->session()->get('user_id', 'Guest');
        $is_member = $request->session()->get('is_member', "False");

        return "User ID: " . $user_id . " isMember: " . $is_member;
    }
}
