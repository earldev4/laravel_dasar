<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Storage;
use Tests\TestCase;

class StorageInputTest extends TestCase
{
    public function testStorage(){
        $fileSystem = Storage::disk('local');
        $fileSystem->put('file.txt', 'Hello Earl Dev');

        self::assertEquals("Hello Earl Dev", $fileSystem->get('file.txt'));
    }
    public function testStorageLink(){
        $fileSystem = Storage::disk('public');
        $fileSystem->put('file.txt', 'Hello Earl Dev');

        self::assertEquals("Hello Earl Dev", $fileSystem->get('file.txt'));
    }
}
