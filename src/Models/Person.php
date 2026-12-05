<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Abstract class: menjadi kerangka umum untuk semua jenis orang.
 */
abstract class Person
{
    protected string $name;
    protected string $email;

    public function __construct(string $name, string $email)
    {
        $this->setName($name);
        $this->setEmail($email);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new \InvalidArgumentException('Nama tidak boleh kosong.');
        }
        $this->name = $name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $email = trim($email);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Format email tidak valid.');
        }
        $this->email = $email;
    }

    abstract public function getRole(): string;
}
