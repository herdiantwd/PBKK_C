# WPF Student Management System

## 1. Deskripsi Tugas


Aplikasi **Student Management System** digunakan untuk mengelola data mahasiswa melalui antarmuka desktop WPF. Pengguna dapat menambahkan data NIM, nama, jurusan, gender, dan email; memilih baris pada tabel untuk mengubah atau menghapusnya; mencari berdasarkan NIM, nama, atau jurusan; serta melihat statistik data mahasiswa.

Teknologi yang digunakan adalah **C#**, **.NET 8 WPF**, **XAML**, pola arsitektur **MVVM**, **ADO.NET**, `Microsoft.Data.SqlClient`, dan **SQL Server LocalDB**. Database bersifat lokal dan tidak ada data pribadi yang disertakan. Data contoh tersedia sebagai script SQL.

### Fungsi WPF dan MVVM dalam Tugas Ini

WPF menyediakan rich UI melalui XAML, data binding, `DataGrid`, `ComboBox`, dan `Command`. ViewModel menyimpan state form, koleksi mahasiswa, statistik, pencarian, dan aksi CRUD. Model merepresentasikan data mahasiswa, sedangkan repository mengisolasi query ADO.NET ke SQL Server. Pemisahan ini membuat kode tampilan tidak menangani koneksi database secara langsung.

## 2. Direktori Tugas

Lokasi tugas dari root repositori adalah **`3. WPF Student Management/`**. Path kode pada penjelasan berikut relatif terhadap folder aplikasi **`StudentManager/`**.

```text
3. WPF Student Management/
├── README.md
├── screenshots/
├── Studi_Kasus_WPF_Student_Management_MVVM.pdf
└── StudentManager/
    ├── StudentManager.csproj
    ├── StudentManager.sln
    ├── .gitignore
    ├── App.xaml
    ├── App.xaml.cs
    ├── MainWindow.xaml
    ├── MainWindow.xaml.cs
    ├── Models/Student.cs
    ├── ViewModels/RelayCommand.cs
    ├── ViewModels/StudentViewModel.cs
    ├── Data/StudentRepository.cs
    └── Database/StudentDB.sql
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| `StudentManager/MainWindow.xaml` | Tampilan dashboard, form input, statistik, pencarian, dan DataGrid. |
| `StudentManager/Models/Student.cs` | Model data mahasiswa dengan notifikasi perubahan properti. |
| `StudentManager/ViewModels/StudentViewModel.cs` | State UI, binding, command CRUD, pencarian, dan statistik. |
| `StudentManager/ViewModels/RelayCommand.cs` | Implementasi `ICommand` untuk menghubungkan tombol dengan ViewModel. |
| `StudentManager/Data/StudentRepository.cs` | Query ADO.NET untuk membaca, menambah, mengubah, menghapus, dan mencari mahasiswa. |
| `StudentManager/Database/StudentDB.sql` | Script membuat database, tabel, dan empat data contoh. |
| `StudentManager/MainWindow.xaml.cs` | Inisialisasi `DataContext`; tidak berisi logika CRUD. |
| `screenshots/` | Tempat screenshot desktop aplikasi yang benar-benar dijalankan. |

### Kebutuhan dan Cara Menjalankan

Kebutuhan aplikasi:

- Windows;
- .NET 8 SDK atau Visual Studio dengan workload **.NET desktop development**;
- SQL Server LocalDB, biasanya tersedia melalui Visual Studio Installer;
- akses NuGet untuk mengunduh `Microsoft.Data.SqlClient` saat restore pertama.

Database diperlukan untuk fitur CRUD. Jalankan seluruh isi `StudentManager/Database/StudentDB.sql` melalui SQL Server Management Studio, `sqlcmd`, atau database tool Visual Studio. Script membuat database `StudentDB`, tabel `Students`, dan data contoh; menjalankannya ulang akan menghapus lalu membuat ulang tabel sehingga data lama terhapus.

Dari PowerShell pada root repositori, jalankan:

```powershell
cd "3. WPF Student Management/StudentManager"
dotnet restore
dotnet build
dotnet run
```

Alternatifnya, buka `StudentManager.sln` di Visual Studio dan tekan `F5`. Aplikasi menggunakan connection string LocalDB berikut pada repository:

```text
Server=(localdb)\MSSQLLocalDB;Database=StudentDB;Trusted_Connection=True;TrustServerCertificate=True;
```

Jika LocalDB atau database belum tersedia, aplikasi tetap terbuka tetapi tabel kosong dan panel status menampilkan pesan koneksi. Setelah database dibuat, tekan tombol **Muat Ulang** atau jalankan ulang aplikasi. Tutup aplikasi dengan menutup jendela atau `Shift+F5` dari Visual Studio.

### Penerapan MVVM, Binding, dan Database

Alur membaca data adalah: `MainWindow` menetapkan `StudentViewModel` sebagai `DataContext` → ViewModel memanggil `StudentRepository.GetAll()` → repository menjalankan `SELECT` berparameter → hasil dimasukkan ke `ObservableCollection<Student>` → `DataGrid.ItemsSource` menampilkan data melalui binding.

Binding form pada [MainWindow.xaml](StudentManager/MainWindow.xaml) menghubungkan input ke objek yang dipilih:

```xml
<TextBox Text="{Binding SelectedStudent.NIM,
                 UpdateSourceTrigger=PropertyChanged}" />
