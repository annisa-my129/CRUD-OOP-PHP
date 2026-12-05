# Sistem Manajemen Data Mahasiswa (CRUD OOP PHP)

Project sederhana untuk memenuhi tugas CRUD dengan menerapkan konsep Object Oriented Programming (OOP). Aplikasi berjalan melalui terminal/command line sehingga tidak membutuhkan UI atau framework.

## 1. Deskripsi

Aplikasi ini digunakan untuk mengelola data mahasiswa. Pengguna dapat menambah, melihat, mengubah, dan menghapus data mahasiswa (Create, Read, Update, Delete).

Data disimpan secara lokal dalam file JSON (`data/students.json`). File akan dibuat otomatis ketika program pertama kali dijalankan.

## 2. Fitur CRUD

- **Create:** menambahkan mahasiswa baru.
- **Read:** menampilkan seluruh data mahasiswa.
- **Update:** mengubah data mahasiswa berdasarkan ID.
- **Delete:** menghapus data mahasiswa berdasarkan ID, dengan konfirmasi.
- Validasi nama, NIM, email, program studi, semester, dan keunikan NIM.

## 3. Teknologi

- PHP 8.0 atau lebih baru
- JSON sebagai penyimpanan data
- Tidak memerlukan database server atau library tambahan

## 4. Cara Menjalankan

1. Pastikan PHP CLI versi 8.0 atau lebih baru sudah terpasang.
2. Buka terminal pada folder project.
3. Jalankan perintah:

   ```bash
   php index.php
   ```

4. Pilih menu 1 sampai 5 sesuai kebutuhan.
5. Data tersimpan otomatis di `data/students.json`.

Untuk memeriksa versi PHP:

```bash
php -v
```

## 5. Struktur Folder

```text
crud-oop-php/
├── data/
│   └── .gitkeep
├── src/
│   ├── Console/
│   │   └── StudentConsole.php
│   ├── Contracts/
│   │   └── StudentRepositoryInterface.php
│   ├── Models/
│   │   ├── Person.php
│   │   └── Student.php
│   ├── Repositories/
│   │   └── JsonStudentRepository.php
│   └── Services/
│       └── StudentService.php
├── .gitignore
├── bootstrap.php
├── composer.json
├── index.php
└── README.md
```

## 6. Penerapan Konsep OOP

| Konsep | Penerapan |
|---|---|
| Class | `Person`, `Student`, `StudentService`, `StudentConsole`, dan `JsonStudentRepository` |
| Object | Objek mahasiswa dibuat dari class `Student` |
| Attribute | `id`, `nim`, `name`, `email`, `major`, dan `semester` |
| Method | `create()`, `getAll()`, `update()`, `delete()`, getter dan setter |
| Constructor | `__construct()` pada class model, service, repository, dan console |
| Encapsulation | Properti `private` pada `Student`; akses melalui getter dan setter |
| Inheritance | `Student extends Person` |
| Abstraction | `Person` adalah abstract class; `StudentRepositoryInterface` menjadi kontrak abstraksi |
| Polymorphism | `Student` mengimplementasikan `getRole()` dari `Person`; `describePerson()` menerima tipe `Person` |
| Interface | `StudentRepositoryInterface` diimplementasikan oleh `JsonStudentRepository` |
| Dependency Injection | `StudentService` menerima `StudentRepositoryInterface` melalui constructor |

### Penjelasan alur program

1. `index.php` menjadi titik awal program.
2. `bootstrap.php` memuat class secara otomatis menggunakan autoload sederhana.
3. `JsonStudentRepository` bertugas membaca dan menyimpan data ke file JSON.
4. `StudentService` menangani aturan bisnis dan validasi CRUD.
5. `StudentConsole` menampilkan menu serta menerima input dari pengguna.
6. `Student` menyimpan data mahasiswa dan mewarisi atribut umum dari `Person`.

## 7. Contoh Pengujian

Coba jalankan skenario berikut:

1. Pilih menu **2**, lalu tambahkan mahasiswa dengan NIM `251160301`.
2. Pilih menu **1**, pastikan data tampil.
3. Pilih menu **3**, masukkan ID mahasiswa dan ubah datanya.
4. Pilih menu **1** lagi untuk memastikan perubahan tersimpan.
5. Pilih menu **4**, masukkan ID dan konfirmasi dengan `y`.
6. Pilih menu **1** untuk memastikan data sudah terhapus.

Uji juga validasi dengan email yang salah, semester di luar rentang 1–14, atau NIM duplikat.

## 8. Catatan

- Jangan menghapus `data/students.json` jika ingin mempertahankan data yang sudah dimasukkan.
- File data JSON dibuat otomatis saat program dijalankan.
- Untuk tugas ini, penyimpanan JSON dipilih agar project mudah dijalankan tanpa konfigurasi database.
- Project ini merupakan aplikasi console, bukan aplikasi web.

## 9. Identitas Tugas

Silakan lengkapi identitas berikut sebelum dikumpulkan:

- Nama: Annisa Yulianti
- NIM: 251160301
- Program Studi: Keamanan Teknologi Informasi
- Perguruan Tinggi: STMIK Mardira Indonesia
- Mata Kuliah: [Isi nama mata kuliah]
- Dosen Pengampu: [Isi nama dosen]

---
Project CRUD OOP PHP - Sistem Manajemen Data Mahasiswa.
