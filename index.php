<?php
require 'db.php';
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action     = $_POST['action'] ?? '';
    $manager_id = !empty($_POST['manager_id']) ? (int)$_POST['manager_id'] : null;

    try {
        if ($action === 'create') {
            $stmt = $pdo->prepare("
                INSERT INTO employees (first_name, last_name, email, phone, hire_date, salary, department_id, role_id, manager_id, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                trim($_POST['first_name']),
                trim($_POST['last_name']),
                trim($_POST['email']),
                trim($_POST['phone']),
                $_POST['hire_date'],
                (float)$_POST['salary'],
                (int)$_POST['department_id'],
                (int)$_POST['role_id'],
                $manager_id,
                $_POST['status']
            ]);
            $msg = "Employee added successfully.";
        } elseif ($action === 'update') {
            $id = (int)$_POST['employee_id'];
            if ($manager_id === $id) {
                $manager_id = null;
            }
            $stmt = $pdo->prepare("
                UPDATE employees
                SET first_name=?, last_name=?, email=?, phone=?, hire_date=?, salary=?, department_id=?, role_id=?, manager_id=?, status=?
                WHERE employee_id=?
            ");
            $stmt->execute([
                trim($_POST['first_name']),
                trim($_POST['last_name']),
                trim($_POST['email']),
                trim($_POST['phone']),
                $_POST['hire_date'],
                (float)$_POST['salary'],
                (int)$_POST['department_id'],
                (int)$_POST['role_id'],
                $manager_id,
                $_POST['status'],
                $id
            ]);
            $msg = "Employee updated successfully.";
        } elseif ($action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM employees WHERE employee_id = ?");
            $stmt->execute([(int)$_POST['employee_id']]);
            $msg = "Employee deleted.";
        }
    } catch (PDOException $e) {
        $err = "Database error: Check that email and phone number are unique.";
    }
}

$editEmp = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE employee_id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editEmp = $stmt->fetch();
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();
$roles       = $pdo->query("SELECT * FROM roles ORDER BY role_title")->fetchAll();
$managers    = $pdo->query("SELECT employee_id, first_name, last_name FROM employees ORDER BY first_name")->fetchAll();

$employees = $pdo->query("
    SELECT e.*, d.department_name, r.role_title,
           CONCAT(m.first_name, ' ', m.last_name) AS manager_name
    FROM employees e
    JOIN departments d ON e.department_id = d.department_id
    JOIN roles r ON e.role_id = r.role_id
    LEFT JOIN employees m ON e.manager_id = m.employee_id
    ORDER BY e.employee_id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees - EMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Employee Management System</h1>
    <nav>
        <a href="index.php" class="active">Employees</a>
        <a href="setup.php">Departments &amp; Roles</a>
    </nav>

    <?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?>

    <?php if (empty($departments) || empty($roles)): ?>
        <div class="alert error">
            Create at least one Department and one Role in <a href="setup.php">Departments &amp; Roles</a> before adding employees.
        </div>
    <?php endif; ?>

    <!-- CREATE / UPDATE FORM -->
    <div class="card">
        <h2><?= $editEmp ? 'Edit Employee #' . e($editEmp['employee_id']) : 'Add New Employee' ?></h2>
        <form id="employeeForm" method="POST" novalidate>
            <input type="hidden" name="action" value="<?= $editEmp ? 'update' : 'create' ?>">
            <?php if ($editEmp): ?>
                <input type="hidden" name="employee_id" value="<?= e($editEmp['employee_id']) ?>">
            <?php endif; ?>

            <div class="grid">
                <label>First Name
                    <input type="text" name="first_name" value="<?= e($editEmp['first_name'] ?? '') ?>">
                    <span class="field-error"></span>
                </label>
                <label>Last Name
                    <input type="text" name="last_name" value="<?= e($editEmp['last_name'] ?? '') ?>">
                    <span class="field-error"></span>
                </label>
                <label>Email
                    <input type="email" name="email" value="<?= e($editEmp['email'] ?? '') ?>">
                    <span class="field-error"></span>
                </label>
                <label>Phone
                    <input type="tel" name="phone" maxlength="12" placeholder="03XX-XXXXXXX" value="<?= e($editEmp['phone'] ?? '') ?>">
                    <span class="field-error"></span>
                </label>
                <label>Hire Date
                    <input type="date" name="hire_date" value="<?= e($editEmp['hire_date'] ?? date('Y-m-d')) ?>">
                    <span class="field-error"></span>
                </label>
                <label>Salary
                    <input type="number" step="0.01" name="salary" value="<?= e($editEmp['salary'] ?? '') ?>">
                    <span class="field-error"></span>
                </label>
                <label>Department
                    <select name="department_id">
                        <option value="">-- Select --</option>
                        <?php foreach ($departments as $d): ?>
                            <option value="<?= e($d['department_id']) ?>" <?= (($editEmp['department_id'] ?? '') == $d['department_id']) ? 'selected' : '' ?>>
                                <?= e($d['department_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-error"></span>
                </label>
                <label>Role
                    <select name="role_id">
                        <option value="">-- Select --</option>
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= e($r['role_id']) ?>" <?= (($editEmp['role_id'] ?? '') == $r['role_id']) ? 'selected' : '' ?>>
                                <?= e($r['role_title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-error"></span>
                </label>
                <label>Manager (Optional)
                    <select name="manager_id">
                        <option value="">None (Top Level)</option>
                        <?php foreach ($managers as $m): ?>
                            <?php if ($editEmp && $editEmp['employee_id'] == $m['employee_id']) continue; ?>
                            <option value="<?= e($m['employee_id']) ?>" <?= (($editEmp['manager_id'] ?? '') == $m['employee_id']) ? 'selected' : '' ?>>
                                <?= e($m['first_name'] . ' ' . $m['last_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-error"></span>
                </label>
                <label>Status
                    <select name="status">
                        <?php foreach (['Active', 'On Leave', 'Terminated'] as $st): ?>
                            <option value="<?= $st ?>" <?= (($editEmp['status'] ?? 'Active') === $st) ? 'selected' : '' ?>>
                                <?= $st ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="field-error"></span>
                </label>
            </div>

            <div style="margin-top: 14px; display: flex; gap: 8px;">
                <button type="submit"><?= $editEmp ? 'Update Employee' : 'Save Employee' ?></button>
                <?php if ($editEmp): ?>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- READ TABLE -->
    <div class="card">
        <h2>Employee Directory</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email / Phone</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Manager</th>
                    <th>Salary</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($employees)): ?>
                <tr><td colspan="9">No employees found.</td></tr>
            <?php endif; ?>
            <?php foreach ($employees as $emp): ?>
                <tr>
                    <td><?= e($emp['employee_id']) ?></td>
                    <td><strong><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?></strong><br><small>Hired: <?= e($emp['hire_date']) ?></small></td>
                    <td><?= e($emp['email']) ?><br><small><?= e($emp['phone']) ?></small></td>
                    <td><?= e($emp['department_name']) ?></td>
                    <td><?= e($emp['role_title']) ?></td>
                    <td><?= e($emp['manager_name'] ?: '—') ?></td>
                    <td><?= number_format((float)$emp['salary'], 2) ?></td>
                    <td><?= e($emp['status']) ?></td>
                    <td style="white-space: nowrap;">
                        <a href="index.php?edit=<?= e($emp['employee_id']) ?>" class="btn btn-edit">Edit</a>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this employee?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="employee_id" value="<?= e($emp['employee_id']) ?>">
                            <button type="submit" class="btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="validation.js"></script>
</body>
</html>