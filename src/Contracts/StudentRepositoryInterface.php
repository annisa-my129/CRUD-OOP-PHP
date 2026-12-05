<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Student;

interface StudentRepositoryInterface
{
    /** @return Student[] */
    public function getAll(): array;

    public function findById(int $id): ?Student;

    public function create(Student $student): Student;

    public function update(int $id, Student $student): bool;

    public function delete(int $id): bool;

    public function nextId(): int;
}
