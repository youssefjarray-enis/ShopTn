<?php
class OrderController extends Controller
{
    public function mine(): void
    {
        $this->requireRole('client');
        $this->view('order/mine', ['title' => 'Mes commandes', 'orders' => Order::forUser($this->user()['id'])]);
    }
}
