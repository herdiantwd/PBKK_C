<?php
namespace App\Models;
use CodeIgniter\Model;
use DomainException;
use Throwable;
class OrderModel extends Model
{
    protected $table = 'orders';
    protected $returnType = 'array';
    protected $allowedFields = ['reference','customer_name','email','phone','address','subtotal','shipping','total','created_at'];

    public function place(array $customer, array $quantities): string
    {
        if ($quantities === []) { throw new DomainException('Keranjang masih kosong.'); }
        $db = $this->db;
        $db->transBegin();
        try {
            $items = []; $subtotal = 0;
            foreach ($quantities as $id => $quantity) {
                $product = $db->table('products')->where('id', $id)->get()->getRowArray();
                if (!$product || $quantity < 1 || $quantity > 99 || $quantity > (int)$product['stock']) {
                    throw new DomainException('Stok berubah. Periksa jumlah produk di keranjang.');
                }
                // Harga dihitung ulang dari database, tidak dipercaya dari form.
                $subtotal += (int)$product['price'] * $quantity;
                $items[] = ['product_id'=>$id,'name'=>$product['name'],'price'=>$product['price'],'quantity'=>$quantity];
                $db->table('products')->where('id', $id)->where('stock >=', $quantity)
                    ->set('stock', 'stock - ' . (int)$quantity, false)->update();
                if ($db->affectedRows() !== 1) { throw new DomainException('Stok tidak mencukupi. Silakan periksa keranjang.'); }
            }
            $shipping = $subtotal >= 300000 ? 0 : 15000;
            $reference = 'RK-' . strtoupper(bin2hex(random_bytes(8)));
            $db->table('orders')->insert($customer + [
                'reference'=>$reference,'subtotal'=>$subtotal,'shipping'=>$shipping,
                'total'=>$subtotal+$shipping,'created_at'=>date('Y-m-d H:i:s'),
            ]);
            $orderId = $db->insertID();
            foreach ($items as &$item) { $item['order_id'] = $orderId; }
            unset($item);
            $db->table('order_items')->insertBatch($items);
            if ($db->transStatus() === false) { throw new \RuntimeException('Transaksi database gagal.'); }
            $db->transCommit();
            return $reference;
        } catch (Throwable $error) {
            $db->transRollback();
            throw $error;
        }
    }
    public function receipt(string $reference): ?array
    {
        $order = $this->where('reference', $reference)->first();
        if (!$order) { return null; }
        $order['items'] = $this->db->table('order_items')->where('order_id', $order['id'])->get()->getResultArray();
        return $order;
    }
}
