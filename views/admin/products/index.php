<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Products']); ?>

    <section id="products" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card w-100 mt-5">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>Products</h4>
                            <div class="d-flex align-items-center justify-content-end w-50 gap-2">
                                <div class="dropdown p-4">
                                    <a class="btn btn-outline-info dropdown-toggle" href="#" role="button"
                                       data-bs-toggle="dropdown" aria-expanded="false">
                                        Filters
                                    </a>

                                    <form class="dropdown-menu dropdown-menu-lg-end">
                                        <li><h6 class="dropdown-header">Additional products</h6></li>
                                        <li>
                                            <div class="form-check form-switch d-flex align-items-center justify-content-center">
                                                <input class="form-check-input" name="filter[additional]" value="1"
                                                       type="checkbox"
                                                       role="switch" id="additional">
                                            </div>
                                        </li>
                                        <li><h6 class="dropdown-header">Available products</h6></li>
                                        <li>
                                            <div class="form-check form-switch d-flex align-items-center justify-content-center">
                                                <input class="form-check-input" name="filter[available]" value="1"
                                                       type="checkbox"
                                                       role="switch" id="available">
                                            </div>
                                        </li>
                                        <li><h6 class="dropdown-header">Active products</h6></li>
                                        <li>
                                            <div class="form-check form-switch d-flex align-items-center justify-content-center">
                                                <input class="form-check-input" name="filter[is_active]" value="1"
                                                       type="checkbox"
                                                       role="switch" id="is_active">
                                            </div>
                                        </li>
                                        <li><h6 class="dropdown-header">Categories</h6></li>
                                        <li>
                                            <select class="dropdown-item form-select form-control"
                                                    name="filter[category_id]"
                                            >
                                                <?php foreach ($categories as $category) : ?>
                                                    <option value="<?= $category->id ?>"><?= $category->name ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
                                        </li>
                                    </form>
                                </div>
                                <a href="<?= route('admin/products/create') ?>" class="btn btn-info"><i
                                            class="fa-solid fa-plus"></i> Create product</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th><?= sortableLink('admin/products', 'ID', 'id') ?></th>
                                        <th>Image</th>
                                        <th><?= sortableLink('admin/products', 'Name', 'name') ?></th>
                                        <th>Category</th>
                                        <th><?= sortableLink('admin/products', 'Price', 'price') ?></th>
                                        <th>Discount</th>
                                        <th><?= sortableLink('admin/products', 'Created At', 'created_at') ?></th>
                                        <th><?= sortableLink('admin/products', 'Updated At', 'updated_at') ?></th>
                                        <th>Actions</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td><?= $product->id ?></td>
                                            <td>
                                                <img width="50px"
                                                     src="<?= \App\Services\FileService::url($product->thumbnail); ?>"
                                                     alt="<?= $product->name ?>">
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
