<?php
class User
{
    public static function findByEmail(string $email): ?array
    {
        return Database::q('SELECT * FROM users WHERE email = ?', [strtolower($email)])->fetch() ?: null;
    }

    public static function create(string $nom, string $email, string $password): int
    {
        Database::q('INSERT INTO users (nom, email, password, role) VALUES (?,?,?,?)',
            [$nom, strtolower($email), password_hash($password, PASSWORD_DEFAULT), 'client']);
        return (int)Database::pdo()->lastInsertId();
    }
}
