
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Please submit the registration form.");
}

function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$name = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$dob = trim($_POST["dob"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$address = trim($_POST["address"] ?? "");

$errors = [];

if (strlen($name) < 3 || strlen($name) > 100) {
    $errors[] = "Enter a valid full name.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors[] = "Enter a valid 10-digit phone number.";
}

$date = DateTime::createFromFormat('Y-m-d', $dob);

if (!$date || $date->format('Y-m-d') !== $dob ||
    $date > new DateTime('today')) {
    $errors[] = "Enter a valid date of birth.";
}

if (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Select a valid gender.";
}

if ($address === "" || strlen($address) > 1000) {
    $errors[] = "Enter a valid address.";
}

if ($errors) {
    http_response_code(400);
    echo "<h2>Registration Error</h2><ul>";

    foreach ($errors as $error) {
        echo "<li>" . clean($error) . "</li>";
    }

    echo "</ul><a href='index.html'>Go Back</a>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .result {
            max-width: 550px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .result h1 {
            color: green;
            margin-bottom: 20px;
        }

        .result p {
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #ddd;
            overflow-wrap: anywhere;
        }

        .result a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #667eea;
        }
    </style>
</head>

<body>

<div class="result">

    <h1>Registration Successful!</h1>

    <p><strong>Full Name:</strong> <?= clean($name) ?></p>

    <p><strong>Email:</strong> <?= clean($email) ?></p>

    <p><strong>Phone:</strong> <?= clean($phone) ?></p>

    <p><strong>Date of Birth:</strong> <?= clean($dob) ?></p>

    <p><strong>Gender:</strong> <?= clean($gender) ?></p>

    <p><strong>Address:</strong> <?= nl2br(clean($address)) ?></p>

    <a href="index.html">Back to Registration Form</a>

</div>

</body>
</html>
