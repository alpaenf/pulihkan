<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Check admin user
$admin = DB::table('users')->where('email', 'admin@pulihkan.app')->first();

if ($admin) {
    echo "✅ Admin user found!\n\n";
    echo "ID: " . $admin->id . "\n";
    echo "Name: " . $admin->name . "\n";
    echo "Email: " . $admin->email . "\n";
    echo "Role: " . $admin->role . "\n";
    echo "Created: " . $admin->created_at . "\n";
    
    // Test password
    echo "\n🔑 Testing password 'admin123': ";
    if (Hash::check('admin123', $admin->password)) {
        echo "✅ Password correct!\n";
    } else {
        echo "❌ Password incorrect!\n";
    }
} else {
    echo "❌ Admin user not found!\n";
}
