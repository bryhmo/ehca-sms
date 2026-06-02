<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Create a test user
$user = User::factory()->create([
    'email' => 'locktest@test.com',
    'password' => Hash::make('ValidPass@1'),
    'failed_login_count' => 0,
    'locked_at' => null,
]);
$user->assignRole('teacher');

echo "Created user: " . $user->email . PHP_EOL;
echo "Initial failed_login_count: " . $user->failed_login_count . PHP_EOL;

// Simulate 5 failed login attempts
for ($i = 1; $i <= 5; $i++) {
    $user->increment('failed_login_count');
    $user->refresh();
    echo "After attempt $i: failed_login_count = " . $user->failed_login_count . ", locked_at = " . ($user->locked_at ?? 'null') . PHP_EOL;
    
    if ($user->failed_login_count >= 5 && $user->locked_at === null) {
        $user->update(['locked_at' => now()]);
        echo "Account locked!" . PHP_EOL;
    }
}

$user->refresh();
echo "Final: failed_login_count = " . $user->failed_login_count . ", locked_at = " . ($user->locked_at ?? 'null') . PHP_EOL;

// Cleanup
$user->delete();
