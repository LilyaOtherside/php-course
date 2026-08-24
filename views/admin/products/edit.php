<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Edit product']); ?>

    <section id="products" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col d-flex align-items-center justify-content-center mt-5">
                    <form class="card w-50 mt-5" method="post" action="<?= route("admin/products/$product->id/update") ?>"
                          enctype="multipart/form-data">
                        <div class="card-header text-center p-3">
                            <h3>Edit product</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 form-check form-switch">
                                <input class="form-check-input" name="is_active" value="1" type="checkbox"
                                       role="switch" id="is_active"
                                       <?= ($product->is_active == 1) ? 'checked' : '' ?>
                                >
                                <label class="form-check-label ms-3" for="is_active">Is active?</label>
                            </div>
                            <div class="mb-3 form-check form-switch">
                                <input class="form-check-input" name="additional" value="1" type="checkbox"
                                       role="switch"
                                       id="additional"
                                    <?= ($product->additional == 1 ? 'checked' : '') ?>
                                >
                                <label class="form-check-label ms-3" for="additional">Is Additional product?</label>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" id="name"
                                       value="<?= field('name') ?? $product->name ?>" required>
                                <?= showError('name') ?>
                            </div>
                            <div class="mb-3">
                                <label for="category">Category</label>
                                <select name="category_id" id="category" class="form-control">
                                    <option value="">No category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option
                                            value="<?= $category->id ?>"
                                            <?= (field('category_id') ?? $product->category_id) === $category->id ? 'selected' : '' ?>
                                        >
                                            <?= $category->name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?= showError('category_id') ?>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control"
                                          rows="4"><?= field('description') ?? $product->description ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" min="0" step="0.1" name="price" class="form-control" id="price"
                                       value="<?= field('price') ?? $product->price ?>" required>
                                <?= showError('price') ?>
                            </div>
                            <div class="mb-3">
                                <label for="discount" class="form-label">Discount</label>
                                <input type="number" min="0" step="1" max="99" name="discount" class="form-control"
                                       id="discount"
                                       value="<?= field('discount') ?? $product->discount ?>" required>
                                <?= showError('discount') ?>
                            </div>
                            <div class="mb-3">
                                <label for="thumbnail">Thumbnail</label>
                                <input type="file" class="form-control" name="thumbnail" id="thumbnail">
                            </div>
                            <div class="mb-3" id="thumbnail-wrapper">
                                <img src="<?= \App\Services\FileService::url($product->thumbnail) ?>" id="thumbnail-preview" class="img-thumbnail w-100"/>
                            </div>

                            <div class="mb-3 mt-5 text-center">
                                <h4>Ingredients</h4>
                            </div>

                            <div class="mb-3 d-flex gap-2">
                                <select id="ingredients-select" class="form-control">
                                    <?php foreach ($ingredients as $ingredient): ?>
                                        <option
                                            value="<?= $ingredient->id ?>"
                                            <?= (in_array($ingredient->id, $selectedOptions)) ? 'disabled' : '' ?>
                                        ><?= $ingredient->name ?></option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="button" data-key="<?= count($product->recipes) ?>" id="ingredients-add"
                                        class="btn btn-outline-secondary">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>

                            <div class="mb-3 vstack gap-2" id="ingredients-list">
                                <?php foreach ($product->recipes as $key => $recipe): ?>
                                    <div class="ingredient-row input-group mb-3">
                                        <input type="hidden" name="ingredients[<?= $key ?>][id]"
                                               value="<?= $recipe->ingredient_id ?>"/>
                                        <span class="input-group-text">🧂 <?= $recipe->ingredient->name ?></span>
                                        <input type="number" name="ingredients[<?= $key ?>][amount]"
                                               class="form-control" min="0"
                                               step="1" value="<?= $recipe->amount ?>">
                                        <button class="btn btn-outline-danger ingredient-delete"><i
                                                class="fa-solid fa-minus"></i></button>
                                    </div>
                                <?php endforeach; ?>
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

<?php \Core\View::render('admin/parts/footer', [
    'js' => ['admin/products/preview.js', 'admin/products/ingredients.js']
]);
