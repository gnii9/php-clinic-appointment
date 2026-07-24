-- Seed Data for Mini Clinic Appointment DB App (Lab 05)
USE web_php_clinic_lab05;

-- Clear old records
DELETE FROM appointments;
DELETE FROM patients;
DELETE FROM users;

-- 1. Users Seed
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin Clinic', 'admin@clinic.com', '$2y$10$examplehashadmin', 'admin'),
('Reception Staff', 'reception@clinic.com', '$2y$10$examplehashstaff', 'staff');

-- 2. Patients Seed (15+ records for pagination testing)
INSERT INTO patients (name, email, phone, gender, status, note, created_at) VALUES
('Nguyen Van An', 'an.nguyen@clinic-demo.com', '0901000001', 'male', 'active', 'Bệnh nhân tái khám tim mạch', '2026-07-01 08:30:00'),
('Tran Thi Bich', 'bich.tran@clinic-demo.com', '0901000002', 'female', 'active', 'Khám sức khỏe tổng quát', '2026-07-02 09:15:00'),
('Le Van Cuong', 'cuong.le@clinic-demo.com', '0901000003', 'male', 'active', 'Kiểm tra đường huyết định kỳ', '2026-07-03 10:00:00'),
('Pham Thi Dung', 'dung.pham@clinic-demo.com', '0901000004', 'female', 'inactive', 'Tạm ngưng điều trị', '2026-07-04 11:20:00'),
('Hoang Van Em', 'em.hoang@clinic-demo.com', '0901000005', 'male', 'active', 'Tư vấn dinh dưỡng chuyên sâu', '2026-07-05 14:00:00'),
('Vo Thi Giang', 'giang.vo@clinic-demo.com', '0901000006', 'female', 'active', 'Khám mắt và đo độ cận', '2026-07-06 15:30:00'),
('Dang Van Ha', 'ha.dang@clinic-demo.com', '0901000007', 'male', 'active', 'Khám tai mũi họng', '2026-07-07 08:45:00'),
('Bui Thi Inh', 'inh.bui@clinic-demo.com', '0901000008', 'female', 'active', 'Khám răng nha khoa', '2026-07-08 09:50:00'),
('Ngo Van Khanh', 'khanh.ngo@clinic-demo.com', '0901000009', 'male', 'active', 'Chụp X-quang khớp gối', '2026-07-09 10:30:00'),
('Dinh Thi Lan', 'lan.dinh@clinic-demo.com', '0901000010', 'female', 'inactive', 'Bệnh nhân chưa sắp xếp được lịch', '2026-07-10 13:15:00'),
('Truong Van Minh', 'minh.truong@clinic-demo.com', '0901000011', 'male', 'active', 'Khám da liễu', '2026-07-11 14:45:00'),
('Phan Thi Nam', 'nam.phan@clinic-demo.com', '0901000012', 'female', 'active', 'Đo huyết áp và tư vấn', '2026-07-12 16:00:00'),
('Doan Van Oanh', 'oanh.doan@clinic-demo.com', '0901000013', 'male', 'active', 'Tái khám thần kinh', '2026-07-13 09:00:00'),
('Duong Thi Phuong', 'phuong.duong@clinic-demo.com', '0901000014', 'female', 'active', 'Khám tổng quát và thử máu', '2026-07-14 10:40:00'),
('Lao Van Quan', 'quan.lao@clinic-demo.com', '0901000015', 'male', 'active', 'Tư vấn dị ứng thời tiết', '2026-07-15 11:10:00'),
('Mai Thi Quynh', 'quynh.mai@clinic-demo.com', '0901000016', 'female', 'active', 'Khám chuyên khoa hô hấp', '2026-07-16 15:00:00');

