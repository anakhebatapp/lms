<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "DTO_START\n";
    $k = new \App\Models\Kelas();
    if (method_exists($k, 'certificates')) {
        echo "Method 'certificates' EXISTS on " . get_class($k) . "\n";
        // dump($k->certificates()); // dump might need var-dumper
    } else {
        echo "Method 'certificates' DOES NOT EXIST on " . get_class($k) . "\n";
        $r = new ReflectionClass($k);
        echo "Available methods:\n";
        foreach ($r->getMethods() as $m) {
            echo $m->getName() . "\n";
        }
    }
} catch (\Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
echo "DTO_END\n";
