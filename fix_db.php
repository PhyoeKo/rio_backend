<?php
namespace App\Models;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

\App\Models\ClickLog::where('item_name', 'Untitled Ads')->update(['item_name' => 'Entry Ads']);
\App\Models\ClickLog::where('item_name', 'Untitled Banner')->update(['item_name' => 'Leaderboard Ads']);
echo "Database updated successfully.\n";
