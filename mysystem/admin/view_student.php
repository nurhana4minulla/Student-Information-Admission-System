<?php
require_once "auth.php"; 
require_once "../classes/student.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php"); 
    exit;
}

$student_id = $_GET['id'];
$studentObj = new Student();

$student = $studentObj->viewStudent($student_id);

if (!$student) {
    echo "No student record found.";
    exit;
}

// helper func to safely display data
function e($value) {
    return htmlspecialchars($value ?? ''); 
}

$ethnicity = !empty($student['ethnicity']) ? json_decode($student['ethnicity'], true) : [];
$disability = !empty($student['disability']) ? json_decode($student['disability'], true) : [];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student Application</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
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
        .admin-header h1 {
            margin: 0;
            font-size: 1.5rem;
        }
        .admin-header .user-info {
            display: flex;
            align-items: center;
        }
        .admin-header .user-info span {
            margin-right: 1.5rem;
        }
        .admin-header .user-info a {
            color: #fff;
            text-decoration: none;
            background-color: #8c0303;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: background-color 0.3s ease;
        }
        .admin-header .user-info a:hover {
            background-color: #6a0202;
        }

        .view-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .view-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #A40404;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        .view-header h2 {
            margin: 0;
            color: #A40404;
        }
        .back-btn {
            background-color: #6c757d;
            color: #fff;
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .back-btn:hover {
            background-color: #5a6268;
        }
        .back-btn i {
            margin-right: 8px;
        }

        .data-card {
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .data-card legend {
            font-size: 1.3em;
            color: #A40404;
            font-weight: 600;
            padding: 0 10px;
            margin-left: 20px;
        }
        .data-card-body {
            padding: 1rem 2rem 2rem 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .data-item {
            display: flex;
            flex-direction: column;
        }
        .data-item label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #555;
            margin-bottom: 5px;
        }
        .data-item span {
            font-size: 1rem;
            color: #000;
            word-wrap: break-word;
            padding: 8px;
            background-color: #f9f9f9;
            border-radius: 5px;
            min-height: 20px;
        }
        .data-item.full-width {
            grid-column: 1 / -1;
        }
        .data-item ul {
            padding-left: 20px;
            margin: 0;
        }
        .data-item .signature-img {
            max-width: 250px;
            height: auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 5px;
        }
        .data-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            grid-column: 1 / -1;
            border-bottom: 1px dashed #ccc;
            padding-bottom: 8px;
            margin-top: 1rem;
        }
        .data-section-title:first-of-type {
            margin-top: 0;
        }

    </style>
</head>
<body>
    
    <header class="admin-header">
        <h1>Admin Dashboard</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</span>
            <a href="logout.php" onclick="return confirm('Are you sure you want to log out?');"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="view-container">
        <div class="view-header">
            <h2>Student Application Details</h2>
            <a href="dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>

        <fieldset class="data-card">
            <legend>Student Information</legend>
            <div class="data-card-body">
                <div class="data-item"><label>Last Name</label><span><?php echo e($student['last_name']); ?></span></div>
                <div class="data-item"><label>First Name</label><span><?php echo e($student['first_name']); ?></span></div>
                <div class="data-item"><label>Middle Name</label><span><?php echo e($student['middle_name']); ?></span></div>
                
                <div class="data-item"><label>Gender</label><span><?php echo e($student['gender']); ?></span></div>
                <div class="data-item"><label>Date of Birth</label><span><?php echo date('M d, Y', strtotime($student['date_of_birth'])); ?></span></div>
                <div class="data-item"><label>Place of Birth</label><span><?php echo e($student['place_of_birth']); ?></span></div>

                <div class="data-item"><label>Mobile Number</label><span><?php echo e($student['mobile_no']); ?></span></div>
                <div class="data-item"><label>Telephone Number</label><span><?php echo e($student['tel_no']); ?></span></div>
                <div class="data-item"><label>Email Address</label><span><?php echo e($student['email']); ?></span></div>

                <div class="data-item"><label>Nationality</label><span><?php echo e($student['nationality']); ?></span></div>
                <div class="data-item"><label>Civil Status</label><span><?php echo e($student['civil_status']); ?></span></div>
                <div class="data-item"><label>Religion</label><span><?php echo e($student['religion']); ?></span></div>

                <div class="data-item full-width"><label>Ethnicity</label>
                    <span>
                        <?php 
                        if (!empty($ethnicity)) {
                            echo "<ul>";
                            foreach ($ethnicity as $item) {
                                echo "<li>" . e($item) . "</li>";
                            }
                            if (!empty($student['ethnicity_other'])) {
                                echo "<li>Other: " . e($student['ethnicity_other']) . "</li>";
                            }
                            echo "</ul>";
                        } else { echo "N/A"; }
                        ?>
                    </span>
                </div>

                <div class="data-item full-width"><label>Disability</label>
                    <span>
                        <?php 
                        if (!empty($disability)) {
                            echo "<ul>";
                            foreach ($disability as $item) {
                                echo "<li>" . e($item) . "</li>";
                            }
                            if (!empty($student['disability_other'])) {
                                echo "<li>Other: " . e($student['disability_other']) . "</li>";
                            }
                            echo "</ul>";
                        } else { echo "None"; }
                        ?>
                    </span>
                </div>

                <div class="data-item"><label>First in Family to College?</label><span><?php echo ($student['first_in_family'] == 1) ? 'Yes' : 'No'; ?></span></div>
                <div class="data-item"><label>Lives in Coastal Area?</label><span><?php echo ($student['coastal_area'] == 1) ? 'Yes' : 'No'; ?></span></div>
        </fieldset>

        <fieldset class="data-card">
            <legend>Address Information</legend>
            <div class="data-card-body">
                <h3 class="data-section-title">Current Address</h3>
                <div class="data-item"><label>House/Street No.</label><span><?php echo e($student['current_house_street_no']); ?></span></div>
                <div class="data-item"><label>Barangay</label><span><?php echo e($student['current_barangay']); ?></span></div>
                <div class="data-item"><label>City</label><span><?php echo e($student['current_city']); ?></span></div>
                <div class="data-item"><label>Province</label><span><?php echo e($student['current_province']); ?></span></div>
                <div class="data-item"><label>ZIP Code</label><span><?php echo e($student['current_zip']); ?></span></div>

                <h3 class="data-section-title">Permanent Address</h3>
                <div class="data-item"><label>House/Street No.</label><span><?php echo e($student['permanent_house_street_no']); ?></span></div>
                <div class="data-item"><label>Barangay</label><span><?php echo e($student['permanent_barangay']); ?></span></div>
                <div class="data-item"><label>City</label><span><?php echo e($student['permanent_city']); ?></span></div>
                <div class="data-item"><label>Province</label><span><?php echo e($student['permanent_province']); ?></span></div>
                <div class="data-item"><label>ZIP Code</label><span><?php echo e($student['permanent_zip']); ?></span></div>
                <div class="data-item"><label>Mobile Number</label><span><?php echo e($student['permanent_mobile']); ?></span></div>
                <div class="data-item"><label>Telephone Number</label><span><?php echo e($student['permanent_tel']); ?></span></div>
            </div>
        </fieldset>

        <fieldset class="data-card">
            <legend>Parent/Guardian Information</legend>
            <div class="data-card-body">
                <h3 class="data-section-title">Father's Information</h3>
                <div class="data-item"><label>Father's Name</label><span><?php echo e($student['father_name']); ?></span></div>
                <div class="data-item"><label>Education</label><span><?php echo e($student['father_education']); ?></span></div>
                <div class="data-item"><label>Occupation</label><span><?php echo e($student['father_occupation']); ?></span></div>
                
                <h3 class="data-section-title">Mother's Information</h3>
                <div class="data-item"><label>Mother's Name</label><span><?php echo e($student['mother_name']); ?></span></div>
                <div class="data-item"><label>Education</label><span><?php echo e($student['mother_education']); ?></span></div>
                <div class="data-item"><label>Occupation</label><span><?php echo e($student['mother_occupation']); ?></span></div>

                <h3 class="data-section-title">Guardian's Information</h3>
                <div class="data-item"><label>Guardian's Name</label><span><?php echo e($student['guardian_name']); ?></span></div>
                <div class="data-item"><label>Relationship</label><span><?php echo e($student['guardian_relationship']); ?></span></div>
                <div class="data-item full-width"><label>Address</label><span><?php echo e($student['guardian_address']); ?></span></div>
                <div class="data-item"><label>Telephone No.</label><span><?php echo e($student['guardian_tel']); ?></span></div>
                <div class="data-item"><label>Parent Income</label><span><?php echo e($student['parent_income']); ?></span></div>
            </div>
        </fieldset>
        
        <fieldset class="data-card">
            <legend>Educational Background</legend>
            <div class="data-card-body">
                <h3 class="data-section-title">Primary School</h3>
                <div class="data-item"><label>School Name</label><span><?php echo e($student['primary_school']); ?></span></div>
                <div class="data-item"><label>Place</label><span><?php echo e($student['primary_place']); ?></span></div>
                <div class="data-item"><label>Year Graduated</label><span><?php echo e($student['primary_year']); ?></span></div>

                <h3 class="data-section-title">Junior High School</h3>
                <div class="data-item"><label>School Name</label><span><?php echo e($student['junior_school']); ?></span></div>
                <div class="data-item"><label>Place</label><span><?php echo e($student['junior_place']); ?></span></div>
                <div class="data-item"><label>Year Graduated</label><span><?php echo e($student['junior_year']); ?></span></div>

                <h3 class="data-section-title">Senior High School</h3>
                <div class="data-item"><label>School Name</label><span><?php echo e($student['senior_school']); ?></span></div>
                <div class="data-item"><label>Place</label><span><?php echo e($student['senior_place']); ?></span></div>
                <div class="data-item"><label>Year Graduated</label><span><?php echo e($student['senior_year']); ?></span></div>
                <div class="data-item"><label>Track</label><span><?php echo e($student['track']); ?></span></div>
                <div class="data-item"><label>Strand</label><span><?php echo e($student['strand']); ?></span></div>
                
                <h3 class="data-section-title">Other</h3>
                <div class="data-item full-width"><label>College Attended Before</label><span><?php echo e($student['college_attended_before_education']); ?></span></div>
            </div>
        </fieldset>
        
        <fieldset class="data-card">
            <legend>Admission Details</legend>
            <div class="data-card-body">
                <div class="data-item"><label>College</label><span><?php echo e($student['college_selection_admission']); ?></span></div>
                <div class="data-item"><label>Academic Program</label><span><?php echo e($student['academic_program']); ?></span></div>
                <div class="data-item"><label>Year Level</label><span><?php echo e($student['year_level']); ?></span></div>

                <div class="data-item"><label>School Year</label><span><?php echo e($student['school_year']); ?></span></div>
                <div class="data-item"><label>Semester</label><span><?php echo e($student['semester']); ?></span></div>
                <div class="data-item"><label>Type of Admission</label><span><?php echo e($student['admission_type']); ?></span></div>

                <div class="data-item"><label>Enrollment Status</label><span><?php echo e($student['enrollment_status']); ?></span></div>
                <div class="data-item"><label>Scholarship</label><span><?php echo e($student['scholarship']); ?></span></div>
                <div class="data-item"><label>Date Submitted</label><span><?php echo date('M d, Y', strtotime($student['date_submitted'])); ?></span></div>
                
                <h3 class="data-section-title">Signatures & Consent</h3>
                <div class="data-item"><label>Agreed to Terms?</label><span><?php echo ($student['agree_terms'] == 1) ? 'Yes' : 'No'; ?></span></div>
                <div class="data-item">
                    <label>Student Signature</label>
                    <?php if (!empty($student['student_signature']) && file_exists($student['student_signature'])): ?>
                        <img src="../admission/uploads/signatures/<?php echo basename(e($student['student_signature'])); ?>" alt="Student Signature" class="signature-img">
                    <?php else: ?>
                        <span>No signature found.</span>
                    <?php endif; ?>
                </div>
                <div class="data-item">
                    <label>Parent/Guardian Signature</label>
                    <?php if (!empty($student['parent_guardian_signature']) && file_exists($student['parent_guardian_signature'])): ?>
                        <img src="../admission/uploads/signatures/<?php echo basename(e($student['parent_guardian_signature'])); ?>" alt="Parent Signature" class="signature-img">
                    <?php else: ?>
                        <span>No signature found.</span>
                    <?php endif; ?>
                </div>
            </div>
        </fieldset>
    </div>
</body>
</html>