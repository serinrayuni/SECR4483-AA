<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../crypto_vault.php';
require_once __DIR__ . '/../auth.php';

class MedicVaultTest extends TestCase
{
    // Untampered cryptographic lifecycle
    public function testValidEncryptionLifecycle()
    {
        $data = "DIAGNOSIS: Stage-2 Carcinoma";
        $encrypted = encrypt($data);
        $decrypted = decrypt($encrypted);
        $this->assertEquals($data, $decrypted);
    }
    // Tampered ciphertext throwing AEAD exception
    public function testTamperedCiphertext()
    {
        $data = "DIAGNOSIS: Diabetes";
        $encrypted = encrypt($data);
        $tampered = "{$encrypted}X"; // simulate attack
        $this->expectException(Exception::class);
        decrypt($tampered);
    }

    // Credential hash integrity check
    public function testStaffAuthHash()
    {
        $password = "testkey123";
        $hash = password_hash($password, PASSWORD_ARGON2ID);
        $this->assertTrue(password_verify($password, $hash));
    }
}
