<?php
require_once __DIR__ . '/helpers/response.php';

allow_cors(['GET', 'OPTIONS']);

send_json(200, [
    'success' => true,
    'project' => 'BloodBridge',
    'message' => 'Available API endpoints',
    'endpoints' => [
        ['method' => 'POST', 'path' => '/apis/register.php'],
        ['method' => 'POST', 'path' => '/apis/login.php'],
        ['method' => 'POST', 'path' => '/apis/patient_request_blood.php'],
        ['method' => 'GET', 'path' => '/apis/search_donors.php?blood_group=O+&city=Lahore']
    ]
]);
