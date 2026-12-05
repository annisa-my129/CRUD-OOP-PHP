<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Console\StudentConsole;
use App\Repositories\JsonStudentRepository;
use App\Services\StudentService;

$repository = new JsonStudentRepository(__DIR__ . '/data/students.json');
$service = new StudentService($repository);
$application = new StudentConsole($service);

$application->run();
