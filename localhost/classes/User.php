<?php

class User extends UserAbstract {
    public string $name;
    public string $login;
    public string $password;

    public static int $userCount = 0;

    public function __construct(string $name, string $login, string $password) {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;
        
        if (static::class === self::class) {
            self::$userCount++;
        }
    }

    public function showInfo() {
        echo "Привет, меня зовут {$this->name}, а мой логин {$this->login} <br>";
    }

    public function __destruct() {
        echo "Пользователь {$this->login} удален <br>";
    }
}
