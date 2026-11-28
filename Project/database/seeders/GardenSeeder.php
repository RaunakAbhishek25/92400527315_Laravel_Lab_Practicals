<?php

namespace Database\Seeders;

use App\Models\Garden;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class GardenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds realistic botanical garden records into MySQL for immediate demonstration.
     */
    public function run(): void
    {
        $gardens = [
            [
                'name' => 'Rosewood Botanical Heaven',
                'location' => 'North Ridge District, Portland, OR',
                'size' => 12.50,
                'description' => 'A heritage rose conservatory featuring over 250 antique and hybrid varieties, an automated misting pergola, and tiered stone pathways.',
                'status' => 'active',
                'image' => 'images/gardens/garden_1.png',
                'created_at' => Carbon::create(2025, 5, 12, 10, 0, 0),
            ],
            [
                'name' => 'Emerald Valley Conservatory',
                'location' => 'Sector 4, Greenbelt Parkway, Seattle, WA',
                'size' => 24.80,
                'description' => 'Subtropical glasshouse complex cultivating rare cycads, epiphytic orchids, and a recirculating natural waterfall biome.',
                'status' => 'active',
                'image' => 'images/gardens/garden_2.png',
                'created_at' => Carbon::create(2025, 5, 10, 11, 30, 0),
            ],
            [
                'name' => 'Whispering Pines Arboretum',
                'location' => 'Highland County, Boulder, CO',
                'size' => 45.00,
                'description' => 'Expansive alpine tree collection focused on native pine, fir, and drought-resilient conifer reforestation and research.',
                'status' => 'active',
                'image' => 'images/gardens/garden_3.png',
                'created_at' => Carbon::create(2025, 5, 8, 9, 15, 0),
            ],
            [
                'name' => 'Sunnyvale Herbal Sanctuary',
                'location' => 'Old Mill Road, Austin, TX',
                'size' => 5.30,
                'description' => 'A therapeutic apothecary garden designed with concentric raised beds housing culinary, aromatic, and medicinal perennials.',
                'status' => 'active',
                'image' => 'images/gardens/garden_4.png',
                'created_at' => Carbon::create(2025, 5, 5, 14, 20, 0),
            ],
            [
                'name' => 'Lotus Blossom Zen Garden',
                'location' => 'Bamboo Grove Lane, Kyoto Park, San Jose, CA',
                'size' => 3.80,
                'description' => 'Traditional Japanese dry landscape garden with raked gravel ripples, moss-draped boulders, and a koi reflection pool.',
                'status' => 'active',
                'image' => 'images/gardens/garden_5.png',
                'created_at' => Carbon::create(2025, 4, 28, 16, 45, 0),
            ],
            [
                'name' => 'Riverside Fern Grove',
                'location' => 'Valley Creek Trail, Asheville, NC',
                'size' => 8.60,
                'description' => 'Shaded canopy ecosystem sustaining native maidenhair, ostrich, and cinnamon ferns alongside natural limestone springs.',
                'status' => 'inactive',
                'image' => null,
                'created_at' => Carbon::create(2025, 4, 20, 12, 0, 0),
            ],
            [
                'name' => 'Highland Orchid Meadow',
                'location' => 'Lookout Peak, Honolulu, HI',
                'size' => 16.40,
                'description' => 'Montane cloud-forest terrace dedicated to endangered wild orchid pollination and tropical shade-loving foliage.',
                'status' => 'active',
                'image' => null,
                'created_at' => Carbon::create(2025, 4, 15, 10, 30, 0),
            ],
            [
                'name' => 'Starlight Succulent Terrace',
                'location' => 'Sonoran Foothills, Tucson, AZ',
                'size' => 7.10,
                'description' => 'Xeriscaped arid pavilion displaying towering saguaros, agaves, and geometric rock gardens with zero synthetic irrigation.',
                'status' => 'inactive',
                'image' => null,
                'created_at' => Carbon::create(2025, 4, 10, 9, 0, 0),
            ],
        ];

        // Disable foreign key checks, truncate, and reinsert cleanly
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Garden::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        foreach ($gardens as $data) {
            Garden::create($data);
        }
    }
}
