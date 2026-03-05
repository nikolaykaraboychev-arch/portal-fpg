<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Reset admin password
$user = User::where('username', 'admin')->first();
if ($user) {
    $user->password = Hash::make('admin123');
    $user->save();
    echo "✅ Admin password reset to: admin123\n";
}

// Reset user password
$user2 = User::where('username', 'user')->first();
if ($user2) {
    $user2->password = Hash::make('user123');
    $user2->save();
    echo "✅ User password reset to: user123\n";
}

echo "\nLogin credentials:\n";
echo "Username: admin | Password: admin123\n";
echo "Username: user  | Password: user123\n";
