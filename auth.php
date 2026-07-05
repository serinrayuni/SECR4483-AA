<?php
function verifyUser($inputKey)
{
    // HASHING USING ARGON2ID
    $stored_hash = password_hash("test", PASSWORD_ARGON2ID);
    return password_verify($inputKey, $stored_hash);
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {

    $inputKey = trim($_POST['auth_key']);
    
    // CHARACTER BOUND CHECKING
    if (mb_strlen($inputKey, 'UTF-8') > 256) {
        die("Fatal Error: Bound overflow detected."); 
    }

    if (verifyUser($inputKey)) {
        echo "Access Granted.";
    } else {
        echo "Access Denied.";
    }
}
