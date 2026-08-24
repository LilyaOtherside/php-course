<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Edit category']); ?>

    <section id="categories" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col d-flex align-items-center justify-content-center mt-5">
                    <form class="card w-50 mt-5" method="post"
                          action="<?= route("admin/categories/$category->id/update") ?>"
                          enctype="multipart/form-data">
                        <div class="card-header text-center p-3">
                            <h3>Edit category</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" id="name"
                                       value="<?= field('name') ?? $category->name ?>" required>
                                <?= showError('name') ?>
                            </div>
                            <div class="mb-3">
                                <label for="category">Category</label>
                                <select name="parent_id" id="category" class="form-control">
                                    <option value="">No category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option
                                                value="<?= $cat->id ?>"
                                                <?= (field('parent_id') ?? $category->parent_id) === $cat->id ? 'selected' : '' ?>
                                        >
                                            <?= $cat->name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?= showError('parent_id') ?>
                            </div>
                        </div>
                        <div class="card-footer d-flex align-items-center justify-content-end">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php \Core\View::render('admin/parts/footer');
