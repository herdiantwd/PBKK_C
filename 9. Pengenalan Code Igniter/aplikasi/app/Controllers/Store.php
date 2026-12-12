<?php
namespace App\Controllers;
use App\Libraries\Cart;
use App\Models\ProductModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DomainException;
class Store extends BaseController
{
    private function page(string $view, array $data = []): string
    {
        return view('store/' . $view, $data + ['cart'=>(new Cart())->summary()]);
    }
    public function index()
    {
        $keyword = trim((string)$this->request->getGet('q'));
        $category = (string)$this->request->getGet('kategori');
        $sort = (string)$this->request->getGet('urut');
        $categories = ['Elektronik','Alat Tulis','Lifestyle','Dekorasi'];
        $products = (new ProductModel())->catalog($keyword, $category, $sort);
        return $this->page('catalog', compact('products','keyword','category','sort','categories') + ['title'=>'Koleksi']);
    }
    public function detail(int $id)
    {
        $product = (new ProductModel())->find($id);
        if (!$product) { throw PageNotFoundException::forPageNotFound(); }
        return $this->page('detail', ['product'=>$product,'title'=>$product['name']]);
    }
    public function cart() { return $this->page('cart', ['title'=>'Keranjang']); }
    private function quantity(): ?int
    {
        $value = $this->request->getPost('quantity');
        if (!is_string($value) || !preg_match('/^[1-9][0-9]?$/D', $value)) { return null; }
        return (int)$value;
    }
    public function add(int $id)
    {
        $cart = new Cart(); $quantity = $this->quantity();
        $product = (new ProductModel())->find($id);
        if (!$product) { throw PageNotFoundException::forPageNotFound(); }
        $newQuantity = ($cart->quantities()[$id] ?? 0) + ($quantity ?? 0);
        if ($quantity === null || $newQuantity > 99 || $newQuantity > (int)$product['stock']) {
            return redirect()->to('/produk/' . $id)->with('error', 'Jumlah harus 1?99 dan tidak boleh melebihi stok.');
        }
        $cart->set($id, $newQuantity);
        return redirect()->to('/keranjang')->with('success', $product['name'] . ' ditambahkan ke keranjang.');
    }
    public function update(int $id)
    {
        $quantity = $this->quantity(); $cart = new Cart();
        $product = (new ProductModel())->find($id);
        if (!isset($cart->quantities()[$id]) || !$product || $quantity === null || $quantity > (int)$product['stock']) {
            return redirect()->to('/keranjang')->with('error', 'Jumlah tidak valid atau melebihi stok tersedia.');
        }
        $cart->set($id, $quantity);
        return redirect()->to('/keranjang')->with('success', 'Jumlah produk diperbarui.');
    }
    public function remove(int $id)
    {
        (new Cart())->set($id, 0);
        return redirect()->to('/keranjang')->with('success', 'Produk dihapus dari keranjang.');
    }
    public function checkout()
    {
        if ((new Cart())->summary()['count'] === 0) { return redirect()->to('/keranjang')->with('error','Tambahkan produk sebelum checkout.'); }
        if (!session()->has('checkout_token')) { session()->set('checkout_token', bin2hex(random_bytes(24))); }
        return $this->page('checkout', ['title'=>'Checkout']);
    }
    public function placeOrder()
    {
        $rules = [
            'customer_name'=>'required|min_length[3]|max_length[100]',
            'email'=>'required|valid_email|max_length[150]',
            'phone'=>'required|regex_match[/^[0-9+() -]{8,20}$/]',
            'address'=>'required|min_length[10]|max_length[500]',
        ];
        if (!$this->validateData($this->request->getPost(), $rules)) {
            return redirect()->to('/checkout')->withInput()->with('errors', $this->validator->getErrors());
        }
        $token = $this->request->getPost('checkout_token');
        if (!is_string($token) || !session()->has('checkout_token') || !hash_equals(session()->get('checkout_token'), $token)) {
            return redirect()->to('/keranjang')->with('error', 'Form checkout sudah diproses atau kedaluwarsa.');
        }
        try {
            $reference = (new OrderModel())->place($this->validator->getValidated(), (new Cart())->quantities());
        } catch (DomainException $error) {
            return redirect()->to('/keranjang')->with('error', $error->getMessage());
        } catch (\Throwable $error) {
            log_message('error', 'Checkout gagal: {error}', ['error'=>$error->getMessage()]);
            return redirect()->to('/checkout')->withInput()->with('error', 'Pesanan belum tersimpan. Silakan coba kembali.');
        }
        $receipts = session()->get('receipts') ?? [];
        $receipts[] = $reference;
        session()->set('receipts', $receipts);
        session()->remove(['cart','checkout_token']);
        return redirect()->to('/pesanan/' . $reference);
    }
    public function receipt(string $reference)
    {
        if (!in_array($reference, session()->get('receipts') ?? [], true)) { throw PageNotFoundException::forPageNotFound(); }
        $order = (new OrderModel())->receipt($reference);
        if (!$order) { throw PageNotFoundException::forPageNotFound(); }
        return $this->page('receipt', ['order'=>$order,'title'=>'Pesanan berhasil']);
    }
}
