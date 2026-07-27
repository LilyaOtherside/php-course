<?php

namespace App\Controllers\Admin;

use App\Models\Role;
use App\Models\User;
use App\Repositories\UsersRepository;
use App\Validators\Admin\Users\CreateValidator;
//use App\Validators\Admin\Users\EditValidator;
use Core\Controller;
use Core\Request;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)$request->get('perPage', 10);
        $page = (int)$request->get('page', 1);
        $query = User::with('role');

        if ($request->has('orders')) {
            $query->orderBy($request->get('orders'));
        }

        $users = $query->paginate($perPage, $page);

        return $this->response(
            'admin/users/index',
            [
                'users' => $users['rows'],
                'meta' => $users['meta'],
            ]
        );
    }

    public function create(Request $request)
    {
        return $this->response(
            'admin/users/create',
            [
                'roles' => Role::all(),
            ]
        );
    }

    public function store(CreateValidator $request, UsersRepository $repository)
    {
        if ($request->validate() && $repository->create($request)) {
            notify('User was successfully created!');
            $this->redirect('/admin/users');
        }
        notify('Something went wrong!', 'danger');
        $this->redirect('/admin/users/create', $request->errors(), $request->all());
    }

    public function edit(Request $request)
    {
        $user = User::find($request->request('id'));

        return $this->response(
            'admin/users/edit',
            [
                'user' => $user,
                'users' => User::where('id', '!=', $user->id)->get(),
            ]
        );
    }

    public function update(Request $request)
    {
        $user = User::find($request->request('id'));
        $fields = array_merge(
            $request->all(),
            [
                'slug' => slug($request->get('name')),
            ],
            ($request->has('parent_id') && empty($request->get('parent_id')) ? ['parent_id' => null] : [])
        );

        if ($request->validate() && $user->update($fields)) {
            notify('User was successfully updated!');
            $this->redirect("/admin/users/$user->id/edit");
        }
        notify('Something went wrong!', 'danger');
        $this->redirect("/admin/users/$user->id/edit", $request->errors(), $request->all());
    }

    public function destroy(Request $request)
    {
        if (User::delete($request->request('id'))) {
            notify('User was successfully deleted!');
        } else {
            notify('Something went wrong!', 'danger');
        }

        $this->redirect('admin/users');
    }
}
