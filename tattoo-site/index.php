<?php
require __DIR__ . '/inc/db.php';
$pageTitle = BRAND . ' — работы';
require __DIR__ . '/inc/header.php';

$style = $_GET['style'] ?? '';
$styles = db()->query("SELECT DISTINCT style FROM works WHERE style <> '' ORDER BY style")->fetchAll(PDO::FETCH_COLUMN);

if ($style !== '') {
    $st = db()->prepare("SELECT * FROM works WHERE style = ? ORDER BY created_at DESC");
    $st->execute([$style]);
} else {
    $st = db()->query("SELECT * FROM works ORDER BY created_at DESC");
}
$works = $st->fetchAll();
?>
<section class="hero">
    <p class="hero-nick">@<?= h(MASTER_NICK) ?></p>
    <h1 class="hero-name"><?= h(MASTER_NAME) ?></h1>
    <p class="hero-quote">«<?= h(MASTER_QUOTE) ?>»</p>
    <p class="hero-meta"><?= h(STUDIO_NAME) ?> · <?= h(ADDRESS_SHORT) ?> · татуировка с <?= (int)MASTER_SINCE ?> года</p>
    <div class="hero-actions">
        <a class="btn" href="booking.php">записаться</a>
        <a class="btn ghost" href="about.php">о мастере</a>
    </div>
</section>

<div class="section-head">
    <h2>работы</h2>
    <span class="muted">блэкворк · графика · надписи</span>
</div>

<div class="filters">
    <a href="index.php" class="<?= $style === '' ? 'on' : '' ?>">все</a>
    <?php foreach ($styles as $s): ?>
        <a href="index.php?style=<?= urlencode($s) ?>" class="<?= $style === $s ? 'on' : '' ?>"><?= h($s) ?></a>
    <?php endforeach; ?>
</div>

<?php if (!$works): ?>
    <p class="muted">работ пока нет</p>
<?php endif; ?>

<div class="grid">
    <?php foreach ($works as $w): ?>
        <figure>
            <img src="uploads/works/<?= h($w['image']) ?>" data-full="uploads/works/<?= h($w['image']) ?>" alt="<?= h($w['title']) ?>" loading="lazy">
            <figcaption><?= h($w['title']) ?><?= $w['body_zone'] ? ' · ' . h($w['body_zone']) : '' ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/inc/footer.php'; ?>
