<?php

class HealthController
{
    public function index(): void
    {
        header('Content-Type: application/json');
        try {
            $config = require __DIR__ . '/../../config/database.php';
            $db = new Database($config);
            $pdo = $db->getConnection();
            $pdo->query('SELECT 1');
            echo json_encode([
                'status' => 'ok',
                'database' => 'connected',
                'driver' => $db->getDriverUsed(),
                'timestamp' => date('c'),
            ]);
        } catch (Exception $e) {
            log_error("Health check failed: " . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'database' => 'failed',
            ]);
        }
    }
}
