<?php
session_start();
require __DIR__ . '/../inc/db.php';
$base = '../';
$pageTitle = 'админка';

if (isset($_POST['password']) && hash_equals(ADMIN_PASSWORD, $_POST['password'])) {
    $_SESSION['admin'] = true;
}
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (empty($_SESSION['admin'])) {
    require __DIR__ . '/../inc/header.php';
    ?>
    <h1>вход</h1>
    <form method="post" class="form">
        <label>пароль <input type="password" name="password" required></label>
        <button type="submit">войти</button>
    </form>
    <?php
    require __DIR__ . '/../inc/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add_work':
            $img = save_image('image', __DIR__ . '/../uploads/works');
            if ($img) {
                db()->prepare("INSERT INTO works (title, style, body_zone, image) VALUES (?,?,?,?)")
                    ->execute([trim($_POST['title']), trim($_POST['style']), trim($_POST['body_zone']), $img]);
            }
            break;
        case 'del_work':
            $st = db()->prepare("SELECT image FROM works WHERE id = ?");
            $st->execute([(int)$_POST['id']]);
            if ($file = $st->fetchColumn()) {
                @unlink(__DIR__ . '/../uploads/works/' . $file);
            }
            db()->prepare("DELETE FROM works WHERE id = ?")->execute([(int)$_POST['id']]);
            break;
        case 'booking_status':
            $allowed = ['new', 'discuss', 'booked', 'declined'];
            if (in_array($_POST['status'], $allowed, true)) {
                db()->prepare("UPDATE bookings SET status = ? WHERE id = ?")->execute([$_POST['status'], (int)$_POST['id']]);
            }
            break;
        case 'add_service':
            db()->prepare("INSERT INTO services (name, description, price_from, duration) VALUES (?,?,?,?)")
                ->execute([trim($_POST['name']), trim($_POST['description']), (int)$_POST['price_from'], trim($_POST['duration'])]);
            break;
        case 'del_service':
            db()->prepare("DELETE FROM services WHERE id = ?")->execute([(int)$_POST['id']]);
            break;
    }
    header('Location: index.php');
    exit;
}

require __DIR__ . '/../inc/header.php';
$works = db()->query("SELECT * FROM works ORDER BY created_at DESC")->fetchAll();
$bookings = db()->query("SELECT * FROM bookings ORDER BY created_at DESC")->fetchAll();
$services = db()->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();
$statuses = ['new' => 'новая', 'discuss' => 'обсуждаем', 'booked' => 'записан', 'declined' => 'отказ'];
?>
<p style="margin-bottom:18px"><a href="?logout=1">выйти</a></p>

<section class="admin-block">
    <h2>добавить работу</h2>
    <form method="post" enctype="multipart/form-data" class="form">
        <input type="hidden" name="action" value="add_work">
        <label>название <input type="text" name="title" required></label>
        <label>стиль <input type="text" name="style" placeholder="блэкворк, графика, линии"></label>
        <label>место на теле <input type="text" name="body_zone"></label>
        <label>фото <input type="file" name="image" accept="image/*" required></label>
        <button type="submit">загрузить</button>
    </form>
</section>

<section class="admin-block">
    <h2>работы</h2>
    <div class="admin-list">
        <?php foreach ($works as $w): ?>
            <div>
                <img src="../uploads/works/<?= h($w['image']) ?>" alt="">
                <?= h($w['title']) ?>
                <form method="post">
                    <input type="hidden" name="action" value="del_work">
                    <input type="hidden" name="id" value="<?= (int)$w['id'] ?>">
                    <button type="submit">удалить</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="admin-block">
    <h2>заявки</h2>
    <table class="plain">
        <thead><tr><th>дата</th><th>имя</th><th>телефон</th><th>идея</th><th>зона / размер</th><th>референс</th><th>статус</th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= h(substr($b['created_at'], 0, 16)) ?></td>
                <td><?= h($b['name']) ?></td>
                <td><?= h($b['phone']) ?></td>
                <td><?= h($b['idea']) ?></td>
                <td><?= h($b['body_zone']) ?> <?= h($b['size']) ?></td>
                <td><?php if ($b['reference_image']): ?><a href="../uploads/refs/<?= h($b['reference_image']) ?>" target="_blank">открыть</a><?php endif; ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="action" value="booking_status">
                        <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                        <select name="status" class="admin-select" onchange="this.form.submit()">
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>" <?= $b['status'] === $key ? 'selected' : '' ?>><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="admin-block">
    <h2>услуги</h2>
    <table class="plain">
        <tbody>
        <?php foreach ($services as $s): ?>
            <tr>
                <td><?= h($s['name']) ?></td>
                <td><?= h($s['price_from']) ?> ₽</td>
                <td><?= h($s['duration']) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="action" value="del_service">
                        <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                        <button type="submit">удалить</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <form method="post" class="form" style="margin-top:12px">
        <input type="hidden" name="action" value="add_service">
        <label>название <input type="text" name="name" required></label>
        <label>описание <input type="text" name="description"></label>
        <label>цена от, ₽ <input type="text" name="price_from" required></label>
        <label>время <input type="text" name="duration" placeholder="2 часа"></label>
        <button type="submit">добавить услугу</button>
    </form>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
