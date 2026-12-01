USE employee_management;

-- 1. Ensure Departments exist (skips any that already exist)
INSERT IGNORE INTO departments (department_name, location) VALUES
('Engineering', 'Floor 2'),
('Human Resources', 'Floor 1'),
('Finance', 'Floor 3'),
('Marketing', 'Floor 1'),
('Operations', 'Floor 2');

-- 2. Ensure Roles exist (skips any that already exist)
INSERT IGNORE INTO roles (role_title, base_salary) VALUES
('Senior Developer', 150000.00),
('HR Specialist', 85000.00),
('Financial Analyst', 95000.00),
('Marketing Executive', 80000.00),
('Operations Coordinator', 78000.00),
('Software Engineer', 110000.00);

-- Store exact IDs safely so foreign keys never fail
SET @d1 = (SELECT department_id FROM departments WHERE department_name = 'Engineering');
SET @d2 = (SELECT department_id FROM departments WHERE department_name = 'Human Resources');
SET @d3 = (SELECT department_id FROM departments WHERE department_name = 'Finance');
SET @d4 = (SELECT department_id FROM departments WHERE department_name = 'Marketing');
SET @d5 = (SELECT department_id FROM departments WHERE department_name = 'Operations');

SET @r1 = (SELECT role_id FROM roles WHERE role_title = 'Senior Developer');
SET @r2 = (SELECT role_id FROM roles WHERE role_title = 'HR Specialist');
SET @r3 = (SELECT role_id FROM roles WHERE role_title = 'Financial Analyst');
SET @r4 = (SELECT role_id FROM roles WHERE role_title = 'Marketing Executive');
SET @r5 = (SELECT role_id FROM roles WHERE role_title = 'Operations Coordinator');
SET @r6 = (SELECT role_id FROM roles WHERE role_title = 'Software Engineer');

