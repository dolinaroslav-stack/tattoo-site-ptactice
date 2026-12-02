<?php
require __DIR__ . '/inc/db.php';
$pageTitle = BRAND . ' — контакты';
require __DIR__ . '/inc/header.php';
?>
<div class="section-head">
    <h1>контакты</h1>
</div>
<div class="contacts">
    <p><span class="label">студия</span> <?= h(STUDIO_NAME) ?></p>
    <p><span class="label">адрес</span> <?= h(ADDRESS) ?></p>
    <p><span class="label">метро</span> <?= h(METRO) ?></p>
    <p><span class="label">телефон</span> <a href="tel:<?= h(PHONE_TEL) ?>"><?= h(PHONE) ?></a></p>
    <p><span class="label">режим</span> <?= h(HOURS) ?></p>
    <p><span class="label">соцсети</span> <a href="<?= h(TG_URL) ?>" target="_blank" rel="noopener">telegram</a> · <a href="<?= h(INST_URL) ?>" target="_blank" rel="noopener">instagram</a></p>
    <p><span class="label">на карте</span> <a href="<?= h(MAP_URL) ?>" target="_blank" rel="noopener">открыть в яндекс картах</a></p>
</div>
<?php require __DIR__ . '/inc/footer.php'; ?>
