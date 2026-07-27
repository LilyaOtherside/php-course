<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Edit ingredient']); ?>

    <section id="ingredients" class="d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col d-flex align-items-center justify-content-center mt-5">
                    <form class="card w-50 mt-5" method="post"
                          action="<?= route("admin/ingredients/$ingredient->id/update") ?>"
                          enctype="multipart/form-data">
                        <div class="card-header text-center p-3">
                            <h3>Edit ingredient</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" id="name"
                                       value="<?= field('name') ?? $ingredient->name ?>" required>
                                <?= showError('name') ?>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Amount</label>
                                <input type="number" name="amount" class="form-control" id="amount"
                                       value="<?= field('amount') ?? $ingredient->amount ?>" required>
                                <?= showError('amount') ?>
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
