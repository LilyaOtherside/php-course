<?php

namespace App\Controllers\Admin;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Repositories\ProductsRepository;
use App\Validators\Admin\Products\CreateValidator;
use Core\Controller;
use Core\Request;

class ProductsController extends Controller
{
    public function __construct(
        protected ProductsRepository $repository,
    )
    {
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('perPage', 10);
        $page = (int) $request->get('page', 1);
        $products = $this->repository->extendedQuery()->paginate($perPage, $page);

        return $this->response(
            'admin/products/index',
            [
                'products' => $products['rows'],
                'meta' => $products['meta'],
            ]
        );
    }

    public function create(Request $request)
    {
        return $this->response(
            'admin/products/create',
            [
                'categories' => Category::all(),
                'ingredients' => Ingredient::all(),
            ]
        );
    }

    public function store(CreateValidator $request)
    {
        if ($request->validate() && $this->repository->create($request)) {
            $this->redirect('/admin/products');
        }

        $this->redirect('/admin/products/create', $request->errors(), $request->all());
    }

    public function edit(Request $request)
    {

    }

    public function update(Request $request)
    {

    }

    public function destroy(Request $request)
    {

    }
}
