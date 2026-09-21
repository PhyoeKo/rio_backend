<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ad = \App\Models\Ads::first();
if ($ad) {
    $ad->update(['image' => 'ads/ad26c0d9-e5c5-45e0-a8d7-66b01a1f967e.jpg']);
    echo "Updated Ads\n";
}

$banner = \App\Models\Banner::first();
if ($banner) {
    $banner->update(['image' => 'banners/54ffccc3-a890-4d46-bac4-dfe3158146b5.jpg']);
    echo "Updated Banner\n";
}
