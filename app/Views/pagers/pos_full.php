<?php $pager->setSurroundCount(2); ?>
<nav aria-label="Page navigation"><ul class="pagination flex-wrap"><?php if ($pager->hasPreviousPage()): ?><li class="page-item"><a class="page-link" href="<?= esc($pager->getPreviousPage(), 'attr') ?>">Previous</a></li><?php endif ?>
<?php foreach ($pager->links() as $link): ?><li class="page-item <?= $link['active'] ? 'active' : '' ?>"><a class="page-link" href="<?= esc($link['uri'], 'attr') ?>" <?= $link['active'] ? 'aria-current="page"' : '' ?>><?= $link['title'] ?></a></li><?php endforeach ?>
<?php if ($pager->hasNextPage()): ?><li class="page-item"><a class="page-link" href="<?= esc($pager->getNextPage(), 'attr') ?>">Next</a></li><?php endif ?></ul></nav>
