<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Cafe;
use App\Models\MenuItem;

$cafe = Cafe::first();
if ($cafe) {
    $cafe->menuItems()->delete();
    foreach (range(1, 10) as $i) {
        $cafe->menuItems()->create([
            'name' => 'Menu Test ' . $i,
            'price' => 20000 + ($i * 1000),
            'category' => 'Minuman',
            'is_available' => true
        ]);
    }
    echo "Done seeding first cafe.";
}
