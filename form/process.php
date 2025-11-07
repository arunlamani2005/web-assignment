<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and collect form data
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
    $confirmPassword = $_POST['confirmPassword'];
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $age = (int)$_POST['age'];
    $website = mysqli_real_escape_string($conn, $_POST['website']);
    $preferredTime = $_POST['preferredTime'];
    $favoriteColor = $_POST['favoriteColor'];
    $satisfaction = (int)$_POST['satisfaction'];
    $searchTerm = mysqli_real_escape_string($conn, $_POST['searchTerm']);
    $birthMonth = $_POST['birthMonth'];
    $preferredWeek = $_POST['preferredWeek'];
    $appointment = $_POST['appointment'];
    $country = $_POST['country'];
    $interests = isset($_POST['interests']) ? implode(', ', $_POST['interests']) : '';
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);

    // Handle file upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        $target_file = $target_dir . basename($_FILES["photo"]["name"]);
        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo = $target_file;
        }
    }

    // Validate password confirmation
    if (!password_verify($confirmPassword, $password)) {
        echo "Password confirmation does not match.";
        exit();
    }

    // Insert data into database
    $sql = "INSERT INTO registrations (firstName, lastName, email, password, phone, dob, gender, age, website, preferredTime, favoriteColor, satisfaction, searchTerm, birthMonth, preferredWeek, appointment, photo, country, interests, bio)
            VALUES ('$firstName', '$lastName', '$email', '$password', '$phone', '$dob', '$gender', $age, '$website', '$preferredTime', '$favoriteColor', $satisfaction, '$searchTerm', '$birthMonth', '$preferredWeek', '$appointment', '$photo', '$country', '$interests', '$bio')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
