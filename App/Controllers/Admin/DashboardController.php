<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        return $this->response('admin/dashboard');
    }
}
