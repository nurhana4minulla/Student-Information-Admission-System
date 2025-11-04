<?php

require_once "database.php";

class Student extends Database {

    public $lastName;
    public $firstName;
    public $middleName;
    public $gender;
    public $dateOfBirth;
    public $placeOfBirth;
    public $mobileNumber;
    public $telephoneNumber;
    public $emailAddress;
    public $nationality;
    public $civilStatus;
    public $religion;
    public $ethnicity; 
    public $ethnicityOtherText;
    public $firstInFamilyToAttendCollege; 
    public $disability;
    public $disabilityOtherText;
    public $livesInCoastalArea; 

    public $currentHouseStreetNumber;
    public $currentBarangay;
    public $currentCity;
    public $currentProvince;
    public $currentZipCode;

    public $permanentHouseStreetNumber;
    public $permanentBarangay;
    public $permanentCity;
    public $permanentProvince;
    public $permanentZipCode;
    public $permanentMobileNumber;
    public $permanentTelephoneNumber;

    public $fatherName;
    public $fatherEducation;
    public $fatherOccupation;
    public $motherName;
    public $motherEducation;
    public $motherOccupation;
    public $guardianName;
    public $guardianRelationshipToStudent;
    public $guardianAddress;
    public $guardianTelephoneNumber;
    public $parentIncome;

    public $primarySchool;
    public $primaryPlace;
    public $primaryYear;
    public $juniorHighSchool;
    public $juniorHighPlace;
    public $juniorHighYear;
    public $seniorHighSchool;
    public $seniorHighPlace;
    public $seniorHighYear;
    public $seniorHighTrack;
    public $seniorHighStrand;
    public $collegeAttendedBefore;

    public $collegeSelection;
    public $academicProgram;
    public $schoolYear;
    public $typeOfAdmission;
    public $enrollmentStatus;
    public $scholarship;
    public $semester;
    public $yearLevel;
    public $dateSubmitted;
    public $agreedToTerms;
    public $studentSignaturePath;
    public $parentGuardianSignaturePath;
    public $adminId = null;
    public $studentId;



    public function addStudent() {
        $conn = $this->connect(); 

        $conn->beginTransaction();

        try {
            // 1
            $studentSql = "INSERT INTO student (
                                last_name, first_name, middle_name, gender, date_of_birth, place_of_birth,
                                mobile_no, tel_no, email, nationality, civil_status,
                                religion, ethnicity, ethnicity_other, first_in_family, disability, disability_other, coastal_area
                            ) VALUES (
                                :lastName, :firstName, :middleName, :gender, :dateOfBirth, :placeOfBirth,
                                :mobileNumber, :telephoneNumber, :emailAddress, :nationality, :civilStatus,
                                :religion, :ethnicity, :ethnicityOtherText, :firstInFamily, :disability, :disabilityOtherText, :coastalArea
                            )";
            $studentStmt = $conn->prepare($studentSql);

            // Bind 
            $studentStmt->bindParam(":lastName", $this->lastName);
            $studentStmt->bindParam(":firstName", $this->firstName);
            $studentStmt->bindParam(":middleName", $this->middleName);
            $studentStmt->bindParam(":gender", $this->gender);
            $studentStmt->bindParam(":dateOfBirth", $this->dateOfBirth);
            $studentStmt->bindParam(":placeOfBirth", $this->placeOfBirth);
            $studentStmt->bindParam(":mobileNumber", $this->mobileNumber);
            $studentStmt->bindParam(":telephoneNumber", $this->telephoneNumber);
            $studentStmt->bindParam(":emailAddress", $this->emailAddress);
            $studentStmt->bindParam(":nationality", $this->nationality);
            $studentStmt->bindParam(":civilStatus", $this->civilStatus);
            $studentStmt->bindParam(":religion", $this->religion);
            $studentStmt->bindParam(":ethnicity", $this->ethnicity); 
            $studentStmt->bindParam(":ethnicityOtherText", $this->ethnicityOtherText);
            $studentStmt->bindParam(":firstInFamily", $this->firstInFamilyToAttendCollege); 
            $studentStmt->bindParam(":disability", $this->disability); 
            $studentStmt->bindParam(":disabilityOtherText", $this->disabilityOtherText);
            $studentStmt->bindParam(":coastalArea", $this->livesInCoastalArea); 
            $studentStmt->execute();

            $student_id = $conn->lastInsertId();

            // 2
            $addressSql = "INSERT INTO address (
                                student_id, 
                                current_house_street_no, current_barangay, current_city, current_province, current_zip,
                                permanent_house_street_no, permanent_barangay, permanent_city, permanent_province, permanent_zip,
                                permanent_mobile, permanent_tel
                            ) VALUES (
                                :student_id, 
                                :currentHouseStreetNumber, :currentBarangay, :currentCity, :currentProvince, :currentZipCode,
                                :permanentHouseStreetNumber, :permanentBarangay, :permanentCity, :permanentProvince, :permanentZipCode,
                                :permanentMobileNumber, :permanentTelephoneNumber
                            )";
            $addressStmt = $conn->prepare($addressSql);
            
