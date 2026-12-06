<?php
class Product
{
    private const SELECT = 'SELECT p.*, c.nom AS category,
        CASE WHEN p.promo = 1 AND p.prix_promo IS NOT NULL THEN p.prix_promo ELSE p.prix END AS prix_final
        FROM products p JOIN categories c ON c.id = p.category_id';

    /** Ajoute les champs calculés exposés par l'API JSON. */
    public static function decorate(array $p): array
    {
        $p['id'] = (int)$p['id'];
        $p['stock'] = (int)$p['stock'];
        $p['prix'] = (float)$p['prix'];
        $p['prix_final'] = (float)$p['prix_final'];
        $p['promo'] = (bool)$p['promo'] && $p['prix_final'] < $p['prix'];
        $p['available'] = (bool)$p['disponible'] && $p['stock'] > 0;
        $p['discount'] = $p['promo'] ? (int)round(100 - 100 * $p['prix_final'] / $p['prix']) : 0;
        $p['photo_url'] = $p['photo'] ? 'public/uploads/' . $p['photo'] : 'public/img/placeholder.svg';
        unset($p['photo']);
        return $p;
    }

    public static function find(int $id): ?array
    {
        $p = Database::q(self::SELECT . ' WHERE p.id = ?', [$id])->fetch();
        return $p ? self::decorate($p) : null;
    }

    /** Version brute (non décorée) pour le formulaire d'édition. */
    public static function raw(int $id): ?array
    {
        return Database::q('SELECT * FROM products WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function search(array $f, int $page = 1, int $per = 8): array
    {
        $w = []; $p = [];
        if (!empty($f['category'])) { $w[] = 'p.category_id = ?'; $p[] = (int)$f['category']; }
        if (!empty($f['q'])) {
            $w[] = '(p.designation LIKE ? OR p.reference LIKE ? OR p.description LIKE ?)';
            $like = '%' . $f['q'] . '%'; array_push($p, $like, $like, $like);
        }
        if (!empty($f['promo'])) $w[] = 'p.promo = 1 AND p.prix_promo IS NOT NULL';
        if (!empty($f['dispo'])) $w[] = 'p.disponible = 1 AND p.stock > 0';
        $where = $w ? ' WHERE ' . implode(' AND ', $w) : '';
        $order = match ($f['sort'] ?? '') {
            'prix_asc'  => 'prix_final ASC',
            'prix_desc' => 'prix_final DESC',
            default     => 'p.id DESC',
        };
        $total = (int)Database::q("SELECT COUNT(*) FROM products p $where", $p)->fetchColumn();
        $per = max(1, min(48, $per)); $pages = max(1, (int)ceil($total / $per));
        $page = max(1, min($page, $pages)); $off = ($page - 1) * $per;
        $rows = Database::q(self::SELECT . "$where ORDER BY $order LIMIT $per OFFSET $off", $p)->fetchAll();
        return ['items' => array_map([self::class, 'decorate'], $rows), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    public static function byIds(array $ids): array
    {
        if (!$ids) return [];
        $in = implode(',', array_fill(0, count($ids), '?'));
        $rows = Database::q(self::SELECT . " WHERE p.id IN ($in)", array_values($ids))->fetchAll();
        $out = [];
        foreach ($rows as $r) $out[(int)$r['id']] = self::decorate($r);
        return $out;
    }

    public static function related(int $categoryId, int $exceptId, int $n = 4): array
    {
        $rows = Database::q(self::SELECT . " WHERE p.category_id = ? AND p.id <> ? ORDER BY p.id DESC LIMIT $n",
            [$categoryId, $exceptId])->fetchAll();
        return array_map([self::class, 'decorate'], $rows);
    }

    public static function adminList(): array
    {
        return Database::q('SELECT p.*, c.nom AS category FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.id DESC')->fetchAll();
    }

    public static function save(array $d, ?int $id = null): void
    {
        $cols = ['reference', 'designation', 'description', 'category_id', 'prix', 'prix_promo', 'stock', 'promo', 'disponible', 'photo'];
        $vals = array_map(fn($c) => $d[$c] ?? null, $cols);
        if ($id) {
            Database::q('UPDATE products SET ' . implode('=?, ', $cols) . '=? WHERE id=?', [...$vals, $id]);
        } else {
            Database::q('INSERT INTO products (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', $vals);
        }
    }

    public static function delete(int $id): void
    {
        Database::q('DELETE FROM products WHERE id = ?', [$id]);
    }

    public static function stats(): array
    {
        return [
            'products'   => (int)Database::q('SELECT COUNT(*) FROM products')->fetchColumn(),
            'categories' => (int)Database::q('SELECT COUNT(*) FROM categories')->fetchColumn(),
            'clients'    => (int)Database::q("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn(),
            'pending'    => (int)Database::q("SELECT COUNT(*) FROM orders WHERE statut='en_attente'")->fetchColumn(),
            'low_stock'  => (int)Database::q('SELECT COUNT(*) FROM products WHERE stock <= 5')->fetchColumn(),
        ];
    }
}
