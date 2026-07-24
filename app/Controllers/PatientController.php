<?php

class PatientController
{
    private function repository(): PatientRepository
    {
        $config = require __DIR__ . '/../../config/database.php';
        $pdo = (new Database($config))->getConnection();
        return new PatientRepository($pdo);
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 5;
        $sort = $_GET['sort'] ?? 'created_at';
        $direction = $_GET['direction'] ?? 'desc';
        $offset = ($page - 1) * $perPage;

        $repo = $this->repository();
        $total = $repo->countAll($q);
        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page > $totalPages && $totalPages > 0) {
            $page = $totalPages;
            $offset = ($page - 1) * $perPage;
        }

        $patients = $repo->getPaginated($q, $perPage, $offset, $sort, $direction);

        view('patients/index', compact('patients', 'q', 'page', 'perPage', 'total', 'totalPages', 'sort', 'direction'));
    }

    public function create(): void
    {
        $errors = [];
        $old = ['name' => '', 'email' => '', 'phone' => '', 'gender' => 'female', 'status' => 'active', 'note' => ''];
        view('patients/create', compact('errors', 'old'));
    }

    public function store(): void
    {
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('patients/create', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->create($old);
            flash_set('success', 'Tạo mới bệnh nhân thành công.');
            redirect('/patients');
        } catch (DuplicateRecordException $e) {
            $errors['email'] = $e->getMessage();
            view('patients/create', compact('errors', 'old'));
        } catch (Exception $e) {
            log_error("Patient store error: " . $e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $repo = $this->repository();
        $patient = $repo->findById($id);

        if (!$patient) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $errors = [];
        $old = $patient;
        view('patients/edit', compact('patient', 'errors', 'old', 'id'));
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $repo = $this->repository();
        $patient = $repo->findById($id);

        if (!$patient) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = array_merge($data['values'], ['id' => $id]);

        if (!empty($errors)) {
            view('patients/edit', compact('patient', 'errors', 'old', 'id'));
            return;
        }

        try {
            $repo->update($id, $data['values']);
            flash_set('success', 'Cập nhật thông tin bệnh nhân thành công.');
            redirect('/patients');
        } catch (DuplicateRecordException $e) {
            $errors['email'] = $e->getMessage();
            view('patients/edit', compact('patient', 'errors', 'old', 'id'));
        } catch (Exception $e) {
            log_error("Patient update error: " . $e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            $this->repository()->delete($id);
            flash_set('success', 'Xóa thông tin bệnh nhân thành công.');
            redirect('/patients');
        } catch (Exception $e) {
            log_error("Patient delete error: " . $e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    private function validate(array $input): array
    {
        $values = [
            'name' => trim($input['name'] ?? ''),
            'email' => trim($input['email'] ?? ''),
            'phone' => trim($input['phone'] ?? ''),
            'gender' => trim($input['gender'] ?? 'other'),
            'status' => trim($input['status'] ?? 'active'),
            'note' => trim($input['note'] ?? ''),
        ];
        $errors = [];
        $allowedGenders = ['male', 'female', 'other'];
        $allowedStatuses = ['active', 'inactive'];

        if ($values['name'] === '') {
            $errors['name'] = 'Vui lòng nhập họ tên bệnh nhân.';
        }
        if ($values['email'] === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }

        if (!in_array($values['gender'], $allowedGenders, true)) {
            $errors['gender'] = 'Giới tính không hợp lệ.';
        }
        if (!in_array($values['status'], $allowedStatuses, true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }

        return ['values' => $values, 'errors' => $errors];
    }
}
