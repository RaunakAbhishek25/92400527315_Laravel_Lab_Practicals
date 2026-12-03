<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require_once dirname(__DIR__) . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Login as admin
$user = App\Models\User::where('email', 'admin@example.com')->orWhere('email', 'admin@gardencare.com')->first();
Illuminate\Support\Facades\Auth::login($user);

// Create request with session
$request = Illuminate\Http\Request::create('/dashboard', 'GET');
$request->setLaravelSession($app['session']->driver());
$app['session']->driver()->put('_token', 'test');
$app['session']->driver()->put('login_web_59ba36addc2b2f9401560f0d48424c08', $user->id);

$response = $kernel->handle($request);
file_put_contents(__DIR__ . '/rendered_dashboard.html', $response->getContent());
echo "Status: " . $response->getStatusCode() . "\n";
echo "Saved to scratch/rendered_dashboard.html, length: " . strlen($response->getContent()) . "\n";
