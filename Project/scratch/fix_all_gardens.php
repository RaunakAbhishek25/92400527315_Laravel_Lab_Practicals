<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Garden;
use Illuminate\Support\Facades\DB;

$dataset = [
    [
        'name' => 'Rosewood Botanical Heaven',
        'location' => 'North Ridge District, Portland, OR',
        'size' => 12.50,
        'description' => 'A heritage rose conservatory featuring over 250 antique and hybrid varieties, an automated misting pergola, and tiered stone pathways.',
        'status' => 'active',
        'image' => 'https://images.unsplash.com/photo-1558904541-efa8c4a08931?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-05-12 10:00:00',
    ],
    [
        'name' => 'Emerald Valley Conservatory',
        'location' => 'Sector 4, Greenbelt Parkway, Seattle, WA',
        'size' => 24.80,
        'description' => 'Subtropical glasshouse complex cultivating rare cycads, epiphytic orchids, and a recirculating natural waterfall biome.',
        'status' => 'active',
        'image' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-05-10 11:30:00',
    ],
    [
        'name' => 'Whispering Pines Arboretum',
        'location' => 'Highland County, Boulder, CO',
        'size' => 45.00,
        'description' => 'Expansive alpine tree collection focused on native pine, fir, and drought-resilient conifer reforestation and research.',
        'status' => 'active',
        'image' => 'https://images.unsplash.com/photo-1598902108854-10e335adac99?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-05-08 09:15:00',
    ],
    [
        'name' => 'Sunnyvale Herbal Sanctuary',
        'location' => 'Old Mill Road, Austin, TX',
        'size' => 5.30,
        'description' => 'A therapeutic apothecary garden designed with concentric raised beds housing culinary, aromatic, and medicinal perennials.',
        'status' => 'active',
        'image' => 'https://images.unsplash.com/photo-1584467541268-b040f83be3fd?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-05-05 14:20:00',
    ],
    [
        'name' => 'Lotus Blossom Zen Garden',
        'location' => 'Bamboo Grove Lane, Kyoto Park, San Jose, CA',
        'size' => 3.80,
        'description' => 'Traditional Japanese dry landscape garden with raked gravel ripples, moss-draped boulders, and a koi reflection pool.',
        'status' => 'active',
        'image' => 'https://images.unsplash.com/photo-1509316975850-ff9c5deb0cd9?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-04-28 16:45:00',
    ],
    [
        'name' => 'Riverside Fern Grove',
        'location' => 'Valley Creek Trail, Asheville, NC',
        'size' => 8.60,
        'description' => 'Shaded canopy ecosystem sustaining native maidenhair, ostrich, and cinnamon ferns alongside natural limestone springs.',
        'status' => 'inactive',
        'image' => 'https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-04-20 12:00:00',
    ],
    [
        'name' => 'Highland Orchid Meadow',
        'location' => 'Lookout Peak, Honolulu, HI',
        'size' => 16.40,
        'description' => 'Montane cloud-forest terrace dedicated to endangered wild orchid pollination and tropical shade-loving foliage.',
        'status' => 'active',
        'image' => 'https://images.unsplash.com/photo-1470240731273-7821a6eeb6bd?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-04-15 10:30:00',
    ],
    [
        'name' => 'Starlight Succulent Terrace',
        'location' => 'Sonoran Foothills, Tucson, AZ',
        'size' => 7.10,
        'description' => 'Xeriscaped arid pavilion displaying towering saguaros, agaves, and geometric rock gardens with zero synthetic irrigation.',
        'status' => 'inactive',
        'image' => 'https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?auto=format&fit=crop&w=120&q=80',
        'created_at' => '2025-04-10 09:00:00',
    ],
];

// Delete existing and re-insert with explicit IDs and timestamps
DB::statement('SET FOREIGN_KEY_CHECKS=0;');
Garden::truncate();

foreach ($dataset as $idx => $item) {
    $createdAt = $item['created_at'];
    unset($item['created_at']);
    $garden = Garden::create($item);
    DB::table('gardens')->where('id', $garden->id)->update([
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);
    echo "Inserted #{$garden->id}: {$garden->name} ({$garden->status}) - $createdAt\n";
}

DB::statement('SET FOREIGN_KEY_CHECKS=1;');

echo "Total gardens: " . Garden::count() . "\n";
echo "Active gardens: " . Garden::where('status', 'active')->count() . "\n";
