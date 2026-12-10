<?php
namespace App\Libraries;
use App\Models\ProductModel;
class Cart
{
    public function quantities(): array { return session()->get('cart') ?? []; }
    public function set(int $id, int $quantity): void
    {
        $cart = $this->quantities();
        if ($quantity === 0) { unset($cart[$id]); } else { $cart[$id] = $quantity; }
        session()->set('cart', $cart);
    }
    public function summary(): array
    {
        $items = []; $subtotal = 0; $count = 0;
        $model = new ProductModel();
        foreach ($this->quantities() as $id => $quantity) {
            $product = $model->find($id);
            if (!$product) { continue; }
            $product['quantity'] = $quantity;
            $product['line_total'] = (int)$product['price'] * $quantity;
            $items[] = $product;
            $subtotal += $product['line_total']; $count += $quantity;
        }
        $shipping = $subtotal === 0 || $subtotal >= 300000 ? 0 : 15000;
        return compact('items','subtotal','shipping','count') + ['total' => $subtotal + $shipping];
    }
}
