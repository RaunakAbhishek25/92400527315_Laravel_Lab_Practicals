<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Garden;

$images = [
    'Rosewood Botanical Heaven' => 'https://images.unsplash.com/photo-1558904541-efa8c4a08931?auto=format&fit=crop&w=120&q=80',
    'Emerald Valley Conservatory' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=120&q=80',
    'Whispering Pines Arboretum' => 'https://images.unsplash.com/photo-1598902108854-10e335adac99?auto=format&fit=crop&w=120&q=80',
    'Sunnyvale Herbal Sanctuary' => 'https://images.unsplash.com/photo-1584467541268-b040f83be3fd?auto=format&fit=crop&w=120&q=80',
    'Lotus Blossom Zen Garden' => 'https://images.unsplash.com/photo-1509316975850-ff9c5deb0cd9?auto=format&fit=crop&w=120&q=80',
];

foreach ($images as $name => $img) {
    Garden::where('name', $name)->update(['image' => $img]);
    echo "Updated image for $name\n";
}
