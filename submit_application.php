<?php
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Prevent duplicate submissions
    session_start();
    $submission_token = $_POST['submission_token'] ?? '';
    if (!$submission_token || isset($_SESSION['last_submission']) && $_SESSION['last_submission'] === $submission_token) {
        die('Form already submitted. Please do not refresh the page.');
    }
    $_SESSION['last_submission'] = $submission_token;
    // Check terms
    if (!isset($_POST['terms'])) {
        die('You must agree to the terms and conditions.');
    }

    // Get form data
    $full_name = trim($_POST['full_name']);
    $dob = $_POST['dob'];
    $gender = trim($_POST['gender']);
    $nationality = trim($_POST['nationality']);
    $city = trim($_POST['city']);
    $country = trim($_POST['country']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $height = (int)$_POST['height'];
    $weight = (float)$_POST['weight'];
    $chest = (int)$_POST['chest'] ?: null;
    $waist = (int)$_POST['waist'] ?: null;
    $hips = (int)$_POST['hips'] ?: null;
    $shoe_size = trim($_POST['shoe_size']);
    $skin_tone = trim($_POST['skin_tone']);
    $category = trim($_POST['category']);
    $experience = trim($_POST['experience']);
    $previous_agency = trim($_POST['previous_agency'] ?? '');
    $instagram_link = trim($_POST['instagram_link'] ?? '');
    $bio = trim($_POST['bio'] ?? '');

    // Validate age
    $age = date_diff(date_create($dob), date_create('today'))->y;
    if ($age < 18) {
        die('You must be at least 18 years old to apply.');
    }

    // Check for duplicate email
    $stmt = $conn->prepare("SELECT id FROM model_applications WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        die('An application with this email already exists.');
    }

    // Validate file uploads
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    $max_size = 5 * 1024 * 1024; // 5MB

    function validateFile($file) {
        global $allowed_types, $max_size;
        if ($file['error'] != 0) return false;
        if (!in_array($file['type'], $allowed_types)) return false;
        if ($file['size'] > $max_size) return false;
        return true;
    }

    // Handle file uploads
    $headshot = '';
    $full_body = '';
    $side_pose = '';

    $upload_dir = __DIR__ . '/uploads/';

    if (isset($_FILES['headshot']) && validateFile($_FILES['headshot'])) {
        $filename = time() . '_headshot_' . basename($_FILES['headshot']['name']);
        if (move_uploaded_file($_FILES['headshot']['tmp_name'], $upload_dir . 'headshots/' . $filename)) {
            $headshot = 'headshots/' . $filename;
        } else {
            die('Failed to upload headshot.');
        }
    } else {
        die('Invalid headshot file.');
    }

    if (isset($_FILES['full_body']) && validateFile($_FILES['full_body'])) {
        $filename = time() . '_fullbody_' . basename($_FILES['full_body']['name']);
        if (move_uploaded_file($_FILES['full_body']['tmp_name'], $upload_dir . 'fullbody/' . $filename)) {
            $full_body = 'fullbody/' . $filename;
        } else {
            die('Failed to upload full body photo.');
        }
    } else {
        die('Invalid full body photo.');
    }

    if (isset($_FILES['side_pose']) && $_FILES['side_pose']['error'] == 0) {
        if (validateFile($_FILES['side_pose'])) {
            $filename = time() . '_sidepose_' . basename($_FILES['side_pose']['name']);
            if (move_uploaded_file($_FILES['side_pose']['tmp_name'], $upload_dir . 'sidepose/' . $filename)) {
                $side_pose = 'sidepose/' . $filename;
            }
        } else {
            die('Invalid side pose photo.');
        }
    }

    // Insert into database
    $sql = "INSERT INTO model_applications 
            (full_name, dob, age, gender, nationality, city, country, phone, email, height, weight, chest, waist, hips, 
             shoe_size, skin_tone, category, experience, previous_agency, instagram_link, bio, headshot, full_body, 
             side_pose, status, created_at) 
            VALUES 
            (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $status = 'Pending';

    $stmt->bind_param(
        "ssissssssiddiiiisssssssss",
        $full_name, $dob, $age, $gender, $nationality, $city, $country, $phone, $email,
        $height, $weight, $chest, $waist, $hips, $shoe_size, $skin_tone,
        $category, $experience, $previous_agency, $instagram_link, $bio,
        $headshot, $full_body, $side_pose, $status
    );

    if ($stmt->execute()) {
        $application_id = $conn->insert_id;
        session_start();
        $_SESSION['application_id'] = $application_id;
        header('Location: success.php');
        exit();
    } else {
        die('Error: ' . $stmt->error);
    }
}
?>
