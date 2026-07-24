<?php

class AppointmentController
{
    private function repository(): AppointmentRepository
    {
        $config = require __DIR__ . '/../../config/database.php';
        $pdo = (new Database($config))->getConnection();
        return new AppointmentRepository($pdo);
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

        $appointments = $repo->getPaginated($q, $perPage, $offset, $sort, $direction);

        view('appointments/index', compact('appointments', 'q', 'page', 'perPage', 'total', 'totalPages', 'sort', 'direction'));
    }

    public function create(): void
    {
        $errors = [];
        $defaultCode = 'APT-2026-' . str_pad((string) rand(100, 999), 4, '0', STR_PAD_LEFT);
        $defaultDate = date('Y-m-d\TH:i', strtotime('+1 day 09:00'));

        $old = [
            'appointment_code' => $defaultCode,
            'patient_name' => '',
            'patient_email' => '',
            'doctor_name' => 'Dr. Tran Duc Master',
            'appointment_date' => $defaultDate,
            'fee' => 350000,
            'status' => 'pending'
        ];
        view('appointments/create', compact('errors', 'old'));
    }

    public function store(): void
    {
        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = $data['values'];

        if (!empty($errors)) {
            view('appointments/create', compact('errors', 'old'));
            return;
        }

        try {
            $this->repository()->create($old);
            flash_set('success', 'Tạo lịch hẹn mới thành công.');
            redirect('/appointments');
        } catch (DuplicateRecordException $e) {
            $errors['appointment_code'] = $e->getMessage();
            view('appointments/create', compact('errors', 'old'));
        } catch (Exception $e) {
            log_error("Appointment store error: " . $e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $repo = $this->repository();
        $appointment = $repo->findById($id);

        if (!$appointment) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        // Format datetime for datetime-local field
        if (!empty($appointment['appointment_date'])) {
            $appointment['appointment_date'] = date('Y-m-d\TH:i', strtotime($appointment['appointment_date']));
        }

        $errors = [];
        $old = $appointment;
        view('appointments/edit', compact('appointment', 'errors', 'old', 'id'));
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $repo = $this->repository();
        $appointment = $repo->findById($id);

        if (!$appointment) {
            http_response_code(404);
            view('errors/404');
            return;
        }

        $data = $this->validate($_POST);
        $errors = $data['errors'];
        $old = array_merge($data['values'], ['id' => $id]);

        if (!empty($errors)) {
            view('appointments/edit', compact('appointment', 'errors', 'old', 'id'));
            return;
        }

        try {
            $repo->update($id, $data['values']);
            flash_set('success', 'Cập nhật lịch hẹn thành công.');
            redirect('/appointments');
        } catch (DuplicateRecordException $e) {
            $errors['appointment_code'] = $e->getMessage();
            view('appointments/edit', compact('appointment', 'errors', 'old', 'id'));
        } catch (Exception $e) {
            log_error("Appointment update error: " . $e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        try {
            $this->repository()->delete($id);
            flash_set('success', 'Đã xóa lịch hẹn thành công.');
            redirect('/appointments');
        } catch (Exception $e) {
            log_error("Appointment delete error: " . $e->getMessage());
            http_response_code(500);
            view('errors/500');
        }
    }

    private function validate(array $input): array
    {
        $values = [
            'appointment_code' => trim($input['appointment_code'] ?? ''),
            'patient_name' => trim($input['patient_name'] ?? ''),
            'patient_email' => trim($input['patient_email'] ?? ''),
            'doctor_name' => trim($input['doctor_name'] ?? ''),
            'appointment_date' => trim($input['appointment_date'] ?? ''),
            'fee' => (float) ($input['fee'] ?? 0),
            'status' => trim($input['status'] ?? 'pending'),
        ];
        $errors = [];
        $allowedStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

        if ($values['appointment_code'] === '') {
            $errors['appointment_code'] = 'Vui lòng nhập mã lịch hẹn.';
        }
        if ($values['patient_name'] === '') {
            $errors['patient_name'] = 'Vui lòng nhập tên bệnh nhân.';
        }
        if ($values['patient_email'] !== '' && !filter_var($values['patient_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['patient_email'] = 'Email bệnh nhân không đúng định dạng.';
        }
        if ($values['doctor_name'] === '') {
            $errors['doctor_name'] = 'Vui lòng nhập tên bác sĩ phụ trách.';
        }
        if ($values['appointment_date'] === '') {
            $errors['appointment_date'] = 'Vui lòng chọn thời gian khám.';
        }
        if ($values['fee'] < 0) {
            $errors['fee'] = 'Chi phí khám không được âm.';
        }
        if (!in_array($values['status'], $allowedStatuses, true)) {
            $errors['status'] = 'Trạng thái lịch hẹn không hợp lệ.';
        }

        return ['values' => $values, 'errors' => $errors];
    }
}
