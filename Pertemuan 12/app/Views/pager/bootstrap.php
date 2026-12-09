<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * Template pagination Bootstrap 5. Kata kunci dan filter di query string tetap dibawa ke setiap halaman.
 *
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(1);
?>
<nav aria-label="Halaman">
    <ul class="pagination pagination-toko justify-content-center flex-wrap mb-0">
        <li class="page-item<?= $pager->hasPreviousPage() ? '' : ' disabled' ?>">
            <a class="page-link" href="<?= $pager->hasPreviousPage() ? $pager->getPreviousPage() : '#' ?>" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></a>
        </li>
        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item<?= $link['active'] ? ' active' : '' ?>">
                <a class="page-link" href="<?= $link['uri'] ?>" <?= $link['active'] ? 'aria-current="page"' : '' ?>><?= $link['title'] ?></a>
            </li>
        <?php endforeach ?>
        <li class="page-item<?= $pager->hasNextPage() ? '' : ' disabled' ?>">
            <a class="page-link" href="<?= $pager->hasNextPage() ? $pager->getNextPage() : '#' ?>" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></a>
        </li>
    </ul>
</nav>
