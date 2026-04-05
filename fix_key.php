<?php
// fix_key.php

$key = 'base64:' . base64_encode(random_bytes(32));
echo "Generated Key: " . $key . PHP_EOL;

$envFile = __DIR__ . '/.env';
$envContent = file_get_contents($envFile);

// Regex to replace existing APP_KEY
$envContent = preg_replace(
    '/^APP_KEY=.*$/m',
    'APP_KEY="' . $key . '"',
    $envContent
);

file_put_contents($envFile, $envContent);
echo "Updated .env with new key." . PHP_EOL;
