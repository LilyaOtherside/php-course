<?php

namespace App\Controllers;

use Core\Controller;
use Core\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        return $this->response(
            'dashboard/index'
        );
    }
}
