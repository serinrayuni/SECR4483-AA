<?php

$_ENV['APP_KEY'] ??= 'MedVaultKey123!';
function encrypt($medical_payload)
{
    // Load key from .env
    $secret_key = $_ENV['APP_KEY'];

    // Generate 12-byte IV
    $iv = random_bytes(12);

    // Authentication tag
    $tag = "";

    $ciphertext = openssl_encrypt(
        $medical_payload,
        "aes-256-gcm",
        $secret_key,
        0,
        $iv,
        $tag
    );
    
    if ($ciphertext === false) {
        throw new Exception("Encryption failed");
    }

    return base64_encode("{$iv}{$ciphertext}{$tag}");
}

function decrypt($payload)
{
    $secret_key = $_ENV['APP_KEY'];

    $data = base64_decode($payload);

    $iv = substr($data, 0, 12);
    $tag = substr($data, -16);
    $ciphertext = substr($data, 12, -16);

    $plaintext = openssl_decrypt(
        $ciphertext,
        "aes-256-gcm",
        $secret_key,
        0,
        $iv,
        $tag
    );

    if ($plaintext === false) {
        throw new Exception("AEAD authentication failed.");
    }

    return $plaintext;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $medical_payload = $_POST['payload'];

    $encrypted = encrypt($medical_payload);

    echo json_encode([
        "status" => "vaulted",
        "data" => $encrypted
    ]);
}
