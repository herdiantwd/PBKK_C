# Kalkulator Desktop C# Windows Forms

## 1. Deskripsi Tugas

Aplikasi **CalculatorApp** adalah kalkulator desktop sederhana yang menerima angka dan operator aritmatika melalui tombol. Pengguna dapat melakukan penjumlahan, pengurangan, perkalian, pembagian, operasi desimal, menghapus input dengan tombol `C`, serta melihat pesan error ketika mencoba membagi dengan nol.

Teknologi yang digunakan adalah **C#**, **Windows Forms**, dan **.NET 8**. Aplikasi tidak memakai database, koneksi internet, atau dependency eksternal. Cakupan mengikuti langkah wajib pada PDF; fitur tantangan seperti persen, backspace, riwayat, dan scientific calculator belum termasuk.

### Fungsi Windows Forms dalam Tugas Ini

Windows Forms menyediakan `Form`, `TextBox`, `Label`, dan `Button` untuk membangun antarmuka desktop. Event `Click` menghubungkan interaksi tombol dengan method C# yang mengubah display atau menjalankan perhitungan. Logika menyimpan operand, memilih operator melalui `switch`, memvalidasi pembagian dengan nol, dan mereset kalkulator ditulis khusus untuk aplikasi ini.

## 2. Direktori Tugas

Lokasi tugas dari root repositori adalah **`2. Kalkulator/`**. Kode aplikasi berada di folder **`CalculatorApp/`**. Path kode pada penjelasan berikut relatif terhadap folder aplikasi tersebut.

```text
2. Kalkulator/
├── README.md
├── screenshots/
└── CalculatorApp/
    ├── CalculatorApp.csproj
    ├── CalculatorApp.sln
    ├── .gitignore
    ├── Form1.cs
    ├── Form1.Designer.cs
    └── Program.cs
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| `CalculatorApp.csproj` | Konfigurasi project Windows Forms untuk .NET 8. |
| `Program.cs` | Entry point yang menjalankan `Form1`. |
| `Form1.Designer.cs` | Deklarasi dan tata letak kontrol form. |
| `Form1.cs` | State kalkulator dan event handler perhitungan. |
| `screenshots/` | Tempat screenshot hasil aplikasi desktop. |
| `Hand_on_Lab_Kalkulator_CSharp_WinForms 1.pdf` | Panduan praktikum yang menjadi acuan. |

### Kebutuhan dan Cara Menjalankan

Kebutuhan aplikasi:

- Windows;
- .NET 8 SDK atau Visual Studio yang mendukung .NET 8 dan Windows Forms;
- Visual Studio workload **.NET desktop development** jika menggunakan Visual Studio.

Tidak ada database atau dependency eksternal. Dari PowerShell, buka direktori root repositori lalu jalankan:

```powershell
cd "2. Kalkulator/CalculatorApp"
dotnet build
dotnet run
```

Alternatifnya, buka `CalculatorApp.sln` di Visual Studio lalu tekan `F5`. Hentikan aplikasi dengan menutup jendela kalkulator atau `Shift+F5` dari Visual Studio. Saat dijalankan ulang, state kalkulator kembali ke display `0` karena aplikasi bersifat lokal dan tidak menyimpan data.

### Penerapan Event dan Perhitungan

Alur penjumlahan adalah: pengguna menekan tombol angka → `NumberButton_Click` menyusun angka pada display → pengguna menekan operator → `OperatorButton_Click` menyimpan `firstNumber` dan `operation` → pengguna memasukkan angka kedua → `btnEquals_Click` menghitung dengan `switch` → hasil ditampilkan pada display.

Handler angka dipakai bersama oleh semua tombol angka pada [Form1.Designer.cs](CalculatorApp/Form1.Designer.cs):

```csharp
button.Click += NumberButton_Click;
```

Potongan handler pada [Form1.cs](CalculatorApp/Form1.cs) berikut disederhanakan dari implementasi aktual:

```csharp
private void NumberButton_Click(object? sender, EventArgs e)
{
    if (sender is not Button button)
    {
        return;
    }

    txtDisplay.Text = txtDisplay.Text == "0"
        ? button.Text
        : txtDisplay.Text + button.Text;
}
```

Ketika tombol `=` ditekan, nilai kedua dibaca dengan `double.TryParse`, lalu operator diproses memakai `switch`. Kasus pembagian dengan nol melempar `DivideByZeroException` dan ditampilkan melalui `MessageBox`, sehingga aplikasi tetap berjalan tanpa crash.

## 3. Fitur-Fitur yang Dibuat

### Input Angka

Tombol `0` sampai `9` memakai satu event handler bersama. Jika display masih `0`, angka baru menggantikan nilai tersebut; jika tidak, angka ditambahkan di belakang nilai yang sedang tampil.

### Operator Aritmatika

Tersedia operator `+`, `−`, `×`, dan `÷`. Saat operator dipilih, angka pertama disimpan, operator dicatat, lalu display dikosongkan untuk menerima angka kedua.

### Hasil dan Validasi

Tombol `=` menghitung operasi menggunakan angka pertama, angka kedua, dan operator yang tersimpan. Input angka yang tidak valid dan pembagian dengan nol ditangani dengan pesan error.

### Desimal dan Clear

Tombol `.` menambahkan satu titik desimal jika display belum memiliki titik. Tombol `C` mengembalikan semua variabel ke nilai awal dan display ke `0`.

### Pemeriksaan Skenario

Pemeriksaan kode dilakukan dengan `dotnet build`. Skenario manual sesuai PDF yang perlu dicoba pada Windows Forms adalah:

| Skenario | Input | Hasil yang diharapkan |
| --- | --- | --- |
| Penjumlahan | `10 + 20 =` | `30` |
| Pengurangan | `30 − 12 =` | `18` |
| Perkalian | `6 × 7 =` | `42` |
| Pembagian | `100 ÷ 4 =` | `25` |
| Desimal | `2.5 × 4 =` | `10` |
| Bagi nol | `10 ÷ 0 =` | Pesan error |
| Clear | Tekan `C` | Display `0` |

## 4. Snapshot / Screenshot Halaman

### Tampilan Utama CalculatorApp

Menampilkan form kalkulator ketika pertama kali dibuka, dengan display bernilai `0` dan seluruh tombol terlihat.

![1](screenshots/1.png)

### Hasil Penjumlahan

Menampilkan contoh perhitungan `10 + 20 =` dengan hasil `30` pada display.

![2](screenshots/2.png)

### Operasi Desimal

Menampilkan contoh perhitungan `2.5 × 4 =` dengan hasil `10` pada display.

![3](screenshots/3.png)

### Validasi Pembagian dengan Nol

Menampilkan pesan error ketika pengguna mencoba menjalankan `10 ÷ 0 =`.

![4](screenshots/4.png)

