<?php

use App\Exceptions\ValidationException;
use App\Http\Controllers\CookieController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GreetingController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ResponseController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;
use PharIo\Manifest\Url;
use PHPUnit\Framework\Attributes\Group;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/earl', function (){
    return "Hello Earl Dev";
});

Route::redirect("/youtube","/earl");

Route::fallback(function(){
    return "404 by Earl Dev";
});

Route::get('/hello', function (){
    return view('hello', [
        "name" => "Earl"]);
});

Route::get('admin/profile', function(){
    return view('admin.profile', [
        "admin" => "Admin"
    ]);
});

Route::get('/products/{id}', function ($product_id){
    return 3 + $product_id;
})->name('product.detail');

Route::get('/products/{product_id}/items/{item_id}', function ($product_id, $item_id){
    return "Products: " . $product_id . " Items: " . $item_id;
})->name('product.item.detail');

Route::get('/categories/{id}', function (string $category_id){
    return "Category: " . $category_id;
})->where('id', '[0-9]+')->name('category.detail');

Route::get('/users/{id?}', function($user_id = 404){
    return "User: " . $user_id;
})->name('user.detail');

Route::get('/produk/{id}', function($product_id){
    $link = route('product.detail', ['id' => $product_id]);
    return "Link: " . $link;
});

Route::get('/produk-redirect/{id}', function($product_id){
    return redirect()->route('product.detail', ['id' => $product_id]);
});

// Route::get('/controller/greeting', [GreetingController::class, 'greet']);

Route::get('/controller/greeting/request', [GreetingController::class, 'request']);
Route::get('/controller/greeting/{name}', [GreetingController::class, 'greet']);

Route::get('/input/hello', [InputController::class, 'hello']);
Route::post('/input/hello', [InputController::class, 'hello']);

Route::post('/input/hello/first', [InputController::class, 'helloFirst']);

Route::post('/input/hello/input', [InputController::class, 'helloInput']);

Route::post('/input/hello/array', [InputController::class, 'arrayInput']);

Route::post('/input/type', [InputController::class, 'inputType']);

Route::post('/input/filter/only', [InputController::class, 'filterOnly']);
Route::post('/input/filter/except', [InputController::class, 'filterExcept']);

Route::post('/input/filter/merge', [InputController::class, 'filterMerge']);

Route::post('/input/file/upload', [FileUploadController::class, 'upload']);

Route::post('/response/hello', [ResponseController::class, 'response']);
Route::get('/response/header', [ResponseController::class, 'header']);

Route::prefix("/response/type")->group(function(){
    Route::get('/view', [ResponseController::class, 'responseView']);
    Route::get('/json', [ResponseController::class, 'responseJson']);
    Route::get('/file', [ResponseController::class, 'responseFile']);
    Route::get('/download', [ResponseController::class, 'responseDownload']);
});

Route::controller(CookieController::class)->group(function(){
    Route::get('/cookie/set', 'createCookie');
    Route::get('/cookie/get', 'getCookie');
    Route::get('/cookie/clear', 'clearCookie');
});

Route::get('/redirect/to', [RedirectController::class, 'redirectTo']);
Route::get('/redirect/from', [RedirectController::class, 'redirectFrom']);

Route::get('/redirect/name', [RedirectController::class, 'redirectName']);
Route::get('/redirect/hello/{name}', [RedirectController::class, 'redirectHello'])->name('redirect-hello');
Route::get('/redirect/action', [RedirectController::class, 'redirectAction']);
Route::get('/redirect/away', [RedirectController::class, 'redirectAway']);

Route::get('/middleware/api', function(){
    return "OK";
})->middleware(['contoh:EARLDEV,403']);

Route::get('/form', [FormController::class, 'form']);
Route::post('/form', [FormController::class, 'submitForm']);

Route::get('/url/current', function(){
    return \Illuminate\Support\Facades\URL::full();
});

Route::get('/session/create', [SessionController::class, 'createSession']);
Route::get('/session/get', [SessionController::class, 'getSession']);

Route::get('/error/sample', function(){
    throw new Exception("Sample Error");
});
Route::get('/error/manual', function(){
    report(new Exception("Manual Error"));
    return "OK";
});

Route::get('/error/validation', function(){
    throw new ValidationException("Validation Error");
});
Route::get('/abort/400', function(){
    abort(400, "Custom Bad Request Message");
});