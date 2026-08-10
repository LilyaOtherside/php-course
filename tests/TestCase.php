<?php

namespace Tests;

use Core\Auth\Auth;
use Core\Model;

class TestCase extends \PHPUnit\Framework\TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $_SESSION = $_GET = $_POST = $_FILES = [];
        $GLOBALS['__test_headers'] = [];
        $_SERVER['HTTP_ACCEPT'] = 'text/html'; // isApi === false
        unset($_SERVER['HTTP_X_REQUESTED_WITH']);
    }
    
    protected function tearDown(): void
    {
        Model::reset(); // clear Query
        Auth::reset(); // clear Auth
        parent::tearDown();
    }
}
