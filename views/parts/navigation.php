<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container">
        <a class="navbar-brand" href="<?= route('') ?>">Coffee point</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
                aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= route('') ?>">Dashboard</a>
                </li>
            </ul>
            <?php if (auth()->exists()): ?>
                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <?= auth()->get('name') ?>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (auth()->isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?= route('admin') ?>">Admin Panel</a></li>
                            <?php endif; ?>
                            <li>
                                <form action="<?= route('logout') ?>" method="post" class="m-0">
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>