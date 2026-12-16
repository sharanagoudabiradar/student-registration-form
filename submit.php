<?php
// submit.php - gets the form data, checks it and shows it on the page

// if someone opens this page directly, send them back to the form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit;
}

// function to clean the input (removes extra spaces and stops HTML code)
function clean($value) {
    return htmlspecialchars(trim($value));
}

$name     = clean($_POST["name"] ?? "");
$usn      = strtoupper(clean($_POST["usn"] ?? ""));
$dob      = clean($_POST["dob"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$email    = clean($_POST["email"] ?? "");
$phone    = clean($_POST["phone"] ?? "");
$address  = clean($_POST["address"] ?? "");
$branch   = clean($_POST["branch"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$skills   = $_POST["skills"] ?? [];

// check every field again on the server
$errors = [];

if (!preg_match("/^[A-Za-z ]{3,}$/", $name)) {
    $errors[] = "Name should have only letters (at least 3).";
}
if (!preg_match("/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/", $usn)) {
    $errors[] = "USN is not valid.";
}
if (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $dob)) {
    $errors[] = "Date of birth is required.";
    $dob = "";
}
if ($gender == "") {
    $errors[] = "Gender is required.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email is not valid.";
}
if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    $errors[] = "Mobile number is not valid.";
}
if (strlen($address) < 5) {
    $errors[] = "Address is required.";
}
if ($branch == "") {
    $errors[] = "Branch is required.";
}
if ($semester == "") {
    $errors[] = "Semester is required.";
}
if (!is_array($skills) || count($skills) == 0) {
    $errors[] = "Select at least one skill.";
}

// work out age and make the date look nice
if ($dob != "") {
    $birthDate = new DateTime($dob);
    $age = $birthDate->diff(new DateTime())->y;
    $dobText = $birthDate->format("d F Y");
}

// make a simple registration number
$regNo = "REG" . date("Y") . rand(1000, 9999);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Student Registration Form</h1>
        <p>Bangalore Institute of Technology, Bengaluru</p>
    </header>

    <main class="container">

        <?php if (count($errors) > 0) { ?>

            <div class="failed">
                <strong>Registration failed. Please correct these:</strong>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo $error; ?></li>
                    <?php } ?>
                </ul>
            </div>

            <div class="buttons">
                <a href="javascript:history.back()" class="btn">Go Back</a>
            </div>

        <?php } else { ?>

            <div class="success">
                <h2 style="border: none; color: #166534; margin: 0 0 5px;">Registration Successful!</h2>
                Thank you, <strong><?php echo $name; ?></strong>. Your details are given below.
            </div>

            <p class="reg-no">Registration No: <strong><?php echo $regNo; ?></strong></p>

            <h2>Personal Details</h2>
            <table>
                <tr><th>Full Name</th><td><?php echo $name; ?></td></tr>
                <tr><th>USN</th><td><?php echo $usn; ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo $dobText; ?> (Age: <?php echo $age; ?> years)</td></tr>
                <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
            </table>

            <h2>Contact Details</h2>
            <table>
                <tr><th>Email</th><td><?php echo $email; ?></td></tr>
                <tr><th>Mobile Number</th><td>+91 <?php echo $phone; ?></td></tr>
                <tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr>
            </table>

            <h2>Academic Details</h2>
            <table>
                <tr><th>Branch</th><td><?php echo $branch; ?></td></tr>
                <tr><th>Semester</th><td><?php echo $semester; ?></td></tr>
                <tr>
                    <th>Skills</th>
                    <td><?php echo htmlspecialchars(implode(", ", $skills)); ?></td>
                </tr>
                <tr><th>Submitted On</th><td><?php echo date("d-m-Y h:i A"); ?></td></tr>
            </table>

            <div class="buttons">
                <button class="btn" onclick="window.print()">Print</button>
                <a href="index.html" class="btn btn-grey">New Registration</a>
            </div>

        <?php } ?>

    </main>

    <footer>
        <p>Programming Assignment 2 | Made with HTML, CSS, JavaScript, jQuery and PHP</p>
    </footer>

</body>
</html>
