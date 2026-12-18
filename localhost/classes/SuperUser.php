<?php

class SuperUser extends User implements ISuperUser, IAuthorizeUser {
    public string $role;

    public static int $superUserCount = 0;

    public function __construct(string $name, string $login, string $password, string $role) {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        
        self::$superUserCount++;
    }

    public function showInfo() {
        parent::showInfo();
        echo "Роль: {$this->role} <br>";
    }

    public function getInfo(): array {
        return get_object_vars($this);
    }

    public function auth(string $login, string $password): bool {
        return $this->login === $login && $this->password === $password;
    }
}
