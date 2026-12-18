<?php

spl_autoload_register(function ($className) {
    $file = __DIR__ . '/classes/' . $className . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

$user1 = new User("Влад", "vlad333", "secret_password_666");
$user2 = new User("Мария", "masha99", "qwerty12345");
$user3 = new User("Иван", "ivan_admin", "admin_pass");

$user = new SuperUser("Администратор", "superadmin", "root666", "Главный модератор");

$user->showInfo();
$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

echo "<br>";

echo "<pre>";
print_r($user->getInfo());
echo "</pre>";

echo "верная авторизация: ";
var_dump($user->auth("superadmin", "root666"));
echo "<br>неверная авторизация: ";
var_dump($user->auth("superadmin", "12345"));

echo "<br>";

echo "Всего обычных пользователей: " . User::$userCount . "<br>";
echo "Всего суперпользователей: " . SuperUser::$superUserCount . "<br>";

echo "<br>";?>
