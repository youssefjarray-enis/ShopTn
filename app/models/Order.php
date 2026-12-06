<?php
class Order
{
    /** Crée la commande + lignes dans une transaction et décrémente le stock de façon atomique. */
    public static function create(int $userId, array $lines): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $total = array_sum(array_map(fn($l) => $l['prix_final'] * $l['quantite'], $lines));
            Database::q('INSERT INTO orders (user_id, statut, total, date_commande) VALUES (?,?,?,?)',
                [$userId, 'en_attente', $total, date('Y-m-d H:i:s')]);
            $oid = (int)$pdo->lastInsertId();
            foreach ($lines as $l) {
                $st = Database::q('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ? AND disponible = 1',
                    [$l['quantite'], $l['id'], $l['quantite']]);
                if ($st->rowCount() !== 1) throw new RuntimeException('Stock insuffisant pour « ' . $l['designation'] . ' ».');
                Database::q('INSERT INTO order_items (order_id, product_id, designation, quantite, prix_unitaire) VALUES (?,?,?,?,?)',
                    [$oid, $l['id'], $l['designation'], $l['quantite'], $l['prix_final']]);
            }
            $pdo->commit();
            return $oid;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function forUser(int $uid): array
    {
        return Database::q('SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC', [$uid])->fetchAll();
    }

    public static function all(?string $statut = null): array
    {
        $sql = 'SELECT o.*, u.nom AS client, u.email FROM orders o JOIN users u ON u.id = o.user_id';
        $p = [];
        if ($statut) { $sql .= ' WHERE o.statut = ?'; $p[] = $statut; }
        return Database::q($sql . ' ORDER BY o.id DESC', $p)->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $o = Database::q('SELECT o.*, u.nom AS client, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?', [$id])->fetch();
        if (!$o) return null;
        $o['items'] = Database::q('SELECT * FROM order_items WHERE order_id = ?', [$id])->fetchAll();
        return $o;
    }

    public static function validate(int $id, string $dateLivraison): void
    {
        Database::q("UPDATE orders SET statut='validee', date_livraison=? WHERE id=? AND statut='en_attente'", [$dateLivraison, $id]);
    }

    public static function cancel(int $id): void
    {
        $pdo = Database::pdo(); $pdo->beginTransaction();
        $o = self::find($id);
        if ($o && $o['statut'] === 'en_attente') {
            foreach ($o['items'] as $it) Database::q('UPDATE products SET stock = stock + ? WHERE id = ?', [$it['quantite'], $it['product_id']]);
            Database::q("UPDATE orders SET statut='annulee' WHERE id=?", [$id]);
        }
        $pdo->commit();
    }
}
