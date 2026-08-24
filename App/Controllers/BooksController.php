<?php

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\View;

class BooksController extends Controller
{
    public function index(Request $request)
    {

    }

    public function show(Request $request)
    {
        $id = $request->request('id');
        $page = $request->request('page');

        return $this->response('books/show', compact('id', 'page'));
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
