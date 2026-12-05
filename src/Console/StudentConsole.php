<?php

declare(strict_types=1);

namespace App\Console;

use App\Models\Person;
use App\Models\Student;
use App\Services\StudentService;

class StudentConsole
{
    public function __construct(private StudentService $service)
    {
    }

    public function run(): void
    {
        do {
            $this->showMenu();
            $choice = $this->ask('Pilih menu: ');

            try {
                switch ($choice) {
                    case '1':
                        $this->showStudents();
                        break;
                    case '2':
                        $this->addStudent();
                        break;
                    case '3':
                        $this->editStudent();
                        break;
                    case '4':
                        $this->removeStudent();
                        break;
                    case '5':
                        echo "\nTerima kasih. Program selesai.\n";
                        break;
                    default:
                        echo "\nPilihan tidak tersedia.\n";
                }
            } catch (\Throwable $error) {
                echo "\nTerjadi kesalahan: " . $error->getMessage() . "\n";
            }

            if ($choice !== '5') {
                $this->ask("\nTekan Enter untuk kembali ke menu...");
            }
        } while ($choice !== '5');
    }

    private function showMenu(): void
    {
        echo "\n====================================\n";
        echo "   SISTEM MANAJEMEN DATA MAHASISWA\n";
        echo "====================================\n";
        echo "1. Tampilkan semua mahasiswa\n";
        echo "2. Tambah mahasiswa\n";
        echo "3. Ubah data mahasiswa\n";
        echo "4. Hapus mahasiswa\n";
        echo "5. Keluar\n";
        echo "------------------------------------\n";
    }

    private function showStudents(): void
    {
        $students = $this->service->getAll();

        if ($students === []) {
            echo "\nBelum ada data mahasiswa.\n";
            return;
        }

        printf(
            "\n%-4s | %-15s | %-22s | %-28s | %-24s | %-8s\n",
            'ID', 'NIM', 'NAMA', 'EMAIL', 'PROGRAM STUDI', 'SEMESTER'
        );
        echo str_repeat('-', 115) . "\n";

        foreach ($students as $student) {
            printf(
                "%-4d | %-15s | %-22s | %-28s | %-24s | %-8d\n",
                $student->getId(),
                $student->getNim(),
                $student->getName(),
                $student->getEmail(),
                $student->getMajor(),
                $student->getSemester()
            );
        }

        // Polymorphism: pemanggilan method melalui tipe abstrak Person.
        $firstStudent = $students[0];
        $person = $firstStudent;
        echo "\nJenis data: " . $this->describePerson($person) . "\n";
    }

    private function describePerson(Person $person): string
    {
        return $person->getRole() . ' - ' . $person->getName();
    }

    private function addStudent(): void
    {
        echo "\n--- TAMBAH MAHASISWA ---\n";
        $student = $this->service->create(
            $this->ask('NIM: '),
            $this->ask('Nama: '),
            $this->ask('Email: '),
            $this->ask('Program studi: '),
            (int) $this->ask('Semester (1-14): ')
        );

        echo "\nData berhasil ditambahkan dengan ID " . $student->getId() . ".\n";
    }

    private function editStudent(): void
    {
        echo "\n--- UBAH DATA MAHASISWA ---\n";
        $id = (int) $this->ask('Masukkan ID yang akan diubah: ');

        if ($this->service->find($id) === null) {
            echo "\nData dengan ID tersebut tidak ditemukan.\n";
            return;
        }

        $updated = $this->service->update(
            $id,
            $this->ask('NIM baru: '),
            $this->ask('Nama baru: '),
            $this->ask('Email baru: '),
            $this->ask('Program studi baru: '),
            (int) $this->ask('Semester baru (1-14): ')
        );

        echo $updated ? "\nData berhasil diperbarui.\n" : "\nData gagal diperbarui.\n";
    }

    private function removeStudent(): void
    {
        echo "\n--- HAPUS MAHASISWA ---\n";
        $id = (int) $this->ask('Masukkan ID yang akan dihapus: ');

        if ($this->service->find($id) === null) {
            echo "\nData dengan ID tersebut tidak ditemukan.\n";
            return;
        }

        $confirmation = strtolower($this->ask('Yakin hapus data ini? (y/n): '));
        if ($confirmation !== 'y') {
            echo "\nPenghapusan dibatalkan.\n";
            return;
        }

        echo $this->service->delete($id)
            ? "\nData berhasil dihapus.\n"
            : "\nData gagal dihapus.\n";
    }

    private function ask(string $label): string
    {
        echo $label;
        $value = fgets(STDIN);
        return $value === false ? '' : trim($value);
    }
}
