# SQL Server: Tabel Student Management

## 1. Deskripsi Tugas

Tugas ini merupakan penerapan SQL Server untuk studi kasus **Student Management**. Tujuannya adalah membuat database dan tabel mahasiswa yang dapat digunakan oleh aplikasi WPF Student Management pada [tugas 3](../3.%20WPF%20Student%20Management/README.md).

Aplikasi menyimpan data mahasiswa berupa NIM, nama, jurusan, gender, dan email. Data tersebut kemudian dibaca dan dikelola dari aplikasi desktop menggunakan ADO.NET dan `Microsoft.Data.SqlClient`. Cakupan tugas ini berfokus pada pembuatan database, tabel, serta data contoh; antarmuka CRUD tersedia pada aplikasi `StudentManager` di tugas 3.

Teknologi yang digunakan:

- SQL Server LocalDB melalui instance `(localdb)\MSSQLLocalDB`;
- SQL Server Management Studio, `sqlcmd`, atau database tool Visual Studio untuk menjalankan script;
- C# .NET 8 WPF pada aplikasi pemakai database;
- `Microsoft.Data.SqlClient` versi 6.1.3 pada aplikasi pemakai database.

Referensi praktikum yang sesuai adalah [Hands-On Lab Student Registration SQL Server](Hands_On_Lab_Student_Registration_SQL_Server-1.pdf). File `Hands_On_Lab_2_WPF_CSharp_ADONET_SQL_Server-2.pdf` tidak digunakan sebagai acuan utama karena fokus tugas ini adalah tabel pada studi kasus Student Management.

## 2. Direktori Tugas

Lokasi tugas dari root repositori adalah **`5. SQL Server/`**. Path pada bagian SQL relatif terhadap folder tugas ini, sedangkan path aplikasi relatif terhadap folder aplikasi pada tugas 3.

```text
5. SQL Server/
├── README.md
├── screenshots/
├── Hands_On_Lab_Student_Registration_SQL_Server-1.pdf
└── Hands_On_Lab_2_WPF_CSharp_ADONET_SQL_Server-2.pdf

3. WPF Student Management/StudentManager/
├── Database/StudentDB.sql
├── Data/StudentRepository.cs
├── Models/Student.cs
└── StudentManager.csproj
```

| Berkas / Folder | Kegunaan |
| --- | --- |
| `Hands_On_Lab_Student_Registration_SQL_Server-1.pdf` | Referensi praktikum yang sesuai dengan studi kasus registrasi mahasiswa. |
| `screenshots/` | Screenshot desktop aplikasi Student Management yang menggunakan tabel ini. |
| `../3. WPF Student Management/StudentManager/Database/StudentDB.sql` | Script aktual untuk membuat database, tabel, dan data contoh. |
| `../3. WPF Student Management/StudentManager/Data/StudentRepository.cs` | Akses database melalui ADO.NET: `SELECT`, `INSERT`, `UPDATE`, `DELETE`, dan pencarian. |
| `../3. WPF Student Management/StudentManager/StudentManager.csproj` | Mendefinisikan target .NET 8 WPF dan dependency `Microsoft.Data.SqlClient`. |

### Kebutuhan dan Cara Menjalankan

Kebutuhan untuk menyiapkan database:

- Windows;
- SQL Server LocalDB dengan instance `MSSQLLocalDB`;
- salah satu SQL client: SQL Server Management Studio, `sqlcmd`, atau Visual Studio;
- .NET 8 SDK dan workload **.NET desktop development** jika aplikasi WPF juga ingin dijalankan.

Dari root repositori, buka `StudentDB.sql` pada SQL client lalu jalankan seluruh isinya. Dengan `sqlcmd`, perintahnya dapat dijalankan dari PowerShell sebagai berikut:

```powershell
sqlcmd -S "(localdb)\MSSQLLocalDB" -E -i ".\3. WPF Student Management\StudentManager\Database\StudentDB.sql"
```

Script membuat database `StudentDB`, tabel `dbo.Students`, dan empat data contoh. Script juga menghapus tabel `Students` apabila sudah ada, sehingga menjalankannya ulang akan menghapus perubahan data sebelumnya dan mengembalikan data contoh.

Untuk menjalankan aplikasi pemakai database, pindah ke direktori aplikasi:

```powershell
cd ".\3. WPF Student Management\StudentManager"
dotnet restore
dotnet build
dotnet run
```

Aplikasi menggunakan connection string berikut pada [StudentRepository.cs](../3.%20WPF%20Student%20Management/StudentManager/Data/StudentRepository.cs):

