<?php

class HomeController
{
    public function index(): void
    {
        $config = require __DIR__ . '/../../config/database.php';
        $db = new Database($config);
        $pdo = $db->getConnection();

        $patientRepo = new PatientRepository($pdo);
        $appointmentRepo = new AppointmentRepository($pdo);

        $totalPatients = $patientRepo->countAll('');
        $totalAppointments = $appointmentRepo->countAll('');
        $driverUsed = $db->getDriverUsed();

        view('dashboard', compact('totalPatients', 'totalAppointments', 'driverUsed'));
    }
}
