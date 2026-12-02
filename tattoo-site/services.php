<?php
require __DIR__ . '/inc/db.php';
$pageTitle = BRAND . ' — цены';
require __DIR__ . '/inc/header.php';
$services = db()->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();
?>
<div class="section-head">
    <h1>цены</h1>
    <span class="muted">ориентировочные, финальная стоимость после консультации</span>
</div>
<table class="plain">
    <thead>
        <tr><th>услуга</th><th>описание</th><th>от, ₽</th><th>время</th></tr>
    </thead>
    <tbody>
    <?php foreach ($services as $s): ?>
        <tr>
            <td><?= h($s['name']) ?></td>
            <td><?= h($s['description']) ?></td>
            <td><?= number_format((int)$s['price_from'], 0, '', ' ') ?></td>
            <td><?= h($s['duration']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="muted">стоимость зависит от размера, сложности, количества цветов и места на теле. Цена за сеанс обсуждается на консультации. Эскиз под заказ оплачивается отдельно и засчитывается при записи.</p>
<?php require __DIR__ . '/inc/footer.php'; ?>
