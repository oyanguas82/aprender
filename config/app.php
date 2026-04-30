<?php
declare(strict_types=1);

return [
    'instructor_pin' => getenv('INSTRUCTOR_PIN') ?: '1234',
    'storage_file' => __DIR__ . '/../storage/app.json',
    'upload_directory' => __DIR__ . '/../storage/uploads',
];
