<?php

namespace Tests\Feature;


use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FileUploadControllerTest extends TestCase
{
    public function testUploadFile(){
        $file = UploadedFile::fake()->image('earldev.jpg');
        $this->post('/input/file/upload', [
            'picture' => $file
        ])->assertSeeText("OK: earldev.jpg");
    }
}
