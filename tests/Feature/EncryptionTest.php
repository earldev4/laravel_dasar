<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class EncryptionTest extends TestCase
{
    public function testEncrypt(){
        $encrypt = Crypt::encrypt("Earl Dev");
        $decrypt = Crypt::decrypt($encrypt);
        var_dump($encrypt);
        $this->assertEquals("Earl Dev", $decrypt);
    }
}
