<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Users']); ?>

    <section id="users" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card w-100 mt-5">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>Ingredients</h4>
                            <div class="d-flex align-items-center justify-content-end w-50 gap-2">
                                <a href="<?= route('admin/users/create') ?>" class="btn btn-info"><i
                                            class="fa-solid fa-plus"></i> Create user</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th><?= sortableLink('admin/users', 'ID', 'id') ?></th>
                                        <th><?= sortableLink('admin/users', 'Name', 'name') ?></th>
                                        <th>Email</th>
                                        <th><?= sortableLink('admin/users', 'Role', 'role_id') ?></th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?= $user->id ?></td>
                                            <td><?= $user->name ?></td>
                                            <td><?= $user->email ?></td>
                                            <td><?= $user->role->name ?></td>
                                            <td>
                                                <form
                                                        action="<?= route("admin/users/$user->id/destroy") ?>"
                                                        method="post"
                                                        class="p-0 gap-2 m-0 d-flex"
                                                >
                                                    <a href="<?= route("admin/users/$user->id/edit") ?>"
                                                       class="btn btn-outline-warning">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <button type="submit" class="btn btn-outline-danger">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer">
                            <?php \Core\View::paginate('admin/users', $meta ?? []) ?>
                        </div>
                    </div>
                </div>
            </div>
    </section>

<?php \Core\View::render('admin/parts/footer');