-- 3. Bulk Insert 50 Employees
INSERT INTO employees (first_name, last_name, email, phone, hire_date, salary, department_id, role_id, manager_id, status) VALUES
('Bilal', 'Ahmed', 'bilal.ahmed@ems.pk', '0300-2100001', '2024-01-15', 185000.00, @d1, @r1, NULL, 'Active'),
('Ayesha', 'Tariq', 'ayesha.tariq@ems.pk', '0321-2100002', '2024-02-01', 165000.00, @d2, @r2, NULL, 'Active'),
('Usman', 'Malik', 'usman.malik@ems.pk', '0333-2100003', '2024-02-12', 175000.00, @d3, @r3, NULL, 'Active'),
('Fatima', 'Raza', 'fatima.raza@ems.pk', '0345-2100004', '2024-03-05', 160000.00, @d4, @r4, NULL, 'Active'),
('Hamza', 'Sheikh', 'hamza.sheikh@ems.pk', '0312-2100005', '2024-03-18', 170000.00, @d5, @r5, NULL, 'Active'),
('Sara', 'Javed', 'sara.javed@ems.pk', '0301-2100006', '2024-04-02', 110000.00, @d1, @r6, NULL, 'Active'),
('Ali', 'Hassan', 'ali.hassan@ems.pk', '0322-2100007', '2024-04-14', 115000.00, @d1, @r6, NULL, 'Active'),
('Zoya', 'Kamran', 'zoya.kamran@ems.pk', '0334-2100008', '2024-05-01', 95000.00, @d2, @r2, NULL, 'Active'),
('Omar', 'Farooq', 'omar.farooq@ems.pk', '0346-2100009', '2024-05-19', 120000.00, @d3, @r3, NULL, 'Active'),
('Hina', 'Nasir', 'hina.nasir@ems.pk', '0313-2100010', '2024-06-03', 98000.00, @d4, @r4, NULL, 'On Leave'),
('Daniyal', 'Siddiqui', 'daniyal.siddiqui@ems.pk', '0302-2100011', '2024-06-15', 125000.00, @d1, @r6, NULL, 'Active'),
('Mahnoor', 'Iqbal', 'mahnoor.iqbal@ems.pk', '0323-2100012', '2024-07-01', 105000.00, @d1, @r6, NULL, 'Active'),
('Talha', 'Mahmood', 'talha.mahmood@ems.pk', '0335-2100013', '2024-07-10', 88000.00, @d5, @r5, NULL, 'Active'),
('Rabia', 'Aslam', 'rabia.aslam@ems.pk', '0347-2100014', '2024-07-22', 92000.00, @d2, @r2, NULL, 'Active'),
('Saad', 'Qureshi', 'saad.qureshi@ems.pk', '0314-2100015', '2024-08-04', 130000.00, @d1, @r1, NULL, 'Active'),
('Nimra', 'Khalid', 'nimra.khalid@ems.pk', '0303-2100016', '2024-08-18', 85000.00, @d4, @r4, NULL, 'Active'),
('Faisal', 'Butt', 'faisal.butt@ems.pk', '0324-2100017', '2024-09-01', 102000.00, @d3, @r3, NULL, 'Active'),
('Sana', 'Mirza', 'sana.mirza@ems.pk', '0336-2100018', '2024-09-12', 112000.00, @d1, @r6, NULL, 'Active'),
('Kamran', 'Akram', 'kamran.akram@ems.pk', '0348-2100019', '2024-09-25', 78000.00, @d5, @r5, NULL, 'Terminated'),
('Amina', 'Yousaf', 'amina.yousaf@ems.pk', '0315-2100020', '2024-10-03', 94000.00, @d2, @r2, NULL, 'Active'),
('Hassan', 'Rizvi', 'hassan.rizvi@ems.pk', '0304-2100021', '2024-10-15', 140000.00, @d1, @r1, NULL, 'Active'),
('Maryam', 'Zafar', 'maryam.zafar@ems.pk', '0325-2100022', '2024-11-01', 108000.00, @d1, @r6, NULL, 'Active'),
('Zeeshan', 'Haider', 'zeeshan.haider@ems.pk', '0337-2100023', '2024-11-11', 96000.00, @d3, @r3, NULL, 'Active'),
('Kiran', 'Shahzad', 'kiran.shahzad@ems.pk', '0349-2100024', '2024-11-24', 84000.00, @d4, @r4, NULL, 'Active'),
('Waqas', 'Chaudhry', 'waqas.chaudhry@ems.pk', '0316-2100025', '2024-12-05', 91000.00, @d5, @r5, NULL, 'On Leave'),
('Iqra', 'Nadeem', 'iqra.nadeem@ems.pk', '0305-2100026', '2025-01-08', 118000.00, @d1, @r6, NULL, 'Active'),
('Tariq', 'Mehmood', 'tariq.mehmood@ems.pk', '0326-2100027', '2025-01-20', 150000.00, @d3, @r3, NULL, 'Active'),
('Nadia', 'Saleem', 'nadia.saleem@ems.pk', '0331-2100028', '2025-02-02', 89000.00, @d2, @r2, NULL, 'Active'),
('Arslan', 'Bhatti', 'arslan.bhatti@ems.pk', '0341-2100029', '2025-02-14', 122000.00, @d1, @r6, NULL, 'Active'),
('Sadia', 'Anwar', 'sadia.anwar@ems.pk', '0317-2100030', '2025-02-26', 86000.00, @d4, @r4, NULL, 'Active'),
('Haris', 'Bashir', 'haris.bashir@ems.pk', '0306-2100031', '2025-03-10', 135000.00, @d1, @r1, NULL, 'Active'),
('Laiba', 'Saeed', 'laiba.saeed@ems.pk', '0327-2100032', '2025-03-21', 79000.00, @d5, @r5, NULL, 'Active'),
('Adnan', 'Ghafoor', 'adnan.ghafoor@ems.pk', '0332-2100033', '2025-04-03', 104000.00, @d3, @r3, NULL, 'Active'),
('Bushra', 'Hameed', 'bushra.hameed@ems.pk', '0342-2100034', '2025-04-16', 93000.00, @d2, @r2, NULL, 'Active'),
('Salman', 'Aziz', 'salman.aziz@ems.pk', '0318-2100035', '2025-05-01', 116000.00, @d1, @r6, NULL, 'Active'),
('Mehwish', 'Ashraf', 'mehwish.ashraf@ems.pk', '0307-2100036', '2025-05-14', 87000.00, @d4, @r4, NULL, 'Active'),
('Junaid', 'Latif', 'junaid.latif@ems.pk', '0328-2100037', '2025-06-02', 99000.00, @d5, @r5, NULL, 'Terminated'),
('Sidra', 'Waheed', 'sidra.waheed@ems.pk', '0338-2100038', '2025-06-18', 114000.00, @d1, @r6, NULL, 'Active'),
('Taimoor', 'Shah', 'taimoor.shah@ems.pk', '0343-2100039', '2025-07-04', 145000.00, @d1, @r1, NULL, 'Active'),
('Anam', 'Rafique', 'anam.rafique@ems.pk', '0319-2100040', '2025-07-19', 97000.00, @d3, @r3, NULL, 'Active'),
('Yasir', 'Mehmood', 'yasir.mehmood@ems.pk', '0308-2100041', '2025-08-01', 83000.00, @d5, @r5, NULL, 'Active'),
('Komal', 'Sarwar', 'komal.sarwar@ems.pk', '0329-2100042', '2025-08-15', 90000.00, @d2, @r2, NULL, 'Active'),
('Imran', 'Hashmi', 'imran.hashmi@ems.pk', '0339-2100043', '2025-09-01', 128000.00, @d1, @r6, NULL, 'Active'),
('Areeba', 'Noor', 'areeba.noor@ems.pk', '0344-2100044', '2025-09-14', 82000.00, @d4, @r4, NULL, 'On Leave'),
('Shahid', 'Afridi', 'shahid.afridi@ems.pk', '0311-2100045', '2025-10-01', 155000.00, @d1, @r1, NULL, 'Active'),
('Zainab', 'Fatima', 'zainab.fatima@ems.pk', '0309-2100046', '2025-10-16', 106000.00, @d3, @r3, NULL, 'Active'),
('Naveed', 'Akhtar', 'naveed.akhtar@ems.pk', '0320-2100047', '2025-11-03', 95000.00, @d5, @r5, NULL, 'Active'),
('Samina', 'Kausar', 'samina.kausar@ems.pk', '0330-2100048', '2025-11-18', 88000.00, @d2, @r2, NULL, 'Active'),
('Rizwan', 'Munir', 'rizwan.munir@ems.pk', '0340-2100049', '2025-12-01', 119000.00, @d1, @r6, NULL, 'Active'),
('Hafsa', 'Tariq', 'hafsa.tariq@ems.pk', '0310-2100050', '2025-12-15', 91000.00, @d4, @r4, NULL, 'Active');

-- 4. Assign Department Managers (first 5 leads manage their respective departments)
SET @m1 = (SELECT employee_id FROM employees WHERE email = 'bilal.ahmed@ems.pk');
SET @m2 = (SELECT employee_id FROM employees WHERE email = 'ayesha.tariq@ems.pk');
SET @m3 = (SELECT employee_id FROM employees WHERE email = 'usman.malik@ems.pk');
SET @m4 = (SELECT employee_id FROM employees WHERE email = 'fatima.raza@ems.pk');
SET @m5 = (SELECT employee_id FROM employees WHERE email = 'hamza.sheikh@ems.pk');

UPDATE employees SET manager_id = @m1 WHERE department_id = @d1 AND employee_id <> @m1;
UPDATE employees SET manager_id = @m2 WHERE department_id = @d2 AND employee_id <> @m2;
UPDATE employees SET manager_id = @m3 WHERE department_id = @d3 AND employee_id <> @m3;
UPDATE employees SET manager_id = @m4 WHERE department_id = @d4 AND employee_id <> @m4;
UPDATE employees SET manager_id = @m5 WHERE department_id = @d5 AND employee_id <> @m5;