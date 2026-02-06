<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "hospital_db");

if (!$conn) {
    die("Database Connection Failed");
}

// Insert patient data
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO patients (name, age, gender, contact)
            VALUES ('$name', '$age', '$gender', '$contact')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Patient Registered Successfully');</script>";
    } else {
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hospital Management System</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f8;
        }
        form {
            background: white;
            padding: 20px;
            width: 300px;
            margin: 100px auto;
            box-shadow: 0 0 10px gray;
        }
        input, select, button {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
        }
        button {
            background: #2c7be5;
            color: white;
            border: none;
        }
    </style>
</head>

<body>

<form method="post">
    <h2>Patient Registration</h2>

    <input type="text" name="name" placeholder="Patient Name" required>
    <input type="number" name="age" placeholder="Age" required>

    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>

    <input type="text" name="contact" placeholder="Contact Number" required>

    <button type="submit" name="submit">Register</button>
</form>

</body>
</html>
