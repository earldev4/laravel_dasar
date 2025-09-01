<?php

namespace App\Http\Controllers;

use App\Service\GreetingService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResponseController extends Controller
{
    public function response(Request $request){
        return response("Hello world");
    }
    public function header(Request $request){
        $body = ['firstName'=>'Earl', 'lastName'=>'Dev'];
        return response(json_encode($body), 200)
            ->header('Content-Type', 'application/json')
            ->withHeaders([
                'Author'=>'Earl Dev Phantomhive',
                'App'=>'Laravel Dasar'
            ]);
    }
    public function responseView(Request $request){
        return response()->view('hello', ['name'=>'Earl Dev']);
    }
    public function responseJson(Request $request){
        $body = ['firstName'=>'Earl', 'lastName'=>'Dev'];
        return response()->json($body);
    }
    public function responseFile(Request $request): BinaryFileResponse{
        return response()->file(storage_path('app/public/picture/earldev.jpg'));
    }
    public function responseDownload(Request $request): BinaryFileResponse{
        return response()->download(storage_path('app/public/picture/earldev.jpg'));
    }
}
