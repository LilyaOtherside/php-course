<?php

namespace App\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Repositories\ProductsRepository;
use Core\Controller;
use Core\Request;

class HomeController extends Controller
{
    public function __construct(protected ProductsRepository $repository)
    {
    }

    public function __invoke(Request $request)
    {
        $perPage = (int) $request->get('perPage', 10);
        $page = (int) $request->get('page', 1);
        $currentCategory = $request->get('category');

        return $this->response(
            'dashboard/index',
            [
                'products' => $this->repository->extendedQuery($currentCategory, available: true)->paginate($perPage, $page) ?? [],
                'additionalProducts' => $this->repository->extendedQuery(available: true, additional: true)->get(),
                'categories' => Category::all(),
                'currentCategory' => $currentCategory,
                'perPage' => $perPage,
            ]
        );
    }
}
