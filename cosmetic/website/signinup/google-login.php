
<?php
require_once 'vendor/autoload.php';

session_start();

// Google Client Configuration
$client = new Google_Client();
$client->setClientId('YOUR_GOOGLE_CLIENT_ID_HERE'); <-- Add your Client ID here -->
$client->setClientSecret('YOUR_GOOGLE_CLIENT_SECRET_HERE'); <-- Add your Client Secret here -->
$client->setRedirectUri('http://localhost/web_project_cosmatics_website/google-login.php');
$client->addScope("email");
$client->addScope("profile");


// Check if we have a Google code back from the login
if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    $client->setAccessToken($token['access_token']);

    // Get user info
    $google_oauth = new Google_Service_Oauth2($client);
    $google_account_info = $google_oauth->userinfo->get();

    // Save user info in session
    $_SESSION['user_email'] = $google_account_info->email;
    $_SESSION['user_name'] = $google_account_info->name;

    // Redirect to home or dashboard
    header('Location: signIn.php'); // Adjust to your landing page
    exit();
}

// Create login URL
$login_url = $client->createAuthUrl();

if (!isset($_SESSION['user_email'])) {
    // User is not logged in, show login link
    header('Location: ' . filter_var($login_url, FILTER_SANITIZE_URL));

} else {
    // User is logged in, display welcome message
    echo 'Welcome, ' . htmlspecialchars($_SESSION['user_name']);
    
    echo '<br><a href="logout.php">Logout</a>'; // Add logout link
}
?>

