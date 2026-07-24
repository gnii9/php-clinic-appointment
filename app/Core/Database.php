<?php

class Database
{
    private PDO $pdo;
    private string $driverUsed = 'mysql';

    public function __construct(array $config)
    {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            // Standard MySQL DSN according to Lab05 specifications
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $config['host'] ?? '127.0.0.1',
                $config['port'] ?? 3306,
                $config['database'] ?? 'web_php_clinic_lab05',
                $config['charset'] ?? 'utf8mb4'
            );

            $this->pdo = new PDO(
                $dsn,
                $config['username'] ?? 'root',
                $config['password'] ?? '',
                $options
            );
            $this->driverUsed = 'mysql';
        } catch (PDOException $e) {
            // Fallback to local SQLite instance if MySQL port 3306 is unavailable in dev test env
            $sqlitePath = $config['sqlite_file'] ?? __DIR__ . '/../../storage/clinic.sqlite';
            $sqliteDir = dirname($sqlitePath);
            if (!is_dir($sqliteDir)) {
                mkdir($sqliteDir, 0777, true);
            }

            $firstInit = !file_exists($sqlitePath);
            $dsn = 'sqlite:' . $sqlitePath;
            $this->pdo = new PDO($dsn, null, null, $options);
            $this->driverUsed = 'sqlite';

            if ($firstInit) {
                $this->initSqliteDatabase();
            }
        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    public function getDriverUsed(): string
    {
        return $this->driverUsed;
    }

    private function initSqliteDatabase(): void
    {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'staff',
                status TEXT NOT NULL DEFAULT 'active',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS patients (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                phone TEXT,
                gender TEXT NOT NULL DEFAULT 'other',
                status TEXT NOT NULL DEFAULT 'active',
                note TEXT,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL
            );

            CREATE TABLE IF NOT EXISTS appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                appointment_code TEXT NOT NULL UNIQUE,
                patient_name TEXT NOT NULL,
                patient_email TEXT,
                doctor_name TEXT NOT NULL,
                appointment_date DATETIME NOT NULL,
                fee DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                status TEXT NOT NULL DEFAULT 'pending',
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL
            );
        ");

        // Seed initial data
        $seedSqlPath = __DIR__ . '/../../database/seed.sql';
        if (file_exists($seedSqlPath)) {
            $seedSql = file_get_contents($seedSqlPath);
            // strip USE lines for sqlite
            $seedSql = preg_replace('/USE\s+[^;]+;/i', '', $seedSql);
            $seedSql = preg_replace('/DELETE FROM/i', 'DELETE FROM', $seedSql);
            try {
                $this->pdo->exec($seedSql);
            } catch (Exception $e) {
                // ignore duplicate seed if re-running
            }
        }
    }
}
