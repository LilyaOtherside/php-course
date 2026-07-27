<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Categories']); ?>

    <section id="categories" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card w-100 mt-5">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>categories</h4>
                            <div class="d-flex align-items-center justify-content-end w-50 gap-2">
                                <a href="<?= route('admin/categories/create') ?>" class="btn btn-info"><i
                                            class="fa-solid fa-plus"></i> Create category</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th><?= sortableLink('admin/categories', 'ID', 'id') ?></th>
                                        <th><?= sortableLink('admin/categories', 'Name', 'name') ?></th>
                                        <th>Parent</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($categories as $category): ?>
                                        <tr>
                                            <td><?= $category->id ?></td>
                                            <td><?= $category->name ?></td>
                                            <td><?= $category?->parent?->name ?? '-' ?></td>
                                            <td>
                                                <form
                                                        action="<?= route("admin/categories/$category->id/destroy") ?>"
                                                        method="post"
                                                        class="p-0 gap-2 m-0 d-flex"
                                                >
                                                    <a href="<?= route("admin/categories/$category->id/edit") ?>"
                                                       class="btn btn-outline-warning">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <a href="<?= route("admin/products?filter[category]=$category->id") ?>"
                                                       class="btn btn-outline-info"><i
                                                                class="fa-solid fa-glass-water"></i></a>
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
                            <?php \Core\View::paginate('admin/categories', $meta ?? []) ?>
                        </div>
                    </div>
                </div>
            </div>
    </section>

<?php \Core\View::render('admin/parts/footer');
