<?php
include "db.php";
include "google_config.php";

function fail($msg) {
    die("<p><b>Login failed:</b> " . htmlspecialchars($msg) .
        "</p><p><a href='login.php'>Back to login</a></p>");
}

// Small helper for web requests
function http_request($url, $post = null, $bearer = null) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    if ($bearer !== null) {
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer $bearer"]);
    }
    $response = curl_exec($ch);
    if ($response === false) {
        $err = curl_error($ch);
        curl_close($ch);
        fail("Connection problem: $err");
    }
    curl_close($ch);
    return json_decode($response, true);
}

// 1. Did the user cancel or did Google return an error?
if (isset($_GET['error'])) {
    fail("Google returned an error: " . $_GET['error']);
}

// 2. Check the state value
if (!isset($_GET['state']) || !isset($_SESSION['oauth_state']) ||
    !hash_equals($_SESSION['oauth_state'], $_GET['state'])) {
    fail("Invalid login session. URL state: " . ($_GET['state'] ?? 'none') .
         " | Session state: " . ($_SESSION['oauth_state'] ?? 'none') .
         " | Session ID: " . session_id());
}
unset($_SESSION['oauth_state']);

if (!isset($_GET['code'])) {
    fail("No authorization code received.");
}

// 3. Trade the code for an access token
$token = http_request("https://oauth2.googleapis.com/token", [
    'code'          => $_GET['code'],
    'client_id'     => $GOOGLE_CLIENT_ID,
    'client_secret' => $GOOGLE_CLIENT_SECRET,
    'redirect_uri'  => $GOOGLE_REDIRECT_URI,
    'grant_type'    => 'authorization_code'
]);

if (!isset($token['access_token'])) {
    $detail = isset($token['error_description']) ? $token['error_description'] : "Could not get token.";
    fail($detail);
}

// 4. Get the user's email and name
$user = http_request("https://www.googleapis.com/oauth2/v3/userinfo", null, $token['access_token']);

if (!isset($user['email'])) {
    fail("Could not read your Google account.");
}
if (empty($user['email_verified'])) {
    fail("Your Google email is not verified.");
}

// 5. Is this email an allowed teacher?
$email = strtolower($user['email']);
$allowed = array_map('strtolower', $ALLOWED_TEACHERS);

if (!in_array($email, $allowed)) {
    fail("$email is not an authorized teacher account.");
}

// 6. Log in
session_regenerate_id(true);
$_SESSION['teacher'] = $email;
$_SESSION['teacher_name'] = isset($user['name']) ? $user['name'] : $email;

header("Location: index.php");
exit;
?>