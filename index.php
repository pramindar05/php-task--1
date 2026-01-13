<?php
// Task 1 - ApexPlanet Internship (PHP & MySQL)
// Author: [Your Name]
// Description: Basic environment setup test file

// Display a simple welcome message
echo "<h1 style='text-align:center; color:#007bff;'>Welcome to ApexPlanet Internship 🚀</h1>";
echo "<p style='text-align:center;'>Your PHP environment is successfully set up!</p>";

// Display PHP info button
echo "<div style='text-align:center; margin-top:20px;'>
        <form method='post'>
            <button type='submit' name='show_info' style='padding:10px 20px; background:#007bff; color:#fff; border:none; border-radius:8px; cursor:pointer;'>Show PHP Info</button>
        </form>
      </div>";

// When the button is clicked, show PHP configuration details
if (isset($_POST['show_info'])) {
    phpinfo();
}
?>