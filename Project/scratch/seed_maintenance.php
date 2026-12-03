<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Garden;
use App\Models\Maintenance;
use Illuminate\Support\Facades\DB;

DB::statement('SET FOREIGN_KEY_CHECKS=0;');
Maintenance::truncate();

$gardens = Garden::all();
$g1 = $gardens[0]->id;
$g2 = $gardens[1]->id;
$g3 = $gardens[2]->id;

// 6 active/pending tasks
$activeTasks = [
    ['garden_id' => $g1, 'title' => 'Automated Drip Irrigation & Pressure Check', 'category' => 'Watering', 'priority' => 'High', 'status' => 'In Progress', 'due_date' => now()->addDay()],
    ['garden_id' => $g2, 'title' => 'Perennial Rose Bush Pruning & Deadheading', 'category' => 'Pruning', 'priority' => 'Medium', 'status' => 'Pending', 'due_date' => now()->addDays(2)],
    ['garden_id' => $g1, 'title' => 'Organic Seaweed Nitrogen Fertilization', 'category' => 'Fertilizing', 'priority' => 'Medium', 'status' => 'In Progress', 'due_date' => now()->addDays(3)],
    ['garden_id' => $g3, 'title' => 'Subtropical Palm Weevil Pheromone Trap Inspection', 'category' => 'Pest Control', 'priority' => 'Low', 'status' => 'Pending', 'due_date' => now()->addDays(5)],
    ['garden_id' => $g2, 'title' => 'Glasshouse Fogger Nozzle Ultrasonic Cleaning', 'category' => 'Weeding', 'priority' => 'High', 'status' => 'In Progress', 'due_date' => now()->addDays(6)],
    ['garden_id' => $g3, 'title' => 'Alpine Soil Aeration & Moisture Sensor Calibration', 'category' => 'Watering', 'priority' => 'Medium', 'status' => 'Pending', 'due_date' => now()->addDays(7)],
];

foreach ($activeTasks as $t) {
    Maintenance::create($t);
}

// 19 completed tasks
for ($i = 1; $i <= 19; $i++) {
    Maintenance::create([
        'garden_id' => $gardens[$i % count($gardens)]->id,
        'title' => "Routine Seasonal Maintenance Protocol #$i",
        'category' => ['Pruning', 'Watering', 'Fertilizing', 'Pest Control', 'Weeding'][$i % 5],
        'priority' => ['Low', 'Medium', 'High'][$i % 3],
        'status' => 'Completed',
        'due_date' => now()->subDays($i),
        'notes' => 'Successfully inspected and verified by head horticulturist.',
    ]);
}

DB::statement('SET FOREIGN_KEY_CHECKS=1;');

$totalActive = Maintenance::where('status', '!=', 'Completed')->count();
$completed = Maintenance::where('status', 'Completed')->count();
echo "Active Maintenance Tasks: $totalActive\n";
echo "Completed Tasks: $completed\n";
