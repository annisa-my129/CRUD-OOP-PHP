<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Student mewarisi atribut dan perilaku umum dari Person.
 */
class Student extends Person
{
    private int $id;
    private string $nim;
    private string $major;
    private int $semester;

    public function __construct(
        int $id,
        string $nim,
        string $name,
        string $email,
        string $major,
        int $semester
    ) {
        parent::__construct($name, $email);
        $this->setId($id);
        $this->setNim($nim);
        $this->setMajor($major);
        $this->setSemester($semester);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        if ($id < 1) {
            throw new \InvalidArgumentException('ID harus lebih dari 0.');
        }
        $this->id = $id;
    }

    public function getNim(): string
    {
        return $this->nim;
    }

    public function setNim(string $nim): void
    {
        $nim = trim($nim);
        if ($nim === '') {
            throw new \InvalidArgumentException('NIM tidak boleh kosong.');
        }
        $this->nim = $nim;
    }

    public function getMajor(): string
    {
        return $this->major;
    }

    public function setMajor(string $major): void
    {
        $major = trim($major);
        if ($major === '') {
            throw new \InvalidArgumentException('Program studi tidak boleh kosong.');
        }
        $this->major = $major;
    }

    public function getSemester(): int
    {
        return $this->semester;
    }

    public function setSemester(int $semester): void
    {
        if ($semester < 1 || $semester > 14) {
            throw new \InvalidArgumentException('Semester harus antara 1 sampai 14.');
        }
        $this->semester = $semester;
    }

    // Polymorphism: implementasi khusus dari method abstrak Person.
    public function getRole(): string
    {
        return 'Mahasiswa';
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nim' => $this->nim,
            'name' => $this->name,
            'email' => $this->email,
            'major' => $this->major,
            'semester' => $this->semester,
        ];
    }

    public static function fromArray(array $data): self
    {
        return new self(
            (int) $data['id'],
            (string) $data['nim'],
            (string) $data['name'],
            (string) $data['email'],
            (string) $data['major'],
            (int) $data['semester']
        );
    }
}
