<?php
class Category
{
    public static function all(): array
    {
        return Database::q('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS nb
                            FROM categories c ORDER BY c.nom')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        return Database::q('SELECT * FROM categories WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function save(array $d, ?int $id = null): void
    {
        $p = [$d['code'], $d['nom'], $d['description']];
        if ($id) Database::q('UPDATE categories SET code=?, nom=?, description=? WHERE id=?', [...$p, $id]);
        else     Database::q('INSERT INTO categories (code, nom, description) VALUES (?,?,?)', $p);
    }

    public static function delete(int $id): void
    {
        Database::q('DELETE FROM categories WHERE id = ?', [$id]);
    }
}
