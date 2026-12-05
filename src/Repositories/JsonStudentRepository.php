<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\StudentRepositoryInterface;
use App\Models\Student;

/**
 * Implementasi penyimpanan data menggunakan file JSON.
 */
class JsonStudentRepository implements StudentRepositoryInterface
{
    public function __construct(private string $filePath)
    {
        $directory = dirname($this->filePath);
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new \RuntimeException('Folder data gagal dibuat.');
        }

        if (!file_exists($this->filePath)) {
            file_put_contents($this->filePath, json_encode([], JSON_PRETTY_PRINT));
        }
    }

    /** @return Student[] */
    public function getAll(): array
    {
        $rows = $this->readData();
        return array_map(
            static fn (array $row): Student => Student::fromArray($row),
            $rows
        );
    }

    public function findById(int $id): ?Student
    {
        foreach ($this->getAll() as $student) {
            if ($student->getId() === $id) {
                return $student;
            }
        }
        return null;
    }

    public function create(Student $student): Student
    {
        $rows = $this->readData();
        $student = Student::fromArray(array_merge(
            $student->toArray(),
            ['id' => $this->nextIdFromRows($rows)]
        ));
        $rows[] = $student->toArray();
        $this->writeData($rows);
        return $student;
    }

    public function update(int $id, Student $student): bool
    {
        $rows = $this->readData();
        foreach ($rows as $index => $row) {
            if ((int) $row['id'] === $id) {
                $updated = $student->toArray();
                $updated['id'] = $id;
                $rows[$index] = $updated;
                $this->writeData($rows);
                return true;
            }
        }
        return false;
    }

    public function delete(int $id): bool
    {
        $rows = $this->readData();
        $filtered = array_values(array_filter(
            $rows,
            static fn (array $row): bool => (int) $row['id'] !== $id
        ));

        if (count($filtered) === count($rows)) {
            return false;
        }

        $this->writeData($filtered);
        return true;
    }

    public function nextId(): int
    {
        return $this->nextIdFromRows($this->readData());
    }

    private function nextIdFromRows(array $rows): int
    {
        if ($rows === []) {
            return 1;
        }

        return max(array_map(static fn (array $row): int => (int) $row['id'], $rows)) + 1;
    }

    private function readData(): array
    {
        $content = file_get_contents($this->filePath);
        if ($content === false || trim($content) === '') {
            return [];
        }

        $data = json_decode($content, true);
        if (!is_array($data)) {
            throw new \RuntimeException('File data.json tidak berisi JSON yang valid.');
        }
        return $data;
    }

    private function writeData(array $rows): void
    {
        $json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents($this->filePath, $json, LOCK_EX) === false) {
            throw new \RuntimeException('Data gagal disimpan.');
        }
    }
}
