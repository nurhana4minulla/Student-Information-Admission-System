<?php
// secure 
require_once "auth.php"; 

require_once "../classes/student.php";
$studentObj = new Student();

$searchTerm = $_GET['search'] ?? '';
$filterProgram = $_GET['program'] ?? '';
$filterStatus = $_GET['status'] ?? '';

$students = $studentObj->viewAllStudents($searchTerm, $filterProgram, $filterStatus);

function getDistinctValues($column) {
    global $studentObj; 
    $conn = $studentObj->connect(); 
    try {
        $sql = "SELECT DISTINCT $column FROM admission WHERE $column IS NOT NULL AND $column != '' ORDER BY $column ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN); // fetch only the column values
    } catch (PDOException $e) {
        error_log("Error getting distinct $column: " . $e->getMessage());
        return [];
    }
}
$programs = getDistinctValues('academic_program');
$statuses = getDistinctValues('enrollment_status');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .admin-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .admin-header {
            background-color: #A40404;
            color: #fff;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .admin-header h1 { margin: 0; font-size: 1.5rem; }
        .admin-header .user-info { display: flex; align-items: center; }
        .admin-header .user-info span { margin-right: 1.5rem; }
        .admin-header .user-info a { color: #fff; text-decoration: none; background-color: #8c0303; padding: 0.5rem 1rem; border-radius: 6px; transition: background-color 0.3s ease; }
        .admin-header .user-info a:hover { background-color: #6a0202; }

        .admin-main {
            padding: 2rem;
            max-width: 1200px;
            margin: 2rem auto;
            width: 90%;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
       
        .toolbar {
            display: flex;
            justify-content: space-between; 
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap; 
            gap: 1.5rem; 
            border-bottom: 1px solid #eee;
            padding-bottom: 1.5rem;
        }
        .filter-controls {
            display: flex;
            align-items: center;
            gap: 0.75rem; 
            flex-wrap: wrap; 
            flex-grow: 1; 
            background-color: #f8f9fa; 
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        .filter-controls input[type="search"],
        .filter-controls select {
            padding: 0.6rem 0.8rem;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 0.9rem;
            min-width: 150px; 
            flex-grow: 1; 
        }
         .filter-controls input[type="search"] {
            min-width: 200px; 
         }

        .filter-controls button,
        .filter-controls a.btn {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none; 
            display: inline-flex; 
            align-items: center;
            gap: 0.4rem;
            white-space: nowrap; 
        }
        .filter-btn { background-color: #007bff; color: white; }
        .filter-btn:hover { background-color: #0056b3; }
        .reset-btn { background-color: #6c757d; color: white; }
        .reset-btn:hover { background-color: #5a6268; }

        .add-btn {
            background-color: #28a745;
            color: #fff;
            padding: 0.75rem 1.25rem;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .add-btn:hover { background-color: #218838; }
     
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        table thead { background-color: #f9f9f9; }
        table th, table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { font-weight: 600; color: #555; }
        table tbody tr:hover { background-color: #f1f1f1; }
        .action-links a { color: #007bff; text-decoration: none; margin-right: 10px; font-size: 0.9rem; padding: 4px 8px; border-radius: 4px; }
        .action-links a.view { background-color: #e6f7ff; color: #0056b3; }
        .action-links a.edit { background-color: #fffbe6; color: #b38600; }
        .action-links a.delete { background-color: #ffebee; color: #dc3545; }
        .action-links a.delete:hover { background-color: #dc3545; color: #fff; }
        .no-records { text-align: center; padding: 2rem; color: #777; }
        
        .filter-status {
           margin-bottom: 1.5rem;
           padding: 10px;
           background-color: #eef;
           border-radius: 5px;
           border: 1px solid #ccd;
           font-size: 0.95em;
        }

        .alert {
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .alert .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            font-weight: bold;
            color: inherit; 
            opacity: 0.6;
            cursor: pointer;
            padding: 0 0.5rem;
        }
         .alert .close-btn:hover {
            opacity: 1;
        }
        
    </style>
</head>
<body>

    <div class="admin-wrapper">
        <header class="admin-header">
            <h1>Admin Dashboard</h1>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</span>
                <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </header>

        <main class="admin-main">
            <?php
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

                <?php if (!empty($alert_message)): ?>
                    <div class="alert alert-<?php echo $alert_type; ?>" id="alert-box">
                        <span><i class="fas fa-<?php echo ($alert_type == 'success' ? 'check-circle' : 'exclamation-triangle'); ?>"></i> <?php echo $alert_message; ?></span>
                        <button class="close-btn" onclick="document.getElementById('alert-box').style.display='none'">&times;</button>
                    </div>
                <?php endif; ?>

        <div style="text-align: right; margin-bottom: 1rem;">
            <a href="recycle_bin.php" style="color: #6c757d; text-decoration: none;"><i class="fas fa-trash-restore"></i> View Recycle Bin</a>
        </div>

            <div class="toolbar">
                <div class="filter-controls">
                    <form action="dashboard.php" method="GET" class="filter-form">
                        <input type="search" name="search" placeholder="Search name or program..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                        
                        <select name="program">
                            <option value="">Filter by Program</option>
                            <?php foreach ($programs as $program): ?>
                                <option value="<?php echo htmlspecialchars($program); ?>" <?php echo ($filterProgram == $program) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($program); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="status">
                            <option value="">Filter by Status</option>
                            <?php foreach ($statuses as $status): ?>
                                <option value="<?php echo htmlspecialchars($status); ?>" <?php echo ($filterStatus == $status) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($status); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit" class="filter-btn"><i class="fas fa-filter"></i> Apply</button>
                        <a href="dashboard.php" class="reset-btn btn"><i class="fas fa-undo"></i> Reset</a>
                    </form>
                </div>

                <a href="add_student.php" target="_blank" class="add-btn">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
            </div>
            
            <?php if (!empty($searchTerm) || !empty($filterProgram) || !empty($filterStatus)): ?>
                <div class="filter-status">
                    Showing results
                    <?php if (!empty($searchTerm)): ?>
                        for "<strong><?php echo htmlspecialchars($searchTerm); ?></strong>"
                    <?php endif; ?>
                     <?php if (!empty($filterProgram)): ?>
                        in program: <strong><?php echo htmlspecialchars($filterProgram); ?></strong>
                    <?php endif; ?>
                     <?php if (!empty($filterStatus)): ?>
                        with status: <strong><?php echo htmlspecialchars($filterStatus); ?></strong>
                    <?php endif; ?>.
                    (<a href="dashboard.php">Clear Filters</a>)
                </div>
            <?php endif; ?>


            <div class="student-list">
                <table>
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Academic Program</th>
                            <th>Status</th>
                            <th>Date Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="5" class="no-records">
                                    <?php if (!empty($searchTerm) || !empty($filterProgram) || !empty($filterStatus)): ?>
                                        No student applications match your criteria.
                                    <?php else: ?>
                                        No student applications found.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['academic_program']); ?></td>
                                    <td><?php echo htmlspecialchars($student['enrollment_status']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($student['date_submitted'])); ?></td>
                                    <td class="action-links">
                                        <a href="view_student.php?id=<?php echo $student['student_id']; ?>" class="view"><i class="fas fa-eye"></i> View</a>
                                        <a href="edit_student.php?id=<?php echo $student['student_id']; ?>" class="edit"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="delete_student.php?id=<?php echo $student['student_id']; ?>" class="delete" onclick="return confirm('Are you sure you want to move this record to the Recycle Bin?');"><i class="fas fa-trash"></i> Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>