-- 3. Appointments Seed (15+ records for pagination testing)
INSERT INTO appointments (appointment_code, patient_name, patient_email, doctor_name, appointment_date, fee, status, created_at) VALUES
('APT-2026-0001', 'Nguyen Van An', 'an.nguyen@clinic-demo.com', 'Dr. Tran Duc Master', '2026-07-21 09:00:00', 350000.00, 'confirmed', '2026-07-01 09:00:00'),
('APT-2026-0002', 'Tran Thi Bich', 'bich.tran@clinic-demo.com', 'Dr. Le Thi Thanh', '2026-07-21 10:30:00', 500000.00, 'pending', '2026-07-02 09:30:00'),
('APT-2026-0003', 'Le Van Cuong', 'cuong.le@clinic-demo.com', 'Dr. Tran Duc Master', '2026-07-22 08:30:00', 300000.00, 'completed', '2026-07-03 10:15:00'),
('APT-2026-0004', 'Pham Thi Dung', 'dung.pham@clinic-demo.com', 'Dr. Pham Hoang Nam', '2026-07-22 14:00:00', 450000.00, 'cancelled', '2026-07-04 11:30:00'),
('APT-2026-0005', 'Hoang Van Em', 'em.hoang@clinic-demo.com', 'Dr. Le Thi Thanh', '2026-07-23 09:15:00', 600000.00, 'confirmed', '2026-07-05 14:20:00'),
('APT-2026-0006', 'Vo Thi Giang', 'giang.vo@clinic-demo.com', 'Dr. Nguyen Anh Tu', '2026-07-23 11:00:00', 250000.00, 'pending', '2026-07-06 15:45:00'),
('APT-2026-0007', 'Dang Van Ha', 'ha.dang@clinic-demo.com', 'Dr. Pham Hoang Nam', '2026-07-24 10:00:00', 350000.00, 'confirmed', '2026-07-07 09:00:00'),
('APT-2026-0008', 'Bui Thi Inh', 'inh.bui@clinic-demo.com', 'Dr. Nguyen Anh Tu', '2026-07-24 15:30:00', 400000.00, 'completed', '2026-07-08 10:00:00'),
('APT-2026-0009', 'Ngo Van Khanh', 'khanh.ngo@clinic-demo.com', 'Dr. Tran Duc Master', '2026-07-25 08:45:00', 550000.00, 'pending', '2026-07-09 10:45:00'),
('APT-2026-0010', 'Dinh Thi Lan', 'lan.dinh@clinic-demo.com', 'Dr. Le Thi Thanh', '2026-07-25 13:30:00', 300000.00, 'cancelled', '2026-07-10 13:30:00'),
('APT-2026-0011', 'Truong Van Minh', 'minh.truong@clinic-demo.com', 'Dr. Pham Hoang Nam', '2026-07-26 09:30:00', 480000.00, 'confirmed', '2026-07-11 15:00:00'),
('APT-2026-0012', 'Phan Thi Nam', 'nam.phan@clinic-demo.com', 'Dr. Nguyen Anh Tu', '2026-07-26 14:15:00', 320000.00, 'pending', '2026-07-12 16:15:00'),
('APT-2026-0013', 'Doan Van Oanh', 'oanh.doan@clinic-demo.com', 'Dr. Tran Duc Master', '2026-07-27 10:30:00', 500000.00, 'completed', '2026-07-13 09:15:00'),
('APT-2026-0014', 'Duong Thi Phuong', 'phuong.duong@clinic-demo.com', 'Dr. Le Thi Thanh', '2026-07-27 15:00:00', 650000.00, 'confirmed', '2026-07-14 11:00:00'),
('APT-2026-0015', 'Lao Van Quan', 'quan.lao@clinic-demo.com', 'Dr. Pham Hoang Nam', '2026-07-28 09:00:00', 280000.00, 'pending', '2026-07-15 11:30:00'),
('APT-2026-0016', 'Mai Thi Quynh', 'quynh.mai@clinic-demo.com', 'Dr. Nguyen Anh Tu', '2026-07-28 11:30:00', 420000.00, 'confirmed', '2026-07-16 15:30:00');
