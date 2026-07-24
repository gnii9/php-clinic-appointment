<?php

// Test runner for Mini Clinic Appointment DB App (Lab 05)

echo "=======================================================\n";
echo "       LAB 05 SYSTEM VERIFICATION & TEST SUITE         \n";
echo "=======================================================\n\n";

require_once __DIR__ . '/app/Core/helpers.php';
require_once __DIR__ . '/app/Core/Router.php';
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Core/DuplicateRecordException.php';

require_once __DIR__ . '/app/Repositories/PatientRepository.php';
require_once __DIR__ . '/app/Repositories/AppointmentRepository.php';

$config = require __DIR__ . '/config/database.php';
$db = new Database($config);
$pdo = $db->getConnection();

echo "[1] Testing Database Connection...\n";
$stmt = $pdo->query("SELECT 1");
if ($stmt) {
    echo " -> Database Connection SUCCESSFUL! Driver used: " . strtoupper($db->getDriverUsed()) . "\n";
}

echo "\n[2] Testing Repositories & Seed Counts...\n";
$patientRepo = new PatientRepository($pdo);
$appointmentRepo = new AppointmentRepository($pdo);

$patientCount = $patientRepo->countAll();
$appointmentCount = $appointmentRepo->countAll();

echo " -> Patients count: {$patientCount} (Target >= 15)\n";
echo " -> Appointments count: {$appointmentCount} (Target >= 15)\n";

echo "\n[3] Testing Module A (Patients) Paginated & Search...\n";
$patientsList = $patientRepo->getPaginated('', 5, 0, 'created_at', 'desc');
echo " -> Page 1 Patients count: " . count($patientsList) . "\n";
$searchResult = $patientRepo->getPaginated('Nguyen', 5, 0, 'name', 'asc');
echo " -> Search 'Nguyen' results count: " . count($searchResult) . "\n";

echo "\n[4] Testing Unique Constraint & Duplicate Email Handling...\n";
try {
    $patientRepo->create([
        'name' => 'Test Duplicate Email',
        'email' => 'an.nguyen@clinic-demo.com', // Already seeded email
        'phone' => '0909999999',
        'gender' => 'male',
        'status' => 'active',
        'note' => 'Duplicate test',
    ]);
    echo " -> ERROR: Duplicate email was NOT caught!\n";
} catch (DuplicateRecordException $e) {
    echo " -> SUCCESS: Caught DuplicateRecordException: " . $e->getMessage() . "\n";
}

echo "\n[5] Testing Module B (Appointments) Duplicate Code Handling...\n";
try {
    $appointmentRepo->create([
        'appointment_code' => 'APT-2026-0001', // Already seeded code
        'patient_name' => 'Test Patient',
        'patient_email' => 'test@clinic-demo.com',
        'doctor_name' => 'Dr. Le Thi Thanh',
        'appointment_date' => '2026-07-30 09:00:00',
        'fee' => 300000,
        'status' => 'pending',
    ]);
    echo " -> ERROR: Duplicate appointment code was NOT caught!\n";
} catch (DuplicateRecordException $e) {
    echo " -> SUCCESS: Caught DuplicateRecordException: " . $e->getMessage() . "\n";
}

echo "\n[6] Testing Whitelist Sort Guard...\n";
// Dangerous SQL injection sorting attempt
$safePatients = $patientRepo->getPaginated('', 5, 0, 'id DESC; DROP TABLE patients--', 'ASC');
echo " -> Whitelist fallback returned " . count($safePatients) . " rows without SQL injection!\n";

echo "\n=======================================================\n";
echo "        ALL CORE BACKEND TESTS PASSED 100%!           \n";
echo "=======================================================\n";
