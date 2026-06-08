<?php

namespace App\Controllers;

use Core\Controller;
use Core\Request;

class BooksController extends Controller
{
    public function index(Request $request)
    {

    }

    public function show(Request $request)
    {
        dump($request->requestHas('id'));
        dump($request->request('id'));

        dd(__METHOD__);
    }

    public function create(Request $request)
    {

    }

    public function store(Request $request)
    {

    }

    public function edit(Request $request)
    {

    }

    public function update(Request $request)
    {

    }

    public function delete(Request $request)
    {

    }
}
