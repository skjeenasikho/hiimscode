<?php
/**
 * Encryption Handler - AES + RSA Hybrid Encryption
 * Cloud Integration Testing Tool V1.9 (PHP port of encryption_handler.py)
 *
 * Request:  compact JSON -> AES-CBC (random key+IV) -> base64(iv|cipher) = RequestBody
 *           AES key -> RSA/PKCS1v1.5 (Vizpay public key) -> base64 = UUID
 * Response: UUID -> RSA/PKCS1v1.5 decrypt (client private key) -> AES key
 *           ResponseBody -> base64 decode -> iv|cipher -> AES-CBC decrypt
 *           (result may itself be base64-encoded JSON)
 */

final class EncryptionHandler
{
    private int $aesKeySize = 256;
    private ?string $clientPublicKey = null;
    private ?string $clientPrivateKey = null;
    private ?string $vizpayPublicKey = null;
    private array $lastDebugInfo = [];

    public function setAesKeySize(int $size): void
    {
        if (!in_array($size, [128, 256], true)) {
            throw new InvalidArgumentException('AES key size must be 128 or 256');
        }
        $this->aesKeySize = $size;
    }

    public function getAesKeySize(): int
    {
        return $this->aesKeySize;
    }

    public function setClientKeys(?string $publicKeyPem, ?string $privateKeyPem): void
    {
        $this->clientPublicKey  = $publicKeyPem  ? $this->formatPemKey($publicKeyPem, 'PUBLIC')   : null;
        $this->clientPrivateKey = $privateKeyPem ? $this->formatPemKey($privateKeyPem, 'PRIVATE') : null;
    }

    public function setVizpayPublicKey(?string $keyPem): void
    {
        $this->vizpayPublicKey = $keyPem ? $this->formatPemKey($keyPem, 'PUBLIC') : null;
    }

    public function clearAllKeys(): void
    {
        $this->clientPublicKey = null;
        $this->clientPrivateKey = null;
        $this->vizpayPublicKey = null;
    }

    public function getClientPublicKey(): ?string  { return $this->clientPublicKey; }
    public function getClientPrivateKey(): ?string { return $this->clientPrivateKey; }
    public function getVizpayPublicKey(): ?string  { return $this->vizpayPublicKey; }

    /**
     * Normalise a PEM/base64 key into a valid PEM string.
     * Mirrors _format_pem_key(): try as-is, else strip headers/whitespace and
     * re-wrap at 64 chars under each candidate header until one imports cleanly.
     */
    private function formatPemKey(string $keyInput, string $keyType = 'PUBLIC'): ?string
    {
        $keyStr = trim($keyInput);
        if ($keyStr === '') {
            return null;
        }

        // 1) Try the input as supplied.
        if ($this->canImport($keyStr, $keyType)) {
            return $keyStr;
        }

        // 2) Strip every known armour line and all whitespace.
        $tags = [
            '-----BEGIN PUBLIC KEY-----', '-----END PUBLIC KEY-----',
            '-----BEGIN RSA PUBLIC KEY-----', '-----END RSA PUBLIC KEY-----',
            '-----BEGIN RSA PRIVATE KEY-----', '-----END RSA PRIVATE KEY-----',
            '-----BEGIN PRIVATE KEY-----', '-----END PRIVATE KEY-----',
        ];
        $raw = str_replace($tags, '', $keyStr);
        $raw = preg_replace('/\s+/', '', $raw);
        if ($raw === '' || $raw === null) {
            return null;
        }

        // 3) Re-wrap under each candidate header for the key type.
        $headerSets = $keyType === 'PRIVATE'
            ? [['-----BEGIN RSA PRIVATE KEY-----', '-----END RSA PRIVATE KEY-----'],
               ['-----BEGIN PRIVATE KEY-----', '-----END PRIVATE KEY-----']]
            : [['-----BEGIN PUBLIC KEY-----', '-----END PUBLIC KEY-----'],
               ['-----BEGIN RSA PUBLIC KEY-----', '-----END RSA PUBLIC KEY-----']];

        foreach ($headerSets as [$header, $footer]) {
            $lines = [$header];
            foreach (str_split($raw, 64) as $chunk) {
                $lines[] = $chunk;
            }
            $lines[] = $footer;
            $formatted = implode("\n", $lines);
            if ($this->canImport($formatted, $keyType)) {
                return $formatted;
            }
        }

        throw new RuntimeException('Cannot parse RSA ' . strtolower($keyType) . ' key');
    }

