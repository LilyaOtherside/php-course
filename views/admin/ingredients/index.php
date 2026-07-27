<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Categories']); ?>

    <section id="ingredients" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card w-100 mt-5">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>Ingredients</h4>
                            <div class="d-flex align-items-center justify-content-end w-50 gap-2">
                                <a href="<?= route('admin/ingredients/create') ?>" class="btn btn-info"><i
                                            class="fa-solid fa-plus"></i> Create ingredient</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th><?= sortableLink('admin/ingredients', 'ID', 'id') ?></th>
                                        <th><?= sortableLink('admin/ingredients', 'Name', 'name') ?></th>
                                        <th><?= sortableLink('admin/ingredients', 'Amount', 'amount') ?></th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($ingredients as $ingredient): ?>
                                        <tr>
                                            <td><?= $ingredient->id ?></td>
                                            <td><?= $ingredient->name ?></td>
                                            <td><?= $ingredient->amount ?></td>
                                            <td>
                                                <form
                                                        action="<?= route("admin/ingredients/$ingredient->id/destroy") ?>"
                                                        method="post"
                                                        class="p-0 gap-2 m-0 d-flex"
                                                >
                                                    <a href="<?= route("admin/ingredients/$ingredient->id/edit") ?>"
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
                            <?php \Core\View::paginate('admin/ingredients', $meta ?? []) ?>
                        </div>
                    </div>
                </div>
            </div>
    </section>

<?php \Core\View::render('admin/parts/footer');
