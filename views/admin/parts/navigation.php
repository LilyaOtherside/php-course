<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a href="<?= route('admin/dashboard') ?>" class="navbar-brand">Coffee-CRM Backoffice</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPrimary"
                aria-controls="navbarPrimary" aria-expanded="false" aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-between" id="navbarPrimary">
            <ul class="navbar-nav align-items-lg-center gap-lg-2 me-lg-auto">
<!--                <li class="nav-item">-->
<!--                    --><?php //= navLink('admin/products', 'Products') ?>
<!--                </li>-->
<!--                <li class="nav-item">-->
<!--                    --><?php //= navLink('admin/categories', 'Categories') ?>
<!--                </li>-->
<!--                <li class="nav-item">-->
<!--                    --><?php //= navLink('admin/ingredients', 'Ingredients') ?>
<!--                </li>-->
<!--                <li class="nav-item">-->
<!--                    --><?php //= navLink('admin/users', 'Users') ?>
<!--                </li>-->
<!--                <li class="nav-item">-->
<!--                    --><?php //= navLink('admin/orders', 'Orders') ?>
<!--                </li>-->
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-3">
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= \Core\Auth\WebAuth::getInstance()->get('name') ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a href="<?= route() ?>" class="dropdown-item">Back to the App</a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="<?= route('logout') ?>" method="post" class="m-0">
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>