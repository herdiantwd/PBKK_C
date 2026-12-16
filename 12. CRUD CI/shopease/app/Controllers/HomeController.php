<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class HomeController extends BaseController
{
    // Data presentasi sementara. Model dan database dibahas pada tahap berikutnya.
    private const CATEGORIES = [
        'elektronik' => 'Elektronik', 'alat-tulis' => 'Alat Tulis',
        'lifestyle' => 'Lifestyle', 'dekorasi' => 'Dekorasi',
    ];

    private const PRODUCTS = [
        ['name' => 'Keyboard Mekanikal', 'category' => 'elektronik', 'price' => 459000, 'image' => 'keyboard.svg', 'label' => 'Pilihan favorit'],
        ['name' => 'Lampu Meja Arc', 'category' => 'dekorasi', 'price' => 189000, 'image' => 'lamp.svg', 'label' => ''],
        ['name' => 'Daily Notes A5', 'category' => 'alat-tulis', 'price' => 59000, 'image' => 'notebook.svg', 'label' => ''],
        ['name' => 'Tumbler Everyday', 'category' => 'lifestyle', 'price' => 129000, 'image' => 'tumbler.svg', 'label' => 'Baru di koleksi'],
        ['name' => 'Headphone Studio Lite', 'category' => 'elektronik', 'price' => 329000, 'image' => 'headphone.svg', 'label' => ''],
        ['name' => 'Pot Mini Terakota', 'category' => 'dekorasi', 'price' => 69000, 'image' => 'plant.svg', 'label' => ''],
    ];

    public function index(): string
    {
        return $this->landing();
    }

    public function category(string $slug): string
    {
        if (!isset(self::CATEGORIES[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->landing($slug);
    }

    private function landing(string $activeCategory = ''): string
    {
        $input = $this->request->getGet('q');
        $keyword = is_string($input) ? mb_substr(trim($input), 0, 100) : '';
        $products = array_values(array_filter(self::PRODUCTS, static function (array $product) use ($activeCategory, $keyword): bool {
            return ($activeCategory === '' || $product['category'] === $activeCategory)
                && ($keyword === '' || mb_stripos($product['name'], $keyword) !== false);
        }));
        return view('pages/home', [
            'title' => $activeCategory === '' ? 'Pilihan baik untuk harimu' : self::CATEGORIES[$activeCategory],
            'nav' => 'home', 'categories' => self::CATEGORIES, 'products' => $products,
            'activeCategory' => $activeCategory, 'keyword' => $keyword,
        ]);
    }
}
