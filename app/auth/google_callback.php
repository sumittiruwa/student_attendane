<?php

require_once '../config/google.php';
require_once '../config/db.php';

// FIX session warning
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['code'])) {
    exit("Login failed: No authorization code");
}

try {

    /* ---------------------------
        GET ACCESS TOKEN
    ----------------------------*/
    $token = $provider->getAccessToken('authorization_code', [
        'code' => $_GET['code']
    ]);

    /* ---------------------------
        GET USER INFO
    ----------------------------*/
    $user = $provider->getResourceOwner($token);

    $oauthId = $user->getId();

    // safer extraction
    $data = $user->toArray();

    $name  = $data['name'] ?? $data['given_name'] ?? 'Unknown';
    $email = $data['email'] ?? null;

    if (!$oauthId || !$email) {
        exit("Google user data not found (check scopes)");
    }

    /* ---------------------------
        CHECK USER IN DATABASE
    ----------------------------*/
    $stmt = $conn->prepare("SELECT * FROM users WHERE oauth_id = ?");
    $stmt->execute([$oauthId]);
    $existing = $stmt->fetch();

    if (!$existing) {

        $stmt = $conn->prepare("
            INSERT INTO users (oauth_id, name, email, provider)
            VALUES (?, ?, ?, 'google')
        ");

        $stmt->execute([$oauthId, $name, $email]);

        $userId = $conn->lastInsertId();

    } else {
        $userId = $existing['id'];
    }

    /* ---------------------------
        CREATE SESSION
    ----------------------------*/
    $_SESSION['user'] = [
        'id'    => $userId,
        'name'  => $name,
        'email' => $email
    ];

    /* ---------------------------
        REDIRECT
    ----------------------------*/
    header("Location: ../dashboard.php");
    exit;

} catch (Exception $e) {
    exit("OAuth Error: " . $e->getMessage());
}

?>