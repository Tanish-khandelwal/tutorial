<?php
$username = $passcode = $confirm_passcode = $mob_no = $email = "";
$err_username = $err_passcode = $err_confirm = $err_mobile = $err_email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $passcode = $_POST['passcode'] ?? '';
    $confirm_passcode = $_POST['confirm_passcode'] ?? '';
    $mob_no = trim($_POST['mob_no'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (empty($username)) {
        $err_username = "Name Required";
    }
    if (empty($passcode)) {
        $err_passcode = "Passcode Required";
    }
    if (empty($confirm_passcode)) {
        $err_confirm = "Re-Password Required";
    } elseif ($passcode !== $confirm_passcode) {
        $err_confirm = "Passwords do not match";
    }
    if (empty($mob_no)) {
        $err_mobile = "Mobile no. Required";
    } elseif (!is_numeric($mob_no) || strlen($mob_no) != 10) {
        $err_mobile = "Valid 10 digit Mobile Number Required";
    }
    if (empty($email)) {
        $err_email = "E-mail Required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err_email = "Valid Email Required";
    }
    $has_error = $err_username || $err_passcode || $err_confirm || $err_mobile || $err_email;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form with Server-side Validation</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .error { color: red; font-size: 0.95em; }
        .success { color: green; }
    </style>
</head>
<body>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($has_error)) {
        echo "Username : " .$_POST['username'] . "<br />";
        echo "Password : " .$_POST['passcode'] . "<br />";
        echo "Confirm Password" .$_POST['confirm_passcode'] . "<br />";
        echo "Mobile Number : " .$_POST['mob_no'] . "<br />";
        echo "E-mail : " .$_POST['email'] . "<br />"; 
    } else {
    ?>
    <form method="post" action="form.php">
        <div>
            <h1>Login</h1>
            Username: <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>"><br>
            <span class="error"><?php echo $err_username; ?></span><br>
            Password: <input type="password" name="passcode"><br>
            <span class="error"><?php echo $err_passcode; ?></span><br>
            Re Password: <input type="password" name="confirm_passcode"><br>
            <span class="error"><?php echo $err_confirm; ?></span><br>
            Mobile No.: <input type="text" name="mob_no" value="<?php echo htmlspecialchars($mob_no); ?>"><br>
            <span class="error"><?php echo $err_mobile; ?></span><br>
            E-mail: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"><br>
            <span class="error"><?php echo $err_email; ?></span><br>
            <input type="submit" value="Submit">
        </div>
    </form>
    <?php } ?>
</body>
</html>