```text
Server=(localdb)\MSSQLLocalDB;Database=StudentDB;Trusted_Connection=True;TrustServerCertificate=True;
```

Setelah aplikasi terbuka, empat data contoh seharusnya tampil pada DataGrid. Hentikan aplikasi dengan menutup jendela atau menekan `Ctrl+C` pada terminal yang menjalankan `dotnet run`.

### Penerapan Database pada Student Management

Struktur tabel dibuat pada [StudentDB.sql](../3.%20WPF%20Student%20Management/StudentManager/Database/StudentDB.sql). Cuplikan berikut disederhanakan dari script aktual:

```sql
CREATE TABLE dbo.Students
(
    Id INT IDENTITY(1, 1) PRIMARY KEY,
    NIM VARCHAR(20) NOT NULL,
    Nama VARCHAR(100) NOT NULL,
    Jurusan VARCHAR(100) NOT NULL,
    Gender VARCHAR(20) NOT NULL,
    Email VARCHAR(100) NULL
);
```

Alur penggunaan tabelnya adalah sebagai berikut:

1. `StudentDB.sql` membuat database dan tabel `Students`, kemudian mengisi empat data contoh.
2. Saat aplikasi dibuka, `StudentViewModel` memanggil `StudentRepository.GetAll()`.
3. `StudentRepository` menjalankan `SELECT` menggunakan koneksi LocalDB.
4. Hasil query dimasukkan ke `ObservableCollection<Student>` dan ditampilkan pada DataGrid.
5. Tombol Simpan, Hapus, dan Cari menjalankan operasi `INSERT`/`UPDATE`, `DELETE`, dan `SELECT ... LIKE` melalui query berparameter.

Cuplikan akses data berikut berasal dari [StudentRepository.cs](../3.%20WPF%20Student%20Management/StudentManager/Data/StudentRepository.cs) dan dipotong untuk menunjukkan hubungan antara aplikasi dan tabel:

```csharp
const string sql = """
    SELECT Id, NIM, Nama, Jurusan, Gender, Email
    FROM Students
    ORDER BY Id DESC;
    """;

using SqlConnection connection = new(ConnectionString);
using SqlCommand command = new(sql, connection);
connection.Open();
```

## 3. Fitur-Fitur yang Dibuat

### Database dan Tabel Mahasiswa

Database `StudentDB` dan tabel `dbo.Students` dibuat melalui script SQL. Kolom `Id` menjadi primary key auto-increment, sedangkan NIM, nama, jurusan, dan gender wajib diisi. Email bersifat opsional.

### Data Contoh

Script memasukkan empat mahasiswa contoh: dua mahasiswa jurusan Informatika dan dua mahasiswa jurusan Sistem Informasi, dengan pembagian gender dua laki-laki dan dua perempuan. Data ini dipakai untuk memverifikasi tampilan awal dan statistik aplikasi.

### Integrasi dengan Aplikasi WPF

Aplikasi `StudentManager` menggunakan tabel untuk:

- menampilkan seluruh mahasiswa;
- menambah data mahasiswa;
- memperbarui data berdasarkan `Id`;
- menghapus data berdasarkan `Id`;
- mencari berdasarkan NIM, nama, atau jurusan;
- menghitung statistik berdasarkan data yang sedang ditampilkan.

Operasi tersebut sudah menggunakan database lokal dan bukan data statis di dalam tampilan. Aplikasi menampilkan pesan status apabila database belum tersedia atau operasi SQL gagal.

Pemeriksaan yang dilakukan adalah `dotnet build` pada proyek WPF. Verifikasi CRUD secara penuh memerlukan SQL Server LocalDB aktif dan dilakukan melalui aplikasi pada tugas 3; screenshot yang disertakan menunjukkan tampilan desktop aplikasi tersebut.

## 4. Snapshot / Screenshot Halaman

Screenshot berikut berasal dari aplikasi WPF Student Management pada tugas 3 yang menggunakan database `StudentDB`. Gambar menampilkan kondisi desktop aplikasi dengan data contoh serta interaksi pengelolaan mahasiswa.

### Dashboard dan Data Awal

![Dashboard Student Management dengan data awal](screenshots/image.png)

### Form Input Mahasiswa

![Form input data mahasiswa](screenshots/image-1.png)

### Panel Statistik

![Panel statistik jumlah mahasiswa](screenshots/image-2.png)

### Hasil Pencarian

![Hasil pencarian mahasiswa](screenshots/image-3.png)

### Edit atau Hapus Data

![Contoh penghapusan data mahasiswa](screenshots/image-4.png)

![Contoh penambahan data mahasiswa](screenshots/image-5.png)
