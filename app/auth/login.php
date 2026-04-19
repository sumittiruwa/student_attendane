<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/google.php';

// Generate Google login URL
$authUrl = $provider->getAuthorizationUrl();

// Save state for security
$_SESSION['oauth2state'] = $provider->getState();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Attendance System</title>
</head>
<body>

    <h2>🔐 Login Page</h2>

    <a href="<?= $authUrl ?>">
        <button>Login with Google</button>
    </a>

</body>
</html>