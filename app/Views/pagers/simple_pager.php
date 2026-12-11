<?php $pager->setSurroundCount(2); ?>

<div class="pager-links">
    <?php if ($pager->hasPrevious()): ?>
        <a href="<?= esc($pager->getFirst()) ?>">First</a>
        <a href="<?= esc($pager->getPreviousPage()) ?>">Previous</a>
    <?php endif; ?>

    <?php foreach ($pager->links() as $link): ?>
        <?php if ($link['active']): ?>
            <strong>[<?= esc($link['title']) ?>]</strong>
        <?php else: ?>
            <a href="<?= esc($link['uri']) ?>"><?= esc($link['title']) ?></a>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($pager->hasNext()): ?>
        <a href="<?= esc($pager->getNextPage()) ?>">Next</a>
        <a href="<?= esc($pager->getLast()) ?>">Last</a>
    <?php endif; ?>
</div>
