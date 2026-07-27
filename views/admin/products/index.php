<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Products']); ?>

    <section id="products" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="card w-100 mt-5">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h4>Products</h4>
                            <div class="d-flex align-items-center justify-content-end w-50 gap-2">
                                <a href="<?= route('admin/products/create') ?>" class="btn btn-info"><i
                                            class="fa-solid fa-plus"></i> Create product</a>
                            </div>
                        </div>
                        <div class="card-header">
                            <h4>Filters</h4>
                            <hr>
                            <form class="row g-3">
                                <div class="col">
                                    <div class="form-check form-switch">
                                        <label for="additional" class="form-check-label">Additional products</label>
                                        <input class="form-check-input" name="filter[additional]" value="1"
                                               type="checkbox"
                                               role="switch"
                                               id="additional"
                                               <?= (!empty($filters['additional']) ? 'checked' : '') ?>
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-check form-switch">
                                        <label for="available" class="form-check-label">Available products</label>
                                        <input class="form-check-input" name="filter[available]" value="1"
                                               type="checkbox"
                                               role="switch" id="available"
                                                <?= (!empty($filters['available']) ? 'checked' : '') ?>
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-check form-switch">
                                        <label for="is_active" class="form-check-label">Active products</label>
                                        <input class="form-check-input" name="filter[is_active]" value="1"
                                               type="checkbox"
                                               role="switch" id="is_active"
                                                <?= (!empty($filters['is_active']) ? 'checked' : '') ?>
                                        >
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="categories">Categories</label>
                                    <select class="dropdown-item form-select form-control"
                                            name="filter[category]"
                                            id="categories"
                                    >
                                        <option value="">All categories</option>
                                        <?php foreach ($categories as $category) : ?>
                                            <option value="<?= $category->id ?>"
                                                    <?= (!empty($filters['category']) && $filters['category'] === $category->id ? 'checked' : '') ?>
                                            ><?= $category->name ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
                            </form>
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
