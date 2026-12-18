<?php
/* Основные настройки */
const DB_HOST = 'MySQL-8.4';
const DB_LOGIN = 'root';
const DB_PASSWORD = '';
const DB_NAME = 'gbook';

$link = mysqli_connect(DB_HOST, DB_LOGIN, DB_PASSWORD, DB_NAME);
mysqli_set_charset($link, 'utf8mb4');

/* Сохранение записи в БД */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = trim(strip_tags($_POST['name'] ?? ''));
    $email = trim(strip_tags($_POST['email'] ?? ''));
    $msg   = trim(strip_tags($_POST['msg'] ?? ''));

    $sql = "INSERT INTO msgs (name, email, msg) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($link, $sql);
    
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $msg);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    exit('<script>location.href="' . $_SERVER['REQUEST_URI'] . '";</script>');
}

/* Удаление записи из БД */
if (!empty($_GET['del'])) {
    $del = abs((int)$_GET['del']);

    $sql = "DELETE FROM msgs WHERE id = ?";
    $stmt = mysqli_prepare($link, $sql);
    
    mysqli_stmt_bind_param($stmt, 'i', $del);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    exit('<script>location.href="index.php?id=gbook";</script>');
}
?>

<h3>Оставьте запись в нашей Гостевой книге</h3>

<form method="post" action="<?= $_SERVER['REQUEST_URI'] ?>">
    Имя: <br><input type="text" name="name"><br>
    Email: <br><input type="text" name="email"><br>
    Сообщение: <br><textarea name="msg"></textarea><br><br>
    <input type="submit" value="Отправить!">
</form>

<?php
/* Вывод записей из БД */
$sql = 'SELECT id, name, email, msg, UNIX_TIMESTAMP(datetime) as dt FROM msgs ORDER BY id DESC';
$result = mysqli_query($link, $sql);
mysqli_close($link);

echo '<p>Всего записей в гостевой книге: ' . mysqli_num_rows($result) . '</p>';

while ($row = mysqli_fetch_assoc($result)) {
    $dt = date('d-m-Y в H:i', $row['dt']);
    $msg = nl2br($row['msg']);
    echo <<<HTML
    <p>
        <a href="mailto:{$row['email']}">{$row['name']}</a> {$dt}
        написал<br>{$msg}
    </p>
    <p align="right">
        <a href="index.php?id=gbook&del={$row['id']}">Удалить</a>
    </p>
HTML;
}
