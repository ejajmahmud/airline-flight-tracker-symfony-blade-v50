<?php
declare(strict_types=1);

header('Content-Type: application/json');
echo json_encode([
    'app' => 'airline-flight-tracker-symfony-blade-v50',
    'category' => 'Airline Reservation & Flight Telemetry',
    'tech' => 'PHP / Symfony & Twig',
    'status' => 'operational'
]);
