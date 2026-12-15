<?php
/**
 * DPoP Handler - Cloud Integration Testing Tool V1.9 (PHP port of dpop_handler.py)
 *
 * IMPORTANT: the EC key pair must be the SAME across all API calls in a session,
 * because the issued token is bound to the EC public key thumbprint (JKT).
 *
 * In the desktop app the key lived in memory for the app lifetime. In this web
 * port the EC private key PEM is held by the caller (the web layer stores it in
 * the PHP session) and re-injected via loadEcPrivateKey() so the same key is
 * reused across stateless HTTP requests.
 */

final class DPoPHandler
{
    /** @var \OpenSSLAsymmetricKey|null */
    private $ecPrivateKey = null;
    private ?string $ecPrivateKeyPem = null;
    private ?string $lastDpopString = null;
    private ?float $lastGeneratedAt = null;
    private int $validityHours = 8;
    private ?string $sourceId = null;
    private bool $keyGenerated = false;

    public function setSourceId(?string $sourceId): void
    {
        $this->sourceId = $sourceId ? trim($sourceId) : null;
    }

    public function getSourceId(): ?string
    {
        return $this->sourceId;
    }

    /** Reload a previously generated EC key (PEM) so the JKT stays stable. */
    public function loadEcPrivateKey(?string $pem): void
    {
        if (!$pem) {
            return;
        }
        $key = openssl_pkey_get_private($pem);
        if ($key === false) {
            return;
        }
        $this->ecPrivateKey = $key;
        $this->ecPrivateKeyPem = $pem;
        $this->keyGenerated = true;
    }

    public function getEcPrivateKeyPem(): ?string
    {
        return $this->ecPrivateKeyPem;
    }

