<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

$users = User::all(['id', 'name', 'email']);
echo "All users:\n";
foreach($users as $u) {
    echo "{$u->id}. {$u->name} ({$u->email})\n";
}
