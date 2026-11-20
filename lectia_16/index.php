<?php
require_once "./vendor/autoload.php";

use App\Admin\User as UserAdmin;
use App\Client\User as UserClient;
use Carbon\Carbon;

$admin = new UserAdmin("John Doe", 'jd@gmail.com');
$client = new UserClient("Will Smith", "ws@gmail.com");

echo $admin->name . "<br>";
echo $admin->info() . "<br>";

echo $client->name . "<br>";
echo $client->info() . "<br>";

$data = Carbon::create(2026, 11, 16, 10, 30, 0);
$termen = $data->copy()->addDays(7);

echo $data->format('d.m.Y H:i');
echo '<br>';
echo $termen->format('d.m.Y H:i');
