<?php
require_once __DIR__ . '/../../controllers/AuthController.php';

$controller = new AuthController();

if (isset($_GET['code'])) {
    $code = $_GET['code'];
    $client_id = "324397060167-1pov3if4oqub5cnhqtf1co45ujbhof02.apps.googleusercontent.com";
    $client_secret = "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";
    $redirect_uri = "http://localhost/belajar-online/app/views/auth/login-proses.php";

    // Tukar code dengan access token
    $token_url = "https://oauth2.googleapis.com/token";
    $post_fields = [
        'code' => $code,
        'client_id' => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri' => $redirect_uri,
        'grant_type' => 'authorization_code'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $token_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_fields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    if (!$response) die('Gagal request token ke Google.');

    $token_data = json_decode($response, true);

    $access_token = $token_data['access_token'] ?? null;
    $refresh_token = $token_data['refresh_token'] ?? null; // <--- penting
    $expires_in = $token_data['expires_in'] ?? null;       // <--- penting

    if (!$access_token) die('Gagal mendapatkan access token dari Google.');

    // Ambil info user dari Google
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://www.googleapis.com/oauth2/v2/userinfo?access_token=" . $access_token);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $user_info_json = curl_exec($ch);
    curl_close($ch);

    if (!$user_info_json) die('Gagal mengambil data user dari Google.');

    $user_info = json_decode($user_info_json, true);

    if (!isset($user_info['id'], $user_info['name'], $user_info['email'])) {
        die('Data user dari Google tidak lengkap.');
    }

    // Login Google atau buat user baru + simpan token
    $controller->loginGoogle(
        $user_info['id'], 
        $user_info['name'], 
        $user_info['email'], 
        $access_token, 
        $refresh_token, 
        $expires_in
    );

} else {
    header("Location: ../../views/auth/login.php");
    exit;
}
