<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = htmlspecialchars($_POST['fullname']);
    $dob = htmlspecialchars($_POST['dob']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $gender = htmlspecialchars($_POST['gender']);
    $address = htmlspecialchars($_POST['address']);
    $course = htmlspecialchars($_POST['course']);

    echo '
    <div class="success-box">
        <div class="icon-check">✓</div>
        <h2>Application Received!</h2>
        <p>Your details have been registered successfully.</p>
        
        <table class="summary-table">
            <tr>
                <td>Full Name</td>
                <td>' . $fullname . '</td>
            </tr>
            <tr>
                <td>Date of Birth</td>
                <td>' . $dob . '</td>
            </tr>
            <tr>
                <td>Gender</td>
                <td>' . $gender . '</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>' . $email . '</td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>' . $phone . '</td>
            </tr>
            <tr>
                <td>Address</td>
                <td>' . $address . '</td>
            </tr>
            <tr>
                <td>Selected Course</td>
                <td>' . $course . '</td>
            </tr>
        </table>

        <button class="reset-btn" onclick="location.reload()">Submit Another Response</button>
    </div>
    ';
}
?>