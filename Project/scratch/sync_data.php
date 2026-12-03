<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Garden;

$updates = [
    1 => [
        'name' => 'Rosewood Botanical Heaven',
        'location' => 'North Ridge District, Portland, OR',
        'size' => 12.5,
        'status' => 'active',
        'created_at' => '2025-05-12 10:00:00',
    ],
    2 => [
        'name' => 'Emerald Valley Conservatory',
        'location' => 'Sector 4, Greenbelt Parkway, Seattle, WA',
        'size' => 24.8,
        'status' => 'active',
        'created_at' => '2025-05-10 11:30:00',
    ],
    3 => [
        'name' => 'Whispering Pines Arboretum',
        'location' => 'Highland County, Boulder, CO',
        'size' => 45.0,
        'status' => 'active',
        'created_at' => '2025-05-08 09:15:00',
    ],
    4 => [
        'name' => 'Sunnyvale Herbal Sanctuary',
        'location' => 'Old Mill Road, Austin, TX',
        'size' => 5.3,
        'status' => 'active',
        'created_at' => '2025-05-05 14:20:00',
    ],
    5 => [
        'name' => 'Lotus Blossom Zen Garden',
        'location' => 'Bamboo Grove Lane, Kyoto Park, San Jose, CA',
        'size' => 3.8,
        'status' => 'active',
        'created_at' => '2025-04-28 16:45:00',
    ],
];

$gardens = Garden::orderBy('id')->take(5)->get();
foreach ($gardens as $index => $garden) {
    $data = $updates[$index + 1];
    $garden->update($data);
    \Illuminate\Support\Facades\DB::table('gardens')->where('id', $garden->id)->update([
        'created_at' => $data['created_at'],
    ]);
    echo "Updated Garden {$garden->id}: {$garden->name} ({$garden->size} acres, {$garden->location}) Created: {$data['created_at']}\n";
}
