<nav class="remah">
    <a href="<?= site_url('admin') ?>">Panel</a>
    <?php foreach ($remah as $label => $tautan): ?>
        / <?= $tautan ? '<a href="'.site_url($tautan).'">'.html_escape($label).'</a>' : html_escape($label) ?>
    <?php endforeach; ?>
</nav>
