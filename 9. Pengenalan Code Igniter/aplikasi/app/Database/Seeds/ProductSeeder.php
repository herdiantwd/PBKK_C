<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class ProductSeeder extends Seeder
{
    public function run()
    {
        // Aman dijalankan ulang: tidak mereset stok atau menghapus pesanan.
        if ($this->db->table('products')->countAllResults() > 0) {
            echo "Produk sudah tersedia; seeding dilewati.\n";
            return;
        }
        $this->db->table('products')->insertBatch([
            ['name'=>'Keyboard Mekanikal K68','category'=>'Elektronik','description'=>'Keyboard mekanikal ringkas dengan 68 tombol, koneksi USB-C, dan switch tactile. Nyaman untuk menulis kode maupun mengerjakan tugas. Termasuk kabel dan keycap puller.','price'=>459000,'stock'=>18,'image'=>'keyboard.svg','badge'=>'Favorit'],
            ['name'=>'Lampu Meja Arc','category'=>'Dekorasi','description'=>'Lampu meja dengan leher fleksibel dan cahaya hangat untuk menemani sesi belajar. Bodi metal berlapis matte, sakelar pada kabel, dan dudukan stabil.','price'=>189000,'stock'=>24,'image'=>'lamp.svg','badge'=>'Pilihan kami'],
            ['name'=>'Notebook Daily Notes','category'=>'Alat Tulis','description'=>'Buku catatan A5 dengan 160 halaman kertas bergaris 100 gsm. Sampul hijau dengan penjilidan yang dapat dibuka rata untuk mencatat ide sehari-hari.','price'=>59000,'stock'=>40,'image'=>'notebook.svg','badge'=>''],
            ['name'=>'Tumbler Everyday','category'=>'Lifestyle','description'=>'Tumbler stainless steel berkapasitas 500 ml dengan dinding ganda dan tutup ulir. Membantu menjaga suhu minuman selama belajar atau bekerja.','price'=>129000,'stock'=>30,'image'=>'tumbler.svg','badge'=>'Baru'],
            ['name'=>'Headphone Studio Lite','category'=>'Elektronik','description'=>'Headphone over-ear berkabel dengan bantalan empuk dan mikrofon inline. Koneksi jack 3,5 mm untuk menemani kelas daring dan menikmati musik.','price'=>329000,'stock'=>12,'image'=>'headphone.svg','badge'=>''],
            ['name'=>'Desk Mat Essential','category'=>'Lifestyle','description'=>'Alas meja berukuran 80 ? 40 cm dengan permukaan halus dan bagian bawah antiselip. Memberi ruang nyaman untuk keyboard, mouse, dan buku catatan.','price'=>99000,'stock'=>22,'image'=>'deskmat.svg','badge'=>''],
            ['name'=>'Pen Set Monochrome','category'=>'Alat Tulis','description'=>'Satu set tiga pulpen gel tinta hitam berujung 0,5 mm. Pegangan nyaman dan aliran tinta halus untuk catatan kuliah yang lebih rapi.','price'=>39000,'stock'=>35,'image'=>'pens.svg','badge'=>''],
            ['name'=>'Pot Mini Terakota','category'=>'Dekorasi','description'=>'Pot keramik mini dengan tanaman artifisial untuk menyegarkan sudut meja. Tidak perlu disiram, mudah dirawat, dan cocok sebagai hadiah kecil.','price'=>69000,'stock'=>0,'image'=>'plant.svg','badge'=>''],
        ]);
    }
}