    /** Generate the EC (P-256) key pair only if one is not already loaded. */
    private function generateEcKeyPair(): void
    {
        if ($this->keyGenerated && $this->ecPrivateKey) {
            return;
        }
        $res = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name'       => 'prime256v1', // == SECP256R1 / P-256
        ]);
        if ($res === false) {
            $errors = [];
            while (($e = openssl_error_string()) !== false) {
                $errors[] = $e;
            }
            $detail = $errors ? implode(' | ', $errors) : 'no OpenSSL error detail';
            throw new RuntimeException(
                'EC (P-256) key generation failed: ' . $detail
                . '. On Windows/PHPDesktop this usually means OpenSSL cannot find its '
                . 'config file: ensure php_openssl is enabled and set the OPENSSL_CONF '
                . 'environment variable (or openssl.cnf path) so EC key generation works.'
            );
        }
        openssl_pkey_export($res, $pem);
        $this->ecPrivateKey = $res;
        $this->ecPrivateKeyPem = trim($pem);
        $this->keyGenerated = true;
    }

    /** Force regenerate EC keys - call when starting a new session. */
    public function resetEcKeys(): void
    {
        $this->ecPrivateKey = null;
        $this->ecPrivateKeyPem = null;
        $this->keyGenerated = false;
        $this->lastDpopString = null;
        $this->lastGeneratedAt = null;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /** Build the public JWK from the current EC key. */
    private function getJwk(): array
    {
        $details = openssl_pkey_get_details($this->ecPrivateKey);
        if ($details === false || !isset($details['ec']['x'], $details['ec']['y'])) {
            throw new RuntimeException('Unable to read EC public coordinates.');
        }
        // Left-pad coordinates to exactly 32 bytes (P-256).
        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        return [
            'kty' => 'EC',
            'crv' => 'P-256',
            'x'   => $this->base64UrlEncode($x),
            'y'   => $this->base64UrlEncode($y),
        ];
    }

    /** RFC 7638 JWK SHA-256 thumbprint (sorted keys). */
    private function getJkt(): string
    {
        $jwk = $this->getJwk();
        ksort($jwk); // crv, kty, x, y
        $jwkSorted = json_encode($jwk, JSON_UNESCAPED_SLASHES);
        return $this->base64UrlEncode(hash('sha256', $jwkSorted, true));
    }

    /**
     * Sign header+payload as a compact JWS using ES256 (raw R||S signature).
     */
    private function signJwt(array $headerDict, array $payloadDict): string
    {
        $headerB64  = $this->base64UrlEncode(json_encode($headerDict, JSON_UNESCAPED_SLASHES));
        $payloadB64 = $this->base64UrlEncode(json_encode($payloadDict, JSON_UNESCAPED_SLASHES));
        $signingInput = $headerB64 . '.' . $payloadB64;

        $derSignature = '';
        if (!openssl_sign($signingInput, $derSignature, $this->ecPrivateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('ES256 signing failed: ' . openssl_error_string());
        }

        // openssl emits a DER-encoded ECDSA signature; JWS needs raw 32+32 R||S.
        [$r, $s] = self::derToRawRS($derSignature);
        $rawSignature = $r . $s;

        return $signingInput . '.' . $this->base64UrlEncode($rawSignature);
    }

    /**
     * Convert a DER ECDSA signature (SEQUENCE{ INTEGER r, INTEGER s }) into a
     * 64-byte raw R||S signature (32 bytes each, P-256).
     *
     * @return array{0:string,1:string}
     */
    private static function derToRawRS(string $der): array
    {
        $offset = 0;
        $len = strlen($der);

        $readByte = static function () use ($der, &$offset): int {
            return ord($der[$offset++]);
        };

        if ($readByte() !== 0x30) {
            throw new RuntimeException('Invalid DER signature: missing sequence.');
        }
        // Sequence length (may be long-form, but P-256 sigs are short-form).
        $seqLen = $readByte();
        if ($seqLen & 0x80) {
            $n = $seqLen & 0x7F;
            $seqLen = 0;
            for ($i = 0; $i < $n; $i++) {
                $seqLen = ($seqLen << 8) | $readByte();
            }
        }

        $readInt = static function () use ($der, &$offset, $readByte, $len): string {
            if ($readByte() !== 0x02) {
                throw new RuntimeException('Invalid DER signature: missing integer.');
            }
            $intLen = $readByte();
            $val = substr($der, $offset, $intLen);
            $offset += $intLen;
            // Strip a leading 0x00 sign byte if present.
            $val = ltrim($val, "\x00");
            // Left-pad to 32 bytes.
            return str_pad($val, 32, "\x00", STR_PAD_LEFT);
        };

        $r = $readInt();
        $s = $readInt();
        return [$r, $s];
    }

    /**
     * Generate a DPoP proof JWT for a specific API URL.
     * Reuses the same EC key pair across calls; only URL + timestamp change.
     */
    public function generateDpop(string $apiUrl, string $httpMethod = 'POST'): string
    {
        if (!$this->sourceId) {
            throw new RuntimeException('Source ID is not set.');
        }
        if ($apiUrl === '') {
            throw new RuntimeException('API URL is required.');
        }

        $this->generateEcKeyPair();

        $header = [
            'alg' => 'ES256',
            'typ' => 'dpop+jwt',
            'jwk' => $this->getJwk(),
        ];
        $payload = [
            'htu'      => $apiUrl,
            'htm'      => $httpMethod,
            'iat'      => time(),
            'jti'      => self::uuid4(),
            'sourceId' => $this->sourceId,
        ];

        $this->lastDpopString = $this->signJwt($header, $payload);
        $this->lastGeneratedAt = microtime(true);
        return $this->lastDpopString;
    }

    public function isDpopValid(): bool
    {
        if ($this->lastGeneratedAt === null) {
            return false;
        }
        return (microtime(true) - $this->lastGeneratedAt) < ($this->validityHours * 3600);
    }

    public function getDpopStatus(): string
    {
        if (!$this->lastDpopString) {
            return 'NOT GENERATED';
        }
        if ($this->isDpopValid()) {
            $remaining = (int) floor(($this->validityHours * 3600) - (microtime(true) - $this->lastGeneratedAt));
            $hours = intdiv($remaining, 3600);
            $minutes = intdiv($remaining % 3600, 60);
            return "VALID ({$hours}h {$minutes}m remaining)";
        }
        return 'EXPIRED';
    }

    public function getDpopString(): ?string
    {
        return $this->lastDpopString;
    }

    public function getJktPublic(): ?string
    {
        return $this->ecPrivateKey ? $this->getJkt() : null;
    }

    public function isKeyGenerated(): bool
    {
        return $this->keyGenerated;
    }

    public function clear(): void
    {
        $this->resetEcKeys();
    }

    private static function uuid4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
