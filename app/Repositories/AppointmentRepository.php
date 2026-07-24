<?php

class AppointmentRepository
{
    public function __construct(private PDO $db) {}

    public function countAll(string $keyword = ''): int
    {
        $sql = "SELECT COUNT(*) AS total FROM appointments";
        $params = [];

        if ($keyword !== '') {
            $sql .= " WHERE appointment_code LIKE :keyword
                      OR patient_name LIKE :keyword
                      OR patient_email LIKE :keyword
                      OR doctor_name LIKE :keyword";
            $params['keyword'] = '%' . $keyword . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $direction): array
    {
        $allowedSorts = ['id', 'appointment_code', 'patient_name', 'patient_email', 'doctor_name', 'appointment_date', 'fee', 'status', 'created_at'];
        $allowedDirections = ['asc', 'desc'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }
        if (!in_array(strtolower($direction), $allowedDirections, true)) {
            $direction = 'desc';
        }

        $sql = "SELECT id, appointment_code, patient_name, patient_email, doctor_name, appointment_date, fee, status, created_at
                FROM appointments";
        $params = [];

        if ($keyword !== '') {
            $sql .= " WHERE appointment_code LIKE :keyword
                      OR patient_name LIKE :keyword
                      OR patient_email LIKE :keyword
                      OR doctor_name LIKE :keyword";
            $params['keyword'] = '%' . $keyword . '%';
        }

        $sql .= " ORDER BY {$sort} {$direction} LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO appointments (appointment_code, patient_name, patient_email, doctor_name, appointment_date, fee, status)
                VALUES (:appointment_code, :patient_name, :patient_email, :doctor_name, :appointment_date, :fee, :status)";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'appointment_code' => $data['appointment_code'],
                'patient_name' => $data['patient_name'],
                'patient_email' => $data['patient_email'] ?: null,
                'doctor_name' => $data['doctor_name'],
                'appointment_date' => $data['appointment_date'],
                'fee' => $data['fee'] ?? 0.00,
                'status' => $data['status'] ?? 'pending',
            ]);
        } catch (PDOException $e) {
            if ($this->isDuplicateKeyError($e)) {
                throw new DuplicateRecordException('Mã lịch hẹn này đã tồn tại.');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE appointments
                SET appointment_code = :appointment_code,
                    patient_name = :patient_name,
                    patient_email = :patient_email,
                    doctor_name = :doctor_name,
                    appointment_date = :appointment_date,
                    fee = :fee,
                    status = :status,
                    updated_at = NOW()
                WHERE id = :id";

        if ($this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $sql = "UPDATE appointments
                    SET appointment_code = :appointment_code,
                        patient_name = :patient_name,
                        patient_email = :patient_email,
                        doctor_name = :doctor_name,
                        appointment_date = :appointment_date,
                        fee = :fee,
                        status = :status,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id";
        }

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'id' => $id,
                'appointment_code' => $data['appointment_code'],
                'patient_name' => $data['patient_name'],
                'patient_email' => $data['patient_email'] ?: null,
                'doctor_name' => $data['doctor_name'],
                'appointment_date' => $data['appointment_date'],
                'fee' => $data['fee'] ?? 0.00,
                'status' => $data['status'] ?? 'pending',
            ]);
        } catch (PDOException $e) {
            if ($this->isDuplicateKeyError($e)) {
                throw new DuplicateRecordException('Mã lịch hẹn này đã tồn tại.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM appointments WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function isDuplicateKeyError(PDOException $e): bool
    {
        $errorCode = $e->errorInfo[1] ?? null;
        if ($errorCode === 1062 || $errorCode === 19) {
            return true;
        }
        return str_contains(strtolower($e->getMessage()), 'unique');
    }
}
