<?php
require_once 'config.php'; // Use the connection we just tested

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect data from the form
    $full_name = $_POST['full_name'];
    $email     = $_POST['email'];
    $location  = $_POST['location'];
    $dob       = $_POST['dob'];
    
    // 2. Hash the password for security (Crucial for your Viva!)
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // 3. Prepare the SQL Statement
    // Note: Admin_ID is null for now since they haven't been "Handled" yet
    $sql = "INSERT INTO Job_Seeker (Full_Name, Email, Password, Location, DOB) 
            VALUES (:name, :email, :pass, :loc, :dob)";
    
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name'  => $full_name,
            ':email' => $email,
            ':pass'  => $password,
            ':loc'   => $location,
            ':dob'   => $dob
        ]);
        
        echo "Registration successful! You are now in the database.";
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Error code for duplicate entry
            echo "Error: This email is already registered.";
        } else {
            echo "Registration failed: " . $e->getMessage();
        }
    }
}
?>