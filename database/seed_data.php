<?php

// Seed generator script for Mini Clinic App (Generating 150+ patients and appointments)
require_once __DIR__ . '/../app/Core/Database.php';

$config = require __DIR__ . '/../config/database.php';
$db = new Database($config);
$pdo = $db->getConnection();

echo "Generating 150 sample patients and 150 sample appointments...\n";

$firstNames = ['Nguyen', 'Tran', 'Le', 'Pham', 'Hoang', 'Vo', 'Dang', 'Bui', 'Ngo', 'Dinh', 'Truong', 'Phan', 'Doan', 'Duong', 'Lao'];
$middleNames = ['Van', 'Thi', 'Duc', 'Hoang', 'Thanh', 'Anh', 'Minh', 'Ngoc', 'Xuan', 'Quoc'];
$lastNames = ['An', 'Bich', 'Cuong', 'Dung', 'Em', 'Giang', 'Ha', 'Inh', 'Khanh', 'Lan', 'Minh', 'Nam', 'Oanh', 'Phuong', 'Quan', 'Quynh', 'Son', 'Tu', 'Uyen', 'Vinh'];
$genders = ['male', 'female', 'other'];
$patientStatuses = ['active', 'inactive'];

$doctors = [
    'Dr. Tran Duc Master',
    'Dr. Le Thi Thanh',
    'Dr. Pham Hoang Nam',
    'Dr. Nguyen Anh Tu',
    'Dr. Hoang Ngoc Mai'
];

$aptStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

$pdo->beginTransaction();

try {
    for ($i = 1; $i <= 150; $i++) {
        $name = $firstNames[array_rand($firstNames)] . ' ' . $middleNames[array_rand($middleNames)] . ' ' . $lastNames[array_rand($lastNames)];
        $email = "patient.seed{$i}." . rand(1000, 9999) . "@clinic-test.com";
        $phone = "090" . str_pad((string)$i, 7, '0', STR_PAD_LEFT);
        $gender = $genders[array_rand($genders)];
        $status = $patientStatuses[array_rand($patientStatuses)];
        $note = "Ghi chú bệnh lý tự động cho bệnh nhân thử nghiệm #{$i}";

        $stmt = $pdo->prepare("INSERT INTO patients (name, email, phone, gender, status, note, created_at) VALUES (:name, :email, :phone, :gender, :status, :note, CURRENT_TIMESTAMP)");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'gender' => $gender,
            'status' => $status,
            'note' => $note,
        ]);
    }

    for ($j = 1; $j <= 150; $j++) {
        $aptCode = "APT-SEED-" . str_pad((string)$j, 5, '0', STR_PAD_LEFT);
        $patientName = $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
        $patientEmail = "patient.seed{$j}@clinic-test.com";
        $doctor = $doctors[array_rand($doctors)];
        $aptDate = date('Y-m-d H:i:s', strtotime("+" . rand(1, 30) . " days " . rand(8, 17) . ":00:00"));
        $fee = rand(20, 100) * 10000;
        $aptStatus = $aptStatuses[array_rand($aptStatuses)];

        $stmt = $pdo->prepare("INSERT INTO appointments (appointment_code, patient_name, patient_email, doctor_name, appointment_date, fee, status, created_at) VALUES (:appointment_code, :patient_name, :patient_email, :doctor_name, :appointment_date, :fee, :status, CURRENT_TIMESTAMP)");
        $stmt->execute([
            'appointment_code' => $aptCode,
            'patient_name' => $patientName,
            'patient_email' => $patientEmail,
            'doctor_name' => $doctor,
            'appointment_date' => $aptDate,
            'fee' => $fee,
            'status' => $aptStatus,
        ]);
    }

    $pdo->commit();
    echo "SUCCESS: Seeded 150 patients and 150 appointments into the database!\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "FAILED: " . $e->getMessage() . "\n";
}
