<?php
require __DIR__ . '/inc/db.php';
$pageTitle = BRAND . ' — запись';
require __DIR__ . '/inc/header.php';

$done = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $idea  = trim($_POST['idea'] ?? '');
    $zone  = trim($_POST['body_zone'] ?? '');
    $size  = trim($_POST['size'] ?? '');
    $consent = isset($_POST['consent']);

    if ($name === '' || $phone === '' || $idea === '') {
        $error = 'заполните имя, телефон и описание идеи';
    } elseif (!$consent) {
        $error = 'нужно согласие на обработку персональных данных';
    } else {
        $ref = save_image('reference', __DIR__ . '/uploads/refs');
        $st = db()->prepare("INSERT INTO bookings (name, phone, idea, body_zone, size, reference_image) VALUES (?,?,?,?,?,?)");
        $st->execute([$name, $phone, $idea, $zone, $size, $ref]);
        $done = true;
    }
}
?>
<h1>запись</h1>

<?php if ($done): ?>
    <p>заявка отправлена. мастер свяжется с вами по телефону.</p>
<?php else: ?>
<form method="post" enctype="multipart/form-data" class="form">
    <?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
    <label>имя <input type="text" name="name" required></label>
    <label>телефон <input type="tel" name="phone" required></label>
    <label>описание идеи <textarea name="idea" rows="5" required></textarea></label>
    <label>место на теле <input type="text" name="body_zone"></label>
    <label>размер (см) <input type="text" name="size"></label>
    <label>референс <input type="file" name="reference" accept="image/*"></label>
    <label class="check"><input type="checkbox" name="consent" required> согласен на обработку персональных данных</label>
    <button type="submit">отправить заявку</button>
</form>
<p class="muted">предоплата вносится для подтверждения записи. перенос возможен не позднее чем за 48 часов.</p>
<?php endif; ?>

<?php require __DIR__ . '/inc/footer.php'; ?>
