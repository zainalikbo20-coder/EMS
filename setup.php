<?php
require 'db.php';
$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'add_dept') {
            $stmt = $pdo->prepare("INSERT INTO departments (department_name, location) VALUES (?, ?)");
            $stmt->execute([trim($_POST['department_name']), trim($_POST['location'])]);
            $msg = "Department added.";
        } elseif ($action === 'del_dept') {
            $stmt = $pdo->prepare("DELETE FROM departments WHERE department_id = ?");
            $stmt->execute([(int)$_POST['department_id']]);
            $msg = "Department deleted.";
        } elseif ($action === 'add_role') {
            $stmt = $pdo->prepare("INSERT INTO roles (role_title, base_salary) VALUES (?, ?)");
            $stmt->execute([trim($_POST['role_title']), (float)$_POST['base_salary']]);
            $msg = "Role added.";
        } elseif ($action === 'del_role') {
            $stmt = $pdo->prepare("DELETE FROM roles WHERE role_id = ?");
            $stmt->execute([(int)$_POST['role_id']]);
            $msg = "Role deleted.";
        }
    } catch (PDOException $e) {
        $err = "Operation blocked by database rules: duplicate name or record is currently assigned to employees.";
    }
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY department_id")->fetchAll();
$roles       = $pdo->query("SELECT * FROM roles ORDER BY role_id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Departments & Roles - EMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Employee Management System</h1>
    <nav>
        <a href="index.php">Employees</a>
        <a href="setup.php" class="active">Departments &amp; Roles</a>
    </nav>

    <?php if ($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?>

    <div class="two-col">
        <!-- DEPARTMENTS -->
        <div class="card">
            <h2>Departments</h2>
            <form id="deptForm" method="POST" novalidate class="grid" style="margin-bottom: 16px;">
                <input type="hidden" name="action" value="add_dept">
                <label>Department Name
                    <input type="text" name="department_name" placeholder="e.g. Engineering">
                    <span class="field-error"></span>
                </label>
                <label>Location
                    <input type="text" name="location" placeholder="e.g. Floor 2">
                    <span class="field-error"></span>
                </label>
                <div style="align-self: center;"><button type="submit">Add Department</button></div>
            </form>
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($departments as $d): ?>
                    <tr>
                        <td><?= e($d['department_id']) ?></td>
                        <td><?= e($d['department_name']) ?></td>
                        <td><?= e($d['location']) ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete this department?');">
                                <input type="hidden" name="action" value="del_dept">
                                <input type="hidden" name="department_id" value="<?= e($d['department_id']) ?>">
                                <button type="submit" class="btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ROLES -->
        <div class="card">
            <h2>Roles</h2>
            <form id="roleForm" method="POST" novalidate class="grid" style="margin-bottom: 16px;">
                <input type="hidden" name="action" value="add_role">
                <label>Role Title
                    <input type="text" name="role_title" placeholder="e.g. Backend Developer">
                    <span class="field-error"></span>
                </label>
                <label>Base Salary
                    <input type="number" step="0.01" name="base_salary" placeholder="80000">
                    <span class="field-error"></span>
                </label>
                <div style="align-self: center;"><button type="submit">Add Role</button></div>
            </form>
            <table>
                <thead><tr><th>ID</th><th>Title</th><th>Base Salary</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($roles as $r): ?>
                    <tr>
                        <td><?= e($r['role_id']) ?></td>
                        <td><?= e($r['role_title']) ?></td>
                        <td><?= number_format((float)$r['base_salary'], 2) ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete this role?');">
                                <input type="hidden" name="action" value="del_role">
                                <input type="hidden" name="role_id" value="<?= e($r['role_id']) ?>">
                                <button type="submit" class="btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="validation.js"></script>
</body>
</html>