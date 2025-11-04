<?php
require_once "auth.php";
require_once "../classes/student.php";
$studentObj = new Student();

$deletedStudents = $studentObj->viewDeletedStudents();

// check for messages from restore/permanent delete actions
$alert_message = '';
$alert_type = '';
if (isset($_GET['message'])) {
    $alert_message = htmlspecialchars($_GET['message']);
    $alert_type = 'success';
} elseif (isset($_GET['error'])) {
    $alert_message = htmlspecialchars($_GET['error']);
    $alert_type = 'danger';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recycle Bin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <style>
       
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; margin: 0; padding-top: 80px; }
        .admin-main { padding: 2rem; max-width: 1200px; margin: 2rem auto; width: 90%; background-color: #fff; border-radius: 10px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid #eee; padding-bottom: 1rem;}
        .page-header h2 { margin: 0; color: #333; }
        .back-btn { background-color: #6c757d; color: #fff; padding: 0.6rem 1.2rem; border-radius: 6px; text-decoration: none; font-size: 0.9rem; transition: background-color 0.3s ease; }
        .back-btn:hover { background-color: #5a6268; }
        .back-btn i { margin-right: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        table th, table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { background-color: #f9f9f9; font-weight: 600; color: #555; }
        .action-links a { text-decoration: none; margin-right: 10px; font-size: 0.9rem; padding: 4px 8px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px; }
        .action-links a.restore { background-color: #e6f7ff; color: #007bff; }
        .action-links a.perm-delete { background-color: #ffebee; color: #dc3545; }
        .no-records { text-align: center; padding: 2rem; color: #777; }
        .alert { padding: 1rem 1.25rem; margin-bottom: 1.5rem; border: 1px solid transparent; border-radius: 8px; font-size: 1rem; display: flex; justify-content: space-between; align-items: center; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
        .alert .close-btn { background: none; border: none; font-size: 1.5rem; font-weight: bold; color: inherit; opacity: 0.6; cursor: pointer; padding: 0 0.5rem; }
        .alert .close-btn:hover { opacity: 1; }
    </style>
</head>
<body>
    <header class="admin-header">
        <h1>Recycle Bin</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</span>
            <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <main class="admin-main">
        <div class="page-header">
            <h2>Deleted Student Records</h2>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <?php if (!empty($alert_message)): ?>
            <div class="alert alert-<?php echo $alert_type; ?>" id="alert-box">
                <span><i class="fas fa-<?php echo ($alert_type == 'success' ? 'check-circle' : 'exclamation-triangle'); ?>"></i> <?php echo $alert_message; ?></span>
                <button class="close-btn" onclick="document.getElementById('alert-box').style.display='none'">&times;</button>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Academic Program</th>
                    <th>Date Deleted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($deletedStudents)): ?>
                    <tr>
                        <td colspan="4" class="no-records">Recycle Bin is empty.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($deletedStudents as $student): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($student['academic_program'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($student['deleted_at'])); ?></td>
                            <td class="action-links">
                                <a href="restore_student.php?id=<?php echo $student['student_id']; ?>" class="restore" onclick="return confirm('Are you sure you want to restore this record?');"><i class="fas fa-undo"></i> Restore</a>
                                <a href="permanent_delete_student.php?id=<?php echo $student['student_id']; ?>" class="perm-delete"><i class="fas fa-trash-alt"></i> Delete Permanently</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>