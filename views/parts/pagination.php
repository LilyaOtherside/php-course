<div class="d-flex align-items-center justify-content-center">
    <nav aria-label="pagination">
        <ul class="pagination justify-content-center">
            <?php if (!empty($first)): ?>
                <li class="page-item <?= $first['active'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $first['url'] ?>" <?= $first['active'] ? 'aria-current="page"' : '' ?>>
                        <<
                    </a>
                </li>
            <?php endif; ?>
            <?php foreach($links as $link): ?>
                <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $link['url'] ?>" <?= $link['active'] ? 'aria-current="page"' : '' ?>>
                        <?= $link['label'] ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <?php if (!empty($last)): ?>
                <li class="page-item <?= $last['active'] ? 'active' : '' ?>">
                    <a class="page-link" href="<?= $last['url'] ?>" <?= $last['active'] ? 'aria-current="page"' : '' ?>>
                        >>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>