    private function canImport(string $pem, string $keyType): bool
    {
        $res = $keyType === 'PRIVATE'
            ? @openssl_pkey_get_private($pem)
            : @openssl_pkey_get_public($pem);
        return $res !== false;
    }

    /**
     * Generate a fresh client RSA key pair.
     * Private key in PKCS#8 ("BEGIN PRIVATE KEY"), public in SPKI ("BEGIN PUBLIC KEY"),
     * matching the Python pycryptodome export.
     *
     * @return array{0:string,1:string} [publicPem, privatePem]
     */
    public function generateRsaKeyPair(int $keySize = 2048): array
    {
        if (!in_array($keySize, [1024, 2048, 4096], true)) {
            throw new InvalidArgumentException('RSA key size must be 1024, 2048, or 4096');
        }
        $res = openssl_pkey_new([
            'private_key_bits' => $keySize,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);
        if ($res === false) {
            throw new RuntimeException('RSA key generation failed: ' . openssl_error_string());
        }
        openssl_pkey_export($res, $privatePem);            // PKCS#8 PEM
        $details = openssl_pkey_get_details($res);
        $publicPem = $details['key'];                       // SPKI PEM

        $this->clientPrivateKey = trim($privatePem);
        $this->clientPublicKey  = trim($publicPem);
        return [$this->clientPublicKey, $this->clientPrivateKey];
    }

    /**
     * Encrypt a plaintext JSON string into the {RequestBody, UUID} envelope.
     *
     * @return array{RequestBody:string,UUID:string}
     */
    public function encryptRequest(string $plainJsonString): array
    {
        if (!$this->vizpayPublicKey) {
            throw new RuntimeException('Vizpay public key not set.');
        }

        // Re-serialise to compact JSON identical to Python json.dumps(separators=(",",":")).
        $parsed = json_decode($plainJsonString);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new RuntimeException('Invalid JSON: ' . json_last_error_msg());
        }
        // JSON_UNESCAPED_SLASHES => slashes not escaped (Python default);
        // unicode is left escaped (Python ensure_ascii default).
        $compactJson = json_encode($parsed, JSON_UNESCAPED_SLASHES);

        $aesKey = random_bytes(intdiv($this->aesKeySize, 8));
        $iv = random_bytes(16);
        $cipherName = 'aes-' . $this->aesKeySize . '-cbc';

        $ciphertext = openssl_encrypt($compactJson, $cipherName, $aesKey, OPENSSL_RAW_DATA, $iv);
        if ($ciphertext === false) {
            throw new RuntimeException('AES encryption failed: ' . openssl_error_string());
        }
        $requestBody = base64_encode($iv . $ciphertext);

        $vizpayKey = openssl_pkey_get_public($this->vizpayPublicKey);
        if ($vizpayKey === false) {
            throw new RuntimeException('Vizpay public key invalid.');
        }
        if (!openssl_public_encrypt($aesKey, $encryptedAesKey, $vizpayKey, OPENSSL_PKCS1_PADDING)) {
            throw new RuntimeException('RSA encryption of AES key failed: ' . openssl_error_string());
        }
        $uuidField = base64_encode($encryptedAesKey);

        $rsaBits = (openssl_pkey_get_details($vizpayKey)['bits']) ?? null;
        $padded = (intdiv(strlen($compactJson), 16) + 1) * 16; // PKCS7 padded length
        $this->lastDebugInfo = [
            'compact_json'            => $compactJson,
            'compact_json_bytes'      => strlen($compactJson),
            'padded_bytes'            => $padded,
            'ciphertext_bytes'        => strlen($ciphertext),
            'aes_key_size_bits'       => $this->aesKeySize,
            'iv_plus_cipher_bytes'    => strlen($iv . $ciphertext),
            'request_body_b64_length' => strlen($requestBody),
            'uuid_b64_length'         => strlen($uuidField),
            'rsa_key_size'            => $rsaBits,
        ];

        return ['RequestBody' => $requestBody, 'UUID' => $uuidField];
    }

