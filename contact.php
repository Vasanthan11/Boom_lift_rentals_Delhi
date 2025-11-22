<?php
// contact.php

// Change this to the email address where you want to receive enquiries
$toEmail = "info@boomliftrentalsdelhi.com";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Method Not Allowed";
    exit;
}

// Simple sanitizing helper
function clean_input($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

$name           = isset($_POST["full_name"])      ? clean_input($_POST["full_name"])      : "";
$email          = isset($_POST["email"])          ? clean_input($_POST["email"])          : "";
$contactNumber  = isset($_POST["contact"])        ? clean_input($_POST["contact"])        : "";
$area           = isset($_POST["area"])           ? clean_input($_POST["area"])           : "";
$equipmentType  = isset($_POST["equipment_type"]) ? clean_input($_POST["equipment_type"]) : "";

$errors = [];

// Basic validation
if ($name === "") {
    $errors[] = "Full Name is required.";
}
if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid Email Address is required.";
}
if ($contactNumber === "") {
    $errors[] = "Contact Number is required.";
}
if ($area === "") {
    $errors[] = "Area / Location is required.";
}
if ($equipmentType === "") {
    $errors[] = "Equipment Type is required.";
}

// If any error, show them
if (!empty($errors)) {
    echo "<h2>There was a problem with your submission:</h2>";
    echo "<ul>";
    foreach ($errors as $err) {
        echo "<li>" . $err . "</li>";
    }
    echo "</ul>";
    echo "<p><a href='javascript:history.back()'>Go back and fix the form</a></p>";
    exit;
}

// Build email message
$subject = "New Enquiry - Boom Lift / Scissor Lift (Website)";
$message = "You have received a new enquiry from the website:\n\n";
$message .= "Name: " . $name . "\n";
$message .= "Email: " . $email . "\n";
$message .= "Contact Number: " . $contactNumber . "\n";
$message .= "Area / Location: " . $area . "\n";
$message .= "Equipment Type: " . $equipmentType . "\n\n";
$message .= "Submitted on: " . date("Y-m-d H:i:s") . "\n";

// Email headers
$headers   = "From: Boomlift Rentals Delhi <no-reply@yourdomain.com>\r\n";
$headers  .= "Reply-To: " . $email . "\r\n";
$headers  .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Try to send
if (mail($toEmail, $subject, $message, $headers)) {
    // Simple success message
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Enquiry Submitted</title>
        <style>
            body {
                font-family: 'Poppins', Arial, sans-serif;
                background: #F7F7F7;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 100vh;
                margin: 0;
            }
            .thankyou-box {
                background: #ffffff;
                padding: 30px 40px;
                border-radius: 8px;
                box-shadow: 0 4px 16px rgba(0,0,0,0.08);
                max-width: 480px;
                text-align: center;
            }
            .thankyou-box h1 {
                margin-bottom: 10px;
                color: #854836;
                font-size: 24px;
            }
            .thankyou-box p {
                margin-bottom: 6px;
                color: #555;
            }
            .thankyou-box a {
                display: inline-block;
                margin-top: 15px;
                padding: 10px 16px;
                background: #FFB22C;
                color: #000;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 600;
            }
            .thankyou-box a:hover {
                background: #854836;
                color: #fff;
            }
        </style>
    </head>
    <body>
        <div class="thankyou-box">
            <h1>Thank you, <?php echo $name; ?>!</h1>
            <p>Your enquiry has been sent successfully.</p>
            <p>Our team will contact you soon with a quote for your boom lift / scissor lift requirement.</p>
            <a href="index.html">Back to Home</a>
        </div>
    </body>
    </html>
    <?php
} else {
    // If mail() fails
    echo "<h2>Sorry, something went wrong.</h2>";
    echo "<p>Your enquiry could not be sent. Please try again later or contact us directly at <a href='mailto:" . $toEmail . "'>" . $toEmail . "</a>.</p>";
}
