<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\StudentRepositoryInterface;
use App\Models\Student;

class StudentService
{
    // Dependency injection: service menerima abstraksi repository.
    public function __construct(private StudentRepositoryInterface $repository)
    {
    }

    /** @return Student[] */
    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function find(int $id): ?Student
    {
        return $this->repository->findById($id);
    }

    public function create(
        string $nim,
        string $name,
        string $email,
        string $major,
        int $semester
    ): Student {
        foreach ($this->repository->getAll() as $existing) {
            if (strcasecmp($existing->getNim(), trim($nim)) === 0) {
                throw new \InvalidArgumentException('NIM sudah terdaftar.');
            }
        }

        $student = new Student(
            $this->repository->nextId(),
            $nim,
            $name,
            $email,
            $major,
            $semester
        );

        return $this->repository->create($student);
    }

    public function update(
        int $id,
        string $nim,
        string $name,
        string $email,
        string $major,
        int $semester
    ): bool {
        if ($this->repository->findById($id) === null) {
            return false;
        }

        foreach ($this->repository->getAll() as $existing) {
            if ($existing->getId() !== $id &&
                strcasecmp($existing->getNim(), trim($nim)) === 0) {
                throw new \InvalidArgumentException('NIM sudah digunakan mahasiswa lain.');
            }
        }

        $student = new Student($id, $nim, $name, $email, $major, $semester);
        return $this->repository->update($id, $student);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