    public function getDebugInfo(): array
    {
        return $this->lastDebugInfo;
    }

    /**
     * Decrypt a {ResponseBody, UUID} envelope back into a plaintext string.
     */
    public function decryptResponse(array $encryptedResponse): string
    {
        if (!$this->clientPrivateKey) {
            throw new RuntimeException('Client private key not set.');
        }
        $responseBodyB64 = $encryptedResponse['ResponseBody'] ?? null;
        $uuidB64 = $encryptedResponse['UUID'] ?? null;
        if (!$responseBodyB64 || !$uuidB64) {
            throw new RuntimeException("Response must have 'ResponseBody' and 'UUID'.");
        }

        // Step 1 - RSA decrypt the AES key with the client private key.
        $clientKey = openssl_pkey_get_private($this->clientPrivateKey);
        if ($clientKey === false) {
            throw new RuntimeException('Client private key invalid.');
        }
        $encryptedAesKey = base64_decode($uuidB64, true);
        $ok = @openssl_private_decrypt($encryptedAesKey, $aesKey, $clientKey, OPENSSL_PKCS1_PADDING);
        if (!$ok || $aesKey === null) {
            throw new RuntimeException(
                'RSA decryption failed. The response was encrypted with a public key ' .
                'that does NOT match your Client Private Key. Make sure Vizpay has your ' .
                'correct Client Public Key registered.'
            );
        }

        // Step 2 - split IV + ciphertext.
        $responseData = base64_decode($responseBodyB64, true);
        $iv = substr($responseData, 0, 16);
        $ciphertext = substr($responseData, 16);

        // Step 3 - AES-CBC decrypt (cipher inferred from recovered key length).
        $bits = strlen($aesKey) * 8;
        $cipherName = 'aes-' . $bits . '-cbc';
        $decrypted = openssl_decrypt($ciphertext, $cipherName, $aesKey, OPENSSL_RAW_DATA, $iv);
        if ($decrypted === false) {
            throw new RuntimeException('AES decryption failed: ' . openssl_error_string());
        }

        // Step 4 - Vizpay may base64-encode the JSON before AES; unwrap if so.
        $maybe = base64_decode($decrypted, true);
        if ($maybe !== false) {
            json_decode($maybe);
            if (json_last_error() === JSON_ERROR_NONE && trim($maybe) !== '') {
                return $maybe;
            }
        }

        // Step 5 - return as-is.
        return $decrypted;
    }

    public function validateKeysForEncrypt(): array
    {
        $errors = [];
        if (!$this->vizpayPublicKey) {
            $errors[] = 'Vizpay Public Key is missing.';
        } else {
            $key = openssl_pkey_get_public($this->vizpayPublicKey);
            if ($key === false) {
                $errors[] = 'Vizpay Public Key invalid.';
            } else {
                $bits = openssl_pkey_get_details($key)['bits'] ?? 0;
                if ($bits < 1024) {
                    $errors[] = "Key too small: {$bits} bits";
                }
            }
        }
        return $errors;
    }

    public function validateKeysForDecrypt(): array
    {
        $errors = [];
        if (!$this->clientPrivateKey) {
            $errors[] = 'Client Private Key is missing.';
        } elseif (openssl_pkey_get_private($this->clientPrivateKey) === false) {
            $errors[] = 'Client Private Key invalid.';
        }
        return $errors;
    }

    public function validateAllKeys(): array
    {
        return array_merge($this->validateKeysForEncrypt(), $this->validateKeysForDecrypt());
    }
}
