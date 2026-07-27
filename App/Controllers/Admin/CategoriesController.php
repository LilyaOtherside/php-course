<?php

namespace App\Controllers\Admin;

use App\Models\Category;
use App\Models\Ingredient;
use App\Validators\Admin\Categories\CreateValidator;
use App\Validators\Admin\Categories\EditValidator;
use Core\Controller;
use Core\Request;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)$request->get('perPage', 10);
        $page = (int)$request->get('page', 1);
        $query = Category::with('parent');

        if ($request->has('orders')) {
            $query->orderBy($request->get('orders'));
        }

        $categories = $query->paginate($perPage, $page);

        return $this->response(
            'admin/categories/index',
            [
                'categories' => $categories['rows'],
                'meta' => $categories['meta'],
            ]
        );
    }

    public function create(Request $request)
    {
        return $this->response(
            'admin/categories/create',
            [
                'categories' => Category::all(),
            ]
        );
    }

    public function store(CreateValidator $request)
    {
        $fields = array_merge(
            $request->all(),
            [
                'slug' => slug($request->get('name')),
            ]
        );
        if ($request->validate() && Category::create($fields)) {
            notify('Category was successfully created!');
            $this->redirect('/admin/categories');
        }
        notify('Something went wrong!', 'danger');
        $this->redirect('/admin/categories/create', $request->errors(), $request->all());
    }

    public function edit(Request $request)
    {
        $category = Category::find($request->request('id'));

        return $this->response(
            'admin/categories/edit',
            [
                'category' => $category,
                'categories' => Category::where('id', '!=', $category->id)->get(),
            ]
        );
    }

    public function update(EditValidator $request)
    {
        $category = Category::find($request->request('id'));
        $fields = array_merge(
            $request->all(),
            [
                'slug' => slug($request->get('name')),
            ],
            ($request->has('parent_id') && empty($request->get('parent_id')) ? ['parent_id' => null] : [])
        );

        if ($request->validate() && $category->update($fields)) {
            notify('Category was successfully updated!');
            $this->redirect("/admin/categories/$category->id/edit");
        }
        notify('Something went wrong!', 'danger');
        $this->redirect("/admin/categories/$category->id/edit", $request->errors(), $request->all());
    }

    public function destroy(Request $request)
    {
        if (Category::delete($request->request('id'))) {
            notify('Category was successfully deleted!');
        } else {
            notify('Something went wrong!', 'danger');
        }

        $this->redirect('admin/categories');
    }
}
