<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Products']); ?>

    <section id="products" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card w-100 mt-5">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>Products</h4>
                            <a href="<?= route('admin/products/create') ?>" class="btn btn-info"><i
                                    class="fa-solid fa-plus"></i> Create product</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Discount</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?= $product->id ?></td>
                                            <td>
                                                <img width="50px" src="<?= \App\Services\FileService::url($product->thumbnail); ?>" alt="<?= $product->name ?>">
                                            </td>
                                            <td><?= $product->name ?></td>
                                            <td><?= $product->category?->name ?? '-' ?></td>
                                            <td><?= $product->price ?></td>
                                            <td><?= $product->discount ?></td>
                                            <td><?= $product->created_at ?></td>
                                            <td><?= $product->updated_at ?></td>
                                            <td>
                                                <form
                                                    action="<?= route("admin/products/$product->id/destroy") ?>"
                                                    method="post"
                                                    class="p-0 gap-2 m-0 d-flex"
                                                >
                                                    <a href="<?= route("admin/products/$product->id/edit") ?>"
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
                            <?php \Core\View::paginate('admin/products', $meta ?? []) ?>
                        </div>
                    </div>
                </div>
            </div>
    </section>

<?php \Core\View::render('admin/parts/footer');
