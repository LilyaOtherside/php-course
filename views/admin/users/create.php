<?php \Core\View::render('admin/parts/header', ['headTitle' => 'Create user']); ?>

<section id="users" class="d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row">
            <div class="col d-flex align-items-center justify-content-center mt-5">
                <form class="card w-50 mt-5" method="post" action="<?= route('admin/users/store') ?>"
                      enctype="multipart/form-data">
                    <div class="card-header text-center p-3">
                        <h3>Create new user</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" id="name"
                                   value="<?= field('name') ?>" required>
                            <?= showError('name') ?>
                        </div>
                        <div class="mb-3">
                            <label for="category">Role</label>
                            <select name="role_id" id="role" class="form-control">
                                <?php foreach ($roles as $role): ?>
                                    <option
                                            value="<?= $role->id ?>"
                                            <?= field('role_id') === $role->id ? 'selected' : '' ?>
                                    >
                                        <?= $role->name ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= showError('role_id') ?>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" id="email"
                                   value="<?= field('email') ?>" required>
                            <?= showError('email') ?>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" id="password"
                                   value="<?= field('password') ?>" required>
                            <?= showError('password') ?>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Password Confirmation</label>
                            <input type="password" name="password_confirm" class="form-control" id="password_confirm"
                                   value="<?= field('password_confirm') ?>" required>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-end">
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php \Core\View::render('admin/parts/footer');
