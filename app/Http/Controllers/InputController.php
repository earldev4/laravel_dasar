<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InputController extends Controller
{
    public function hello(Request $request){
        $name = $request->input('name', 'Guest');
        $address = $request->input('address', 'Indonesia');
        return "Hello $name from $address";
    }
    public function helloFirst(Request $request){
        $firstName = $request->input('name.first', 'Guest');
        $lastName = $request->input('name.last', 'User');
        return "Hello $firstName $lastName";
    }
    public function helloInput(Request $request){
        $input = $request->input();
        return json_encode($input);
    }
    public function arrayInput(Request $request){
        $names = $request->input('products.*.name');
        return json_encode($names);
    }
    public function inputType(Request $request){
        $name = $request->input("name");
        $married = $request->boolean("married");
        $birthDate = $request->date("birth_date", 'Y-m-d');

        return json_encode([
            'name' => $name,
            'married' => $married,
            'birth_date' => $birthDate->format('Y-m-d')
        ]);
    }
    public function filterOnly(Request $request){
        $name = $request->only(["name.first", "name.last"]);
        return json_encode($name);
    }

    public function filterExcept(Request $request){
        $name = $request->except(["admin"]);
        return json_encode($name);
    }
    public function filterMerge(Request $request){
        $name = $request->merge(["admin" => false])->input();
        return json_encode($name);
    }
}