            $addressStmt->bindParam(":student_id", $student_id);
            $addressStmt->bindParam(":currentHouseStreetNumber", $this->currentHouseStreetNumber);
            $addressStmt->bindParam(":currentBarangay", $this->currentBarangay);
            $addressStmt->bindParam(":currentCity", $this->currentCity);
            $addressStmt->bindParam(":currentProvince", $this->currentProvince);
            $addressStmt->bindParam(":currentZipCode", $this->currentZipCode);
            $addressStmt->bindParam(":permanentHouseStreetNumber", $this->permanentHouseStreetNumber);
            $addressStmt->bindParam(":permanentBarangay", $this->permanentBarangay);
            $addressStmt->bindParam(":permanentCity", $this->permanentCity);
            $addressStmt->bindParam(":permanentProvince", $this->permanentProvince);
            $addressStmt->bindParam(":permanentZipCode", $this->permanentZipCode);
            $addressStmt->bindParam(":permanentMobileNumber", $this->permanentMobileNumber);
            $addressStmt->bindParam(":permanentTelephoneNumber", $this->permanentTelephoneNumber);
            $addressStmt->execute();


            // 3
            $parentGuardianSql = "INSERT INTO parent_guardian (
                                    student_id, father_name, father_education, father_occupation,
                                    mother_name, mother_education, mother_occupation,
                                    guardian_name, guardian_relationship, guardian_address, guardian_tel, parent_income
                                ) VALUES (
                                    :student_id, :fatherName, :fatherEducation, :fatherOccupation,
                                    :motherName, :motherEducation, :motherOccupation,
                                    :guardianName, :guardianRelationshipToStudent, :guardianAddress, :guardian_tel, :parentIncome
                                )";
            $parentGuardianStmt = $conn->prepare($parentGuardianSql);
            $parentGuardianStmt->bindParam(":student_id", $student_id);
            $parentGuardianStmt->bindParam(":fatherName", $this->fatherName);
            $parentGuardianStmt->bindParam(":fatherEducation", $this->fatherEducation);
            $parentGuardianStmt->bindParam(":fatherOccupation", $this->fatherOccupation);
            $parentGuardianStmt->bindParam(":motherName", $this->motherName);
            $parentGuardianStmt->bindParam(":motherEducation", $this->motherEducation);
            $parentGuardianStmt->bindParam(":motherOccupation", $this->motherOccupation);
            $parentGuardianStmt->bindParam(":guardianName", $this->guardianName);
            $parentGuardianStmt->bindParam(":guardianRelationshipToStudent", $this->guardianRelationshipToStudent); 
            $parentGuardianStmt->bindParam(":guardianAddress", $this->guardianAddress);
            $parentGuardianStmt->bindParam(":guardian_tel", $this->guardianTelephoneNumber); 
            $parentGuardianStmt->bindParam(":parentIncome", $this->parentIncome);

            $parentGuardianStmt->execute();

            // 4
            $educationSql = "INSERT INTO education (
                                student_id, primary_school, primary_place, primary_year,
                                junior_school, junior_place, junior_year,
                                senior_school, senior_place, senior_year,
                                track, strand, college
                            ) VALUES (
                                :student_id, :primarySchool, :primaryPlace, :primaryYear,
                                :juniorHighSchool, :juniorHighPlace, :juniorHighYear,
                                :seniorHighSchool, :seniorHighPlace, :seniorHighYear,
                                :seniorHighTrack, :seniorHighStrand, :collegeAttendedBefore
                            )";
            $educationStmt = $conn->prepare($educationSql);
            $educationStmt->bindParam(":student_id", $student_id);
            $educationStmt->bindParam(":primarySchool", $this->primarySchool);
            $educationStmt->bindParam(":primaryPlace", $this->primaryPlace);
            $educationStmt->bindParam(":primaryYear", $this->primaryYear);
            $educationStmt->bindParam(":juniorHighSchool", $this->juniorHighSchool); 
            $educationStmt->bindParam(":juniorHighPlace", $this->juniorHighPlace); 
            $educationStmt->bindParam(":juniorHighYear", $this->juniorHighYear);
            $educationStmt->bindParam(":seniorHighSchool", $this->seniorHighSchool); 
            $educationStmt->bindParam(":seniorHighPlace", $this->seniorHighPlace); 
            $educationStmt->bindParam(":seniorHighYear", $this->seniorHighYear); 
            $educationStmt->bindParam(":seniorHighTrack", $this->seniorHighTrack); 
            $educationStmt->bindParam(":seniorHighStrand", $this->seniorHighStrand); 
            $educationStmt->bindParam(":collegeAttendedBefore", $this->collegeAttendedBefore); 
            $educationStmt->execute();

            // 5
            $admissionSql = "INSERT INTO admission (
                                student_id, admin_id, college, school_year, admission_type,
                                enrollment_status, scholarship, semester, academic_program, year_level,
                                date_submitted, agree_terms, student_signature, parent_guardian_signature
                            ) VALUES (
                                :student_id, :adminId, :collegeSelection, :schoolYear, :typeOfAdmission,
                                :enrollmentStatus, :scholarship, :semester, :academicProgram, :yearLevel,
                                :dateSubmitted, :agreedToTerms, :studentSignaturePath, :parentGuardianSignaturePath
                            )";
            $admissionStmt = $conn->prepare($admissionSql);
            $admissionStmt->bindParam(":student_id", $student_id);
            $admissionStmt->bindParam(":adminId", $this->adminId); 
            $admissionStmt->bindParam(":collegeSelection", $this->collegeSelection);
            $admissionStmt->bindParam(":schoolYear", $this->schoolYear);
            $admissionStmt->bindParam(":typeOfAdmission", $this->typeOfAdmission); 
            $admissionStmt->bindParam(":enrollmentStatus", $this->enrollmentStatus);
            $admissionStmt->bindParam(":scholarship", $this->scholarship);
            $admissionStmt->bindParam(":semester", $this->semester);
            $admissionStmt->bindParam(":academicProgram", $this->academicProgram);
            $admissionStmt->bindParam(":yearLevel", $this->yearLevel);
            $admissionStmt->bindParam(":dateSubmitted", $this->dateSubmitted);
            $admissionStmt->bindParam(":agreedToTerms", $this->agreedToTerms); 
            $admissionStmt->bindParam(":studentSignaturePath", $this->studentSignaturePath); 
            $admissionStmt->bindParam(":parentGuardianSignaturePath", $this->parentGuardianSignaturePath); 

            $admissionStmt->execute();

            
            $conn->commit();
            return true; 

        } catch (PDOException $e) {
            
            $conn->rollBack();
            error_log("Error adding student record (Transaction rolled back): " . $e->getMessage());
            return false; 
        }
    }


    public function viewStudent($studentId) { 
        $conn = $this->connect();
        try {
            $sql = "SELECT 
                        s.*,
                        a.current_house_street_no, a.current_barangay, a.current_city, a.current_province, a.current_zip,
                        a.permanent_house_street_no, a.permanent_barangay, a.permanent_city, a.permanent_province, a.permanent_zip,
                        a.permanent_mobile, a.permanent_tel,
                        pg.father_name, pg.father_education, pg.father_occupation,
                        pg.mother_name, pg.mother_education, pg.mother_occupation,
                        pg.guardian_name, pg.guardian_relationship, pg.guardian_address, pg.guardian_tel, pg.parent_income,
                        e.primary_school, e.primary_place, e.primary_year,
                        e.junior_school, e.junior_place, e.junior_year,
                        e.senior_school, e.senior_place, e.senior_year,
                        e.track, e.strand, e.college AS college_attended_before_education,
                        adm.admin_id, adm.college AS college_selection_admission, adm.school_year, adm.admission_type,
                        adm.enrollment_status, adm.scholarship, adm.semester, adm.academic_program, adm.year_level,
                        adm.date_submitted, adm.agree_terms, adm.student_signature, adm.parent_guardian_signature
                    FROM student s
                    LEFT JOIN address a ON s.student_id = a.student_id
                    LEFT JOIN parent_guardian pg ON s.student_id = pg.student_id
                    LEFT JOIN education e ON s.student_id = e.student_id
                    LEFT JOIN admission adm ON s.student_id = adm.student_id
                    WHERE s.student_id = :studentId";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(":studentId", $studentId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error viewing student record: " . $e->getMessage());
            return false;
        }
    }

    public function viewAllStudents($searchTerm = '', $filterProgram = '', $filterStatus = '') {
        $conn = $this->connect();
        try {
            $currentDate = date('Y-m-d'); 

            $sql = "SELECT 
                        s.student_id, 
                        s.first_name, 
                        s.last_name, 
                        adm.academic_program, 
                        adm.enrollment_status, 
                        adm.date_submitted
                    FROM 
                        student s
                    LEFT JOIN 
                        admission adm ON s.student_id = adm.student_id
                    WHERE 
                        s.deleted_at IS NULL";

            $params = []; 

            //date condition - only show records submitted on or before the current server date
            $sql .= " AND adm.date_submitted <= :currentDate";
            $params[':currentDate'] = $currentDate;

            //search condition
            if (!empty($searchTerm)) {
                $sql .= " AND (s.first_name LIKE :searchTerm 
                            OR s.last_name LIKE :searchTerm 
                            OR adm.academic_program LIKE :searchTerm)";
                $params[':searchTerm'] = '%' . $searchTerm . '%';
            }

            // program filter condition
            if (!empty($filterProgram)) {
                $sql .= " AND adm.academic_program = :filterProgram";
                $params[':filterProgram'] = $filterProgram;
            }

            // status filter condition
            if (!empty($filterStatus)) {
                $sql .= " AND adm.enrollment_status = :filterStatus";
                $params[':filterStatus'] = $filterStatus;
            }

            $sql .= " ORDER BY adm.date_submitted DESC"; 
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params); 
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error viewing all students with filters: " . $e->getMessage());
            return []; 
        }
    }

    public function updateStudent() {
    $conn = $this->connect(); 
    $conn->beginTransaction();

    try {
        // update the 'student' table
        $studentSql = "UPDATE student SET 
                        last_name = :lastName, first_name = :firstName, middle_name = :middleName, 
                        gender = :gender, date_of_birth = :dateOfBirth, place_of_birth = :placeOfBirth,
                        mobile_no = :mobileNumber, tel_no = :telephoneNumber, email = :emailAddress, 
                        nationality = :nationality, civil_status = :civilStatus, religion = :religion, 
                        ethnicity = :ethnicity, ethnicity_other = :ethnicityOtherText, 
                        first_in_family = :firstInFamily, disability = :disability, 
                        disability_other = :disabilityOtherText, coastal_area = :coastalArea
                    WHERE student_id = :studentId";
        $studentStmt = $conn->prepare($studentSql);

        $studentStmt->bindParam(":lastName", $this->lastName);
        $studentStmt->bindParam(":firstName", $this->firstName);
        $studentStmt->bindParam(":middleName", $this->middleName);
        $studentStmt->bindParam(":gender", $this->gender);
        $studentStmt->bindParam(":dateOfBirth", $this->dateOfBirth);
        $studentStmt->bindParam(":placeOfBirth", $this->placeOfBirth);
        $studentStmt->bindParam(":mobileNumber", $this->mobileNumber);
        $studentStmt->bindParam(":telephoneNumber", $this->telephoneNumber);
        $studentStmt->bindParam(":emailAddress", $this->emailAddress);
        $studentStmt->bindParam(":nationality", $this->nationality);
        $studentStmt->bindParam(":civilStatus", $this->civilStatus);
        $studentStmt->bindParam(":religion", $this->religion);
        $studentStmt->bindParam(":ethnicity", $this->ethnicity); 
        $studentStmt->bindParam(":ethnicityOtherText", $this->ethnicityOtherText);
        $studentStmt->bindParam(":firstInFamily", $this->firstInFamilyToAttendCollege); 
        $studentStmt->bindParam(":disability", $this->disability); 
        $studentStmt->bindParam(":disabilityOtherText", $this->disabilityOtherText);
        $studentStmt->bindParam(":coastalArea", $this->livesInCoastalArea); 
        $studentStmt->bindParam(":studentId", $this->studentId);
        $studentStmt->execute();

        // update the 'address' table
        $addressSql = "UPDATE address SET 
                        current_house_street_no = :currentHouseStreetNumber, current_barangay = :currentBarangay, 
                        current_city = :currentCity, current_province = :currentProvince, current_zip = :currentZipCode,
                        permanent_house_street_no = :permanentHouseStreetNumber, permanent_barangay = :permanentBarangay, 
                        permanent_city = :permanentCity, permanent_province = :permanentProvince, permanent_zip = :permanentZipCode,
                        permanent_mobile = :permanentMobileNumber, permanent_tel = :permanentTelephoneNumber
                    WHERE student_id = :studentId";
        $addressStmt = $conn->prepare($addressSql);
        
        $addressStmt->bindParam(":currentHouseStreetNumber", $this->currentHouseStreetNumber);
        $addressStmt->bindParam(":currentBarangay", $this->currentBarangay);
        $addressStmt->bindParam(":currentCity", $this->currentCity);
        $addressStmt->bindParam(":currentProvince", $this->currentProvince);
        $addressStmt->bindParam(":currentZipCode", $this->currentZipCode);
        $addressStmt->bindParam(":permanentHouseStreetNumber", $this->permanentHouseStreetNumber);
        $addressStmt->bindParam(":permanentBarangay", $this->permanentBarangay);
        $addressStmt->bindParam(":permanentCity", $this->permanentCity);
        $addressStmt->bindParam(":permanentProvince", $this->permanentProvince);
        $addressStmt->bindParam(":permanentZipCode", $this->permanentZipCode);
        $addressStmt->bindParam(":permanentMobileNumber", $this->permanentMobileNumber);
        $addressStmt->bindParam(":permanentTelephoneNumber", $this->permanentTelephoneNumber);
        $addressStmt->bindParam(":studentId", $this->studentId);
        $addressStmt->execute();

        // update the 'parent_guardian' table
        $parentSql = "UPDATE parent_guardian SET 
                        father_name = :fatherName, father_education = :fatherEducation, father_occupation = :fatherOccupation,
                        mother_name = :motherName, mother_education = :motherEducation, mother_occupation = :motherOccupation,
                        guardian_name = :guardianName, guardian_relationship = :guardianRelationshipToStudent, 
                        guardian_address = :guardianAddress, guardian_tel = :guardianTelephoneNumber, 
                        parent_income = :parentIncome
                    WHERE student_id = :studentId";
        $parentStmt = $conn->prepare($parentSql);
        
        $parentStmt->bindParam(":fatherName", $this->fatherName);
        $parentStmt->bindParam(":fatherEducation", $this->fatherEducation);
        $parentStmt->bindParam(":fatherOccupation", $this->fatherOccupation);
        $parentStmt->bindParam(":motherName", $this->motherName);
        $parentStmt->bindParam(":motherEducation", $this->motherEducation);
        $parentStmt->bindParam(":motherOccupation", $this->motherOccupation);
        $parentStmt->bindParam(":guardianName", $this->guardianName);
        $parentStmt->bindParam(":guardianRelationshipToStudent", $this->guardianRelationshipToStudent); 
        $parentStmt->bindParam(":guardianAddress", $this->guardianAddress);
        $parentStmt->bindParam(":guardianTelephoneNumber", $this->guardianTelephoneNumber); 
        $parentStmt->bindParam(":parentIncome", $this->parentIncome);
        $parentStmt->bindParam(":studentId", $this->studentId);
        $parentStmt->execute();

        // update the 'education' table
        $eduSql = "UPDATE education SET 
                    primary_school = :primarySchool, primary_place = :primaryPlace, primary_year = :primaryYear,
                    junior_school = :juniorHighSchool, junior_place = :juniorHighPlace, junior_year = :juniorHighYear,
                    senior_school = :seniorHighSchool, senior_place = :seniorHighPlace, senior_year = :seniorHighYear,
                    track = :seniorHighTrack, strand = :seniorHighStrand, college = :collegeAttendedBefore
                WHERE student_id = :studentId";
        $eduStmt = $conn->prepare($eduSql);
        
        $eduStmt->bindParam(":primarySchool", $this->primarySchool);
        $eduStmt->bindParam(":primaryPlace", $this->primaryPlace);
        $eduStmt->bindParam(":primaryYear", $this->primaryYear);
        $eduStmt->bindParam(":juniorHighSchool", $this->juniorHighSchool); 
        $eduStmt->bindParam(":juniorHighPlace", $this->juniorHighPlace); 
        $eduStmt->bindParam(":juniorHighYear", $this->juniorHighYear);
        $eduStmt->bindParam(":seniorHighSchool", $this->seniorHighSchool); 
        $eduStmt->bindParam(":seniorHighPlace", $this->seniorHighPlace); 
        $eduStmt->bindParam(":seniorHighYear", $this->seniorHighYear); 
        $eduStmt->bindParam(":seniorHighTrack", $this->seniorHighTrack); 
        $eduStmt->bindParam(":seniorHighStrand", $this->seniorHighStrand); 
        $eduStmt->bindParam(":collegeAttendedBefore", $this->collegeAttendedBefore); 
        $eduStmt->bindParam(":studentId", $this->studentId);
        $eduStmt->execute();

        // update the 'admission' table
        $adminSql = "UPDATE admission SET 
                        college = :collegeSelection, school_year = :schoolYear, admission_type = :typeOfAdmission,
                        enrollment_status = :enrollmentStatus, scholarship = :scholarship, semester = :semester, 
                        academic_program = :academicProgram, year_level = :yearLevel, date_submitted = :dateSubmitted, 
                        agree_terms = :agreedToTerms, student_signature = :studentSignaturePath, 
                        parent_guardian_signature = :parentGuardianSignaturePath
                    WHERE student_id = :studentId";
        $adminStmt = $conn->prepare($adminSql);

        $adminStmt->bindParam(":collegeSelection", $this->collegeSelection);
        $adminStmt->bindParam(":schoolYear", $this->schoolYear);
        $adminStmt->bindParam(":typeOfAdmission", $this->typeOfAdmission); 
        $adminStmt->bindParam(":enrollmentStatus", $this->enrollmentStatus);
        $adminStmt->bindParam(":scholarship", $this->scholarship);
        $adminStmt->bindParam(":semester", $this->semester);
        $adminStmt->bindParam(":academicProgram", $this->academicProgram);
        $adminStmt->bindParam(":yearLevel", $this->yearLevel);
        $adminStmt->bindParam(":dateSubmitted", $this->dateSubmitted);
        $adminStmt->bindParam(":agreedToTerms", $this->agreedToTerms); 
        $adminStmt->bindParam(":studentSignaturePath", $this->studentSignaturePath); 
        $adminStmt->bindParam(":parentGuardianSignaturePath", $this->parentGuardianSignaturePath); 
        $adminStmt->bindParam(":studentId", $this->studentId);
        $adminStmt->execute();
        
      
        $conn->commit();
        return true; 

    } catch (PDOException $e) {
        $conn->rollBack();
        error_log("Error updating student record: " . $e->getMessage());
        return false; 
    }
}

    public function deleteStudent($studentId) {
        $conn = $this->connect();
        try {
            // Soft delete
            $sql = "UPDATE student SET deleted_at = CURRENT_TIMESTAMP WHERE student_id = :studentId";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Error soft deleting student record: " . $e->getMessage());
            return false;
        }
    }

    public function viewDeletedStudents() {
        $conn = $this->connect();
        try {
            $sql = "SELECT
                        s.student_id,
                        s.first_name,
                        s.last_name,
                        s.deleted_at,  -- Include deletion date
                        adm.academic_program -- Optional: include program
                    FROM
                        student s
                    LEFT JOIN
                        admission adm ON s.student_id = adm.student_id
                    WHERE
                        s.deleted_at IS NOT NULL  -- only fetch deleted records
                    ORDER BY
                        s.deleted_at DESC"; // show recently deleted first
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error viewing deleted students: " . $e->getMessage());
            return [];
        }
    }

    public function restoreStudent($studentId) {
        $conn = $this->connect();
        try {
            $sql = "UPDATE student SET deleted_at = NULL WHERE student_id = :studentId";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            error_log("Error restoring student record: " . $e->getMessage());
            return false;
        }
    }

    public function permanentlyDeleteStudent($studentId) {
        $conn = $this->connect();
        $conn->beginTransaction();
        try {
            // related tables first
            $stmt = $conn->prepare("DELETE FROM admission WHERE student_id = :studentId");
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT); $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM education WHERE student_id = :studentId");
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT); $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM parent_guardian WHERE student_id = :studentId");
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT); $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM address WHERE student_id = :studentId");
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT); $stmt->execute();

            //main student table
            $stmt = $conn->prepare("DELETE FROM student WHERE student_id = :studentId");
            $stmt->bindParam(':studentId', $studentId, PDO::PARAM_INT); $stmt->execute();

            $conn->commit();
            return true;
        } catch (PDOException $e) {
            $conn->rollBack();
            error_log("Error permanently deleting student record: " . $e->getMessage());
            return false;
        }
    }

    


}//last
?>
