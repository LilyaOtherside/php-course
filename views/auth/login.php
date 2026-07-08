<?php \Core\View::render('parts/header', ['headTitle' => 'Login page']); ?>
    <section class="auth-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <form class="card auth-card" method="post" action="<?= route('auth') ?>">
                        <div class="card-header">
                            <h3 class="mb-1">Welcome back</h3>
                            <p class="text-muted mb-0">Sign in to manage orders, products and more.</p>
                            <?= showError('email') ?>
                            <?= showError('password') ?>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email"/>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password">
                            </div>
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php \Core\View::render('parts/footer'); ?>