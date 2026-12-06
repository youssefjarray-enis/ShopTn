<?php
class AdminOrderController extends Controller
{
    public function __construct() { $this->requireRole('admin'); }

    public function index(): void
    {
        $s = $_GET['statut'] ?? '';
        $s = in_array($s, ['en_attente', 'validee', 'annulee'], true) ? $s : null;
        $this->view('admin/orders/index', ['title' => 'Commandes', 'orders' => Order::all($s), 'statut' => $s], 'admin');
    }

    public function show(): void
    {
        $o = Order::find((int)($_GET['id'] ?? 0));
        if (!$o) $this->redirect('admin-orders/index');
        $this->view('admin/orders/show', ['title' => 'Commande #' . $o['id'], 'o' => $o], 'admin');
    }

    /** Validation par l'administrateur => e-mail de confirmation + date de livraison au client. */
    public function validate(): void
    {
        $this->checkCsrf();
        $id = (int)($_POST['id'] ?? 0);
        $date = $_POST['date_livraison'] ?? '';
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        $o = Order::find($id);
        if (!$o || $o['statut'] !== 'en_attente' || !$dt || $dt->format('Y-m-d') !== $date) {
            flash('danger', 'Validation impossible (commande ou date invalide).');
            $this->redirect('admin-orders/index');
        }
        Order::validate($id, $date);
        $lines = implode("\n", array_map(fn($i) => sprintf('- %s x%d : %s', $i['designation'], $i['quantite'], money($i['quantite'] * $i['prix_unitaire'])), $o['items']));
        $body = "Bonjour {$o['client']},\n\nVotre commande n°{$id} a été validée.\n\n$lines\n\nTotal : " . money($o['total'])
              . "\nDate de livraison prévue : " . (new DateTime($date))->format('d/m/Y') . "\n\nMerci pour votre confiance,\n" . config('site_name');
        $sent = Mailer::send($o['email'], 'Commande n°' . $id . ' validée', $body);
        flash($sent ? 'success' : 'warning', $sent ? 'Commande validée, e-mail envoyé au client.' : 'Commande validée (e-mail non envoyé : voir storage/mail.log).');
        $this->redirect('admin-orders/show', ['id' => $id]);
    }

    public function cancel(): void
    {
        $this->checkCsrf();
        Order::cancel((int)($_POST['id'] ?? 0));
        flash('info', 'Commande annulée, stock restitué.');
        $this->redirect('admin-orders/index');
    }
}
