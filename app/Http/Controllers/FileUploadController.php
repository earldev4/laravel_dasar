<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FileUploadController extends Controller
{
    public function upload(Request $request){
        $picture = $request->file('picture');
        $picture->storePubliclyAs('picture', $picture->getClientOriginalName(), "public");

        return "OK: " . $picture->getClientOriginalName();
    }
}
