<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;

// Simulate dashboard request
$request = Request::createFromGlobals();

echo "==== CHECK SESSION ====\n\n";

// When first visiting dashboard, session should NOT have calendar_month
$calendar_month_session = session('calendar_month');
$calendar_year_session = session('calendar_year');

echo "Session calendar_month: " . ($calendar_month_session ? $calendar_month_session : "NULL (default to now)") . "\n";
echo "Session calendar_year: " . ($calendar_year_session ? $calendar_year_session : "NULL (default to now)") . "\n";

echo "\nThis means:\n";
$month = $calendar_month_session ?? now()->month;
$year = $calendar_year_session ?? now()->year;
echo "Will use month: {$month}\n";
echo "Will use year: {$year}\n";

echo "\nCurrent date: " . now()->format('Y-m-d') . "\n";
echo "So should display January 2026\n";