```

Tombol tidak memanggil code-behind, tetapi memakai command ViewModel:

```xml
<Button Content="Simpan"
        Command="{Binding SaveCommand}" />
```

Pada [StudentViewModel.cs](StudentManager/ViewModels/StudentViewModel.cs), `Save()` menentukan operasi berdasarkan `Id`: `0` berarti `Insert`, sedangkan Id yang sudah ada berarti `Update`. [StudentRepository.cs](StudentManager/Data/StudentRepository.cs) menggunakan parameter SQL untuk nilai input sehingga data tidak digabungkan langsung ke string query.

Statistik `TotalStudents`, `TotalInformatika`, `TotalSistemInformasi`, `TotalLakiLaki`, dan `TotalPerempuan` dihitung dari koleksi yang sedang ditampilkan. Setelah CRUD atau pencarian, ViewModel memanggil `RefreshStatistics()` agar TextBlock pada panel informasi menerima nilai terbaru.

## 3. Fitur-Fitur yang Dibuat

### Input dan Simpan Mahasiswa

Form menerima NIM, nama, jurusan, gender, dan email. Tombol **Simpan** memvalidasi field wajib, kemudian menjalankan `INSERT` untuk data baru atau `UPDATE` jika baris yang dipilih sedang diedit. Pesan status menjelaskan hasil operasi atau kesalahan database.

### DataGrid dan Edit

Data mahasiswa ditampilkan dalam DataGrid dengan kolom Id, NIM, nama, jurusan, gender, dan email. Memilih baris mengisi form melalui binding; perubahan dapat disimpan menggunakan tombol yang sama.

### Hapus dan Reset

Tombol **Hapus** menghapus baris yang sedang dipilih setelah konfirmasi. Tombol **Reset** membuat objek form baru dan menghapus pilihan DataGrid.

### Pencarian

Input pencarian dan tombol **Cari** meneruskan kata kunci ke repository. Query mencocokkan sebagian teks pada kolom NIM, nama, atau jurusan. Jika input kosong, seluruh data dimuat kembali.

### Statistik

Panel informasi menampilkan jumlah total mahasiswa serta jumlah berdasarkan jurusan dan gender. Nilai berubah setelah data berhasil dimuat, ditambah, diperbarui, dihapus, atau difilter.

### Pemeriksaan Skenario

Pemeriksaan kode dilakukan dengan `dotnet build`. Skenario manual berikut perlu dijalankan setelah LocalDB dan database siap:

| Skenario | Hasil yang diharapkan |
| --- | --- |
| READ | Empat data contoh muncul pada DataGrid. |
| CREATE | Data baru tersimpan dan muncul pada tabel serta statistik. |
| UPDATE | Perubahan baris yang dipilih tersimpan. |
| DELETE | Baris terhapus dan statistik diperbarui. |
| SEARCH | Data terfilter berdasarkan NIM, nama, atau jurusan. |
| RESET | Form kembali kosong dan display siap untuk data baru. |

## 4. Snapshot / Screenshot Halaman

Screenshot perlu diambil setelah aplikasi dijalankan pada desktop Windows. Simpan seluruh gambar pada folder `screenshots/`, lalu ganti placeholder berikut dengan file gambar yang sesuai.

### Dashboard dan Data Awal

![alt text](screenshots/image.png)

### Form Input Mahasiswa

![alt text](screenshots/image-1.png)

### Panel Statistik

![alt text](screenshots/image-2.png)
### Hasil Pencarian

![alt text](screenshots/image-3.png)

### Edit atau Hapus Data

Menghapus data Rina Sari

![alt text](screenshots/image-4.png)

Menambah Data Asep

![alt text](screenshots/image-5.png)