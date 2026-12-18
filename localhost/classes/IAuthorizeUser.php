<?php

interface IAuthorizeUser {
    public function auth(string $login, string $password): bool;
}
