<?php

namespace App\Controllers\Admin;

use App\Models\Ingredient;
use App\Validators\Admin\Ingredients\CreateValidator;
use App\Validators\Admin\Ingredients\EditValidator;
use Core\Controller;
use Core\Request;

class IngredientsController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)$request->get('perPage', 10);
        $page = (int)$request->get('page', 1);
        $query = Ingredient::select();

        if ($request->has('orders')) {
            $query->orderBy($request->get('orders'));
        }

        $ingredients = $query->paginate($perPage, $page);

        return $this->response(
            'admin/ingredients/index',
            [
                'ingredients' => $ingredients['rows'],
                'meta' => $ingredients['meta'],
            ]
        );
    }

    public function create(Request $request)
    {
        return $this->response('admin/ingredients/create');
    }

    public function store(CreateValidator $request)
    {
        if ($request->validate() && Ingredient::create($request->all())) {
            notify('Ingredient was successfully created!');
            $this->redirect('/admin/ingredients');
        }
        notify('Something went wrong!', 'danger');
        $this->redirect('/admin/ingredients/create', $request->errors(), $request->all());
    }

    public function edit(Request $request)
    {
        $ingredient = Ingredient::find($request->request('id'));

        return $this->response(
            'admin/ingredients/edit',
            [
                'ingredient' => $ingredient,
            ]
        );
    }

    public function update(EditValidator $request)
    {
        $ingredient = Ingredient::find($request->request('id'));

        if ($request->validate() && $ingredient->update($request->all())) {
            notify('Ingredient was successfully updated!');
            $this->redirect("/admin/ingredients/$ingredient->id/edit");
        }
        notify('Something went wrong!', 'danger');
        $this->redirect("/admin/ingredients/$ingredient->id/edit", $request->errors(), $request->all());
    }

    public function destroy(Request $request)
    {
        if (Ingredient::delete($request->request('id'))) {
            notify('Ingredient§ was successfully deleted!');
        } else {
            notify('Something went wrong!', 'danger');
        }

        $this->redirect('admin/ingredients');
    }
}
