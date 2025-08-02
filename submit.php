<?php    
 if($_SERVER["REQUEST_METHOD"] == "GET") {
        echo "Username : " .$_GET['username'] . "<br />";
        echo "Password : " .$_GET['passcode'] . "<br />";
        echo "Confirm Password" .$_GET['confirm_passcode'] . "<br />";
        echo "Mobile Number : " .$_GET['mob_no'] . "<br />";
        echo "E-mail : " .$_GET['E-mail'] . "<br />";
}
?>