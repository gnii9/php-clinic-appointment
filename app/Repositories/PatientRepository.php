<?php

class PatientRepository
{
    public function __construct(private PDO $db) {}

    public function countAll(string $keyword = ''): int
    {
        $sql = "SELECT COUNT(*) AS total FROM patients";
        $params = [];

        if ($keyword !== '') {
            $sql .= " WHERE name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword";
            $params['keyword'] = '%' . $keyword . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return (int) ($row['total'] ?? 0);
    }

    public function getPaginated(string $keyword, int $limit, int $offset, string $sort, string $direction): array
    {
        $allowedSorts = ['id', 'name', 'email', 'phone', 'gender', 'status', 'created_at'];
        $allowedDirections = ['asc', 'desc'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }
        if (!in_array(strtolower($direction), $allowedDirections, true)) {
            $direction = 'desc';
        }

        $sql = "SELECT id, name, email, phone, gender, status, note, created_at FROM patients";
        $params = [];

        if ($keyword !== '') {
            $sql .= " WHERE name LIKE :keyword OR email LIKE :keyword OR phone LIKE :keyword";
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
        $stmt = $this->db->prepare("SELECT * FROM patients WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO patients (name, email, phone, gender, status, note)
                VALUES (:name, :email, :phone, :gender, :status, :note)";
        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?: null,
                'gender' => $data['gender'] ?? 'other',
                'status' => $data['status'] ?? 'active',
                'note' => $data['note'] ?: null,
            ]);
        } catch (PDOException $e) {
            if ($this->isDuplicateKeyError($e)) {
                throw new DuplicateRecordException('Email này đã tồn tại trong hệ thống.');
            }
            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE patients
                SET name = :name, email = :email, phone = :phone,
                    gender = :gender, status = :status, note = :note, updated_at = NOW()
                WHERE id = :id";

        // If SQLite, handle updated_at fallback
        if ($this->db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $sql = "UPDATE patients
                    SET name = :name, email = :email, phone = :phone,
                        gender = :gender, status = :status, note = :note, updated_at = CURRENT_TIMESTAMP
                    WHERE id = :id";
        }

        try {
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                'id' => $id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?: null,
                'gender' => $data['gender'] ?? 'other',
                'status' => $data['status'] ?? 'active',
                'note' => $data['note'] ?: null,
            ]);
        } catch (PDOException $e) {
            if ($this->isDuplicateKeyError($e)) {
                throw new DuplicateRecordException('Email này đã tồn tại trong hệ thống.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM patients WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    private function isDuplicateKeyError(PDOException $e): bool
    {
        // MySQL error code 1062 or SQLite code 19 / UNIQUE constraint
        $errorCode = $e->errorInfo[1] ?? null;
        if ($errorCode === 1062 || $errorCode === 19) {
            return true;
        }
        return str_contains(strtolower($e->getMessage()), 'unique');
    }
}
