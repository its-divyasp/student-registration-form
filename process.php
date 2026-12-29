<?php
/* =========================================================
   Online Student Registration Form - process.php
   Receives the POST data, cleans it, checks it again on the
   server (JavaScript can be turned off), and shows a result page.
   No database and no password display.
   ========================================================= */

/* ---------------------------------------------------------
   1. Allow access from the form only (POST method).
   If someone opens process.php directly, send them back.
   --------------------------------------------------------- */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

/* ---------------------------------------------------------
   2. Helper function to clean one input value.
   trim()            -> remove spaces at the start and end
   stripslashes()    -> remove backslashes
   htmlspecialchars()-> stop HTML code from running in the page
   --------------------------------------------------------- */
function clean($value)
{
    $value = trim($value);
    $value = stripslashes($value);
    $value = htmlspecialchars($value, ENT_QUOTES, "UTF-8");
    return $value;
}

/* ---------------------------------------------------------
   3. Read the form data. The ?? "" means: use empty text
      if the field was not sent.
   --------------------------------------------------------- */
$fullName        = clean($_POST["full_name"] ?? "");
$email           = clean($_POST["email"] ?? "");
$phone           = clean($_POST["phone"] ?? "");
$dob             = clean($_POST["dob"] ?? "");
$gender          = clean($_POST["gender"] ?? "");
$usn             = strtoupper(clean($_POST["usn"] ?? ""));
$course          = clean($_POST["course"] ?? "");
$address         = clean($_POST["address"] ?? "");

/* Passwords are read only for checking. They are never shown and never saved. */
$password        = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

/* ---------------------------------------------------------
   4. Validate the data again on the server.
      Every problem is added to the $errors array.
   --------------------------------------------------------- */
$errors = array();

/* Full name: required, 3 or more characters, letters/spaces/dots only */
if ($fullName === "") {
    $errors[] = "Full name is required.";
} elseif (strlen($fullName) < 3) {
    $errors[] = "Full name must have at least 3 characters.";
} elseif (!preg_match("/^[A-Za-z .]+$/", $fullName)) {
    $errors[] = "Full name can use letters, spaces and dots only.";
}

/* Email: required, must be a valid email address */
if ($email === "") {
    $errors[] = "Email address is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email address is not valid.";
}

/* Phone: exactly 10 digits, first digit 6 to 9 */
if ($phone === "") {
    $errors[] = "Phone number is required.";
} elseif (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
    $errors[] = "Phone number must be 10 digits and start with 6-9.";
}

/* Date of birth: required, real date, not in the future */
if ($dob === "") {
    $errors[] = "Date of birth is required.";
} else {
    $dateObject = DateTime::createFromFormat("Y-m-d", $dob);
    $isRealDate = $dateObject && $dateObject->format("Y-m-d") === $dob;
    if (!$isRealDate) {
        $errors[] = "Date of birth is not a valid date.";
    } elseif ($dob > date("Y-m-d")) {
        $errors[] = "Date of birth cannot be in the future.";
    }
}

/* Gender: only these three values are allowed */
$allowedGenders = array("Male", "Female", "Other");
if ($gender === "") {
    $errors[] = "Gender is required.";
} elseif (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Gender value is not valid.";
}

/* USN: required, exactly 10 letters or digits */
if ($usn === "") {
    $errors[] = "USN is required.";
} elseif (!preg_match("/^[A-Z0-9]{10}$/", $usn)) {
    $errors[] = "USN must have exactly 10 letters or digits.";
}

/* Course: only the five listed courses are allowed */
$allowedCourses = array("Computer Science", "Information Science", "Electronics", "Mechanical", "Civil");
if ($course === "") {
    $errors[] = "Course is required.";
} elseif (!in_array($course, $allowedCourses, true)) {
    $errors[] = "Course value is not valid.";
}

/* Address: required, 10 or more characters */
if ($address === "") {
    $errors[] = "Address is required.";
} elseif (strlen($address) < 10) {
    $errors[] = "Address must have at least 10 characters.";
}

/* Password: required, at least 8 characters, and both must match */
if ($password === "") {
    $errors[] = "Password is required.";
} elseif (strlen($password) < 8) {
    $errors[] = "Password must have at least 8 characters.";
} elseif ($password !== $confirmPassword) {
    $errors[] = "Password and confirm password do not match.";
}

/* Prepare the date of birth for display: 2004-05-11 -> 11 May 2004 */
$dobDisplay = $dob;
if ($dob !== "") {
    $dateObject = DateTime::createFromFormat("Y-m-d", $dob);
    if ($dateObject) {
        $dobDisplay = $dateObject->format("d M Y");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <main class="page">
        <section class="card">

            <?php if (count($errors) > 0): ?>
                <!-- ============ INVALID DATA ============ -->
                <h1>Registration Not Completed</h1>
                <p class="subtitle">Please correct the problems below and try again.</p>

                <ul class="error-list">
                    <?php foreach ($errors as $oneError): ?>
                        <li><?php echo $oneError; ?></li>
                    <?php endforeach; ?>
                </ul>

                <a class="link-button" href="index.html">Go Back to the Form</a>

            <?php else: ?>
                <!-- ============ SUCCESS ============ -->
                <h1>Registration Successful</h1>
                <p class="subtitle">Thank you for registering. Your details are shown below.</p>

                <div class="success-box">
                    Your registration form was submitted successfully.
                </div>

                <!-- Details table. Password is NOT shown. -->
                <table class="details-table">
                    <tr>
                        <th>Student Name</th>
                        <td><?php echo $fullName; ?></td>
                    </tr>
                    <tr>
                        <th>USN</th>
                        <td><?php echo $usn; ?></td>
                    </tr>
                    <tr>
                        <th>Email Address</th>
                        <td><?php echo $email; ?></td>
                    </tr>
                    <tr>
                        <th>Phone Number</th>
                        <td><?php echo $phone; ?></td>
                    </tr>
                    <tr>
                        <th>Date of Birth</th>
                        <td><?php echo $dobDisplay; ?></td>
                    </tr>
                    <tr>
                        <th>Gender</th>
                        <td><?php echo $gender; ?></td>
                    </tr>
                    <tr>
                        <th>Course</th>
                        <td><?php echo $course; ?></td>
                    </tr>
                    <tr>
                        <th>Address</th>
                        <td><?php echo $address; ?></td>
                    </tr>
                </table>

                <p class="note">For security, the password is not displayed or stored.</p>

                <a class="link-button" href="index.html">Register Another Student</a>
            <?php endif; ?>

        </section>
    </main>

</body>
</html>
