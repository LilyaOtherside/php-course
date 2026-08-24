<?php

namespace App\Controllers\Admin;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Repositories\ProductsRepository;
use App\Validators\Admin\Products\CreateValidator;
use App\Validators\Admin\Products\EditValidator;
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
        $filters = $request->get('filter', []);

        $perPage = (int) $request->get('perPage', 10);
        $page = (int) $request->get('page', 1);
        $productsQuery = $this->repository->extendedQuery(
            !empty($filters['category']) ? $filters['category'] : null,
            $filters['available'] ?? null,
            $filters['additional'] ?? null,
        );

        if (isset($filters['is_active'])) {
            $productsQuery->where('products.is_active', 'IS', true);
        }

        if ($request->has('orders')) {
            $productsQuery->orderBy($request->get('orders'));
        }

        $products = $productsQuery->paginate($perPage, $page);

        return $this->response(
            'admin/products/index',
            [
                'products' => $products['rows'],
                'categories' => Category::all(),
                'meta' => $products['meta'],
                'filters' => $filters,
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
            notify('Product was successfully created!');
            $this->redirect('/admin/products');
        }
        notify('Something went wrong!', 'danger');
        $this->redirect('/admin/products/create', $request->errors(), $request->all());
    }

    public function edit(Request $request)
    {
        $product = Product::findWithRelations($request->request('id'), ['recipes.ingredient']);

        return $this->response(
            'admin/products/edit',
            [
                'product' => $product,
                'selectedOptions' => array_map(fn ($recipe) => $recipe->ingredient_id, $product->recipes),
                'categories' => Category::all(),
                'ingredients' => Ingredient::all(),
            ]
        );
    }

    public function update(EditValidator $request)
    {
        $product = Product::find($request->request('id'));
        if ($request->validate() && $this->repository->update($product, $request)) {
            notify('Product was successfully updated!');
            $this->redirect("/admin/products/$product->id/edit");
        }
        notify('Something went wrong!', 'danger');
        $this->redirect("/admin/products/$product->id/edit", $request->errors(), $request->all());
    }

    public function destroy(Request $request)
    {
        if ($this->repository->delete($request->request('id'))) {
            notify('Product was successfully deleted!');
        } else {
            notify('Something went wrong!', 'danger');
        }

        $this->redirect('admin/products');
    }
}
