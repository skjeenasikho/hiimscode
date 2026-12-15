<?php

/**
 * API Handler - manages encrypted API calls to Vizpay DUX CORE V2.
 * Cloud Integration Testing Tool V1.9 (PHP port of api_handler.py)
 */

require_once __DIR__ . '/ApiDefinitions.php';
require_once __DIR__ . '/EncryptionHandler.php';
require_once __DIR__ . '/DPoPHandler.php';

final class ApiHandler
{
    private EncryptionHandler $encryption;
    private DPoPHandler $dpop;
    private string $baseUrl = 'http://uat.vizpay.in:4456';
    private ?string $sourceId = null;
    private ?string $token = null;
    private ?float $tokenGeneratedAt = null;
    private ?array $lastRequestLog = null;

    public function __construct(EncryptionHandler $encryption, DPoPHandler $dpop)
    {
        $this->encryption = $encryption;
        $this->dpop = $dpop;
    }

    // ----- Configuration -----

    public function setBaseUrl(?string $url): void
    {
        if ($url) {
            $this->baseUrl = rtrim($url, '/');
        }
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function setSourceId(?string $sourceId): void
    {
        $this->sourceId = $sourceId ? trim($sourceId) : null;
        $this->dpop->setSourceId($this->sourceId);
    }

    public function setToken(?string $token): void
    {
        $this->token = $token ? trim($token) : null;
        $this->tokenGeneratedAt = $token ? microtime(true) : null;
    }

    public function clearToken(): void
    {
        $this->token = null;
        $this->tokenGeneratedAt = null;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getApiList(): array
    {
        return ApiDefinitions::names();
    }

    public function getApiInfo(string $apiName): ?array
    {
        return ApiDefinitions::info($apiName);
    }

    public function buildUrl(string $apiName): string
    {
        $info = ApiDefinitions::info($apiName);
        if (!$info) {
            throw new RuntimeException("Unknown API: {$apiName}");
        }
        return $this->baseUrl . $info['path'];
    }

    /** Build request headers (SourceId, Proof=DPoP, Authorization=Bearer). */
    public function buildHeaders(string $apiName, ?string $dpopString): array
    {
        $info = ApiDefinitions::info($apiName);
        $headers = [
            'Content-Type' => 'application/json',
            'User-Agent'   => ICICI_USER_AGENT,
        ];

        if (!$this->sourceId) {
            throw new RuntimeException('Source ID is not set.');
        }
        $headers['SourceId'] = $this->sourceId;

        if ($info['needs_dpop']) {
            if (!$dpopString) {
                throw new RuntimeException("DPoP is required for {$apiName}.");
            }
            $headers['Proof'] = $dpopString;
        }

        if ($info['needs_token']) {
            if (!$this->token) {
                throw new RuntimeException("Bearer Token is required for {$apiName}. Run GenerateToken first.");
            }
            $headers['Authorization'] = 'Bearer ' . $this->token;
        }

        return $headers;
    }

    /**
     * Full flow: validate -> DPoP -> encrypt -> headers -> POST -> decrypt.
     *
     * @return array result structure mirroring api_handler.send_request()
     */
    public function sendRequest(string $apiName, string $plainJsonString, int $timeout = 30): array
    {
        $result = [
            'success'             => false,
            // 'api_name'            => $apiName,
            // 'url'                 => null,
            // 'request_headers'     => null,
            // 'request_plain'       => $plainJsonString,
            // 'request_encrypted'   => null,
            'http_code'           => null,
            'response_raw'        => null,
            // 'response_encrypted'  => null,
            // 'response_decrypted'  => null,
            'error'               => null,
        ];

        try {
            json_decode($plainJsonString);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new RuntimeException('Invalid JSON input: ' . json_last_error_msg());
            }

            $url = $this->buildUrl($apiName);
            // $result['url'] = $url;

            $info = ApiDefinitions::info($apiName);
            $dpopString = null;
            if ($info['needs_dpop']) {
                $dpopString = $this->dpop->generateDpop($url, $info['method']);
            }

            $headers = $this->buildHeaders($apiName, $dpopString);
            // $result['request_headers'] = $headers;

            $encErrors = $this->encryption->validateKeysForEncrypt();
            if ($encErrors) {
                throw new RuntimeException('Encryption key errors: ' . implode('; ', $encErrors));
            }

            $encryptedPayload = $this->encryption->encryptRequest($plainJsonString);
            // $result['request_encrypted'] = $encryptedPayload;

            $payloadJson = json_encode($encryptedPayload);
            [$status, $body, $curlErr] = $this->httpPost($url, $payloadJson, $headers, $timeout);

            if ($curlErr !== null) {
                // Distinguish timeout / connection errors like the Python version.
                if (stripos($curlErr, 'timed out') !== false || stripos($curlErr, 'timeout') !== false) {
                    $result['error'] = "Request timed out after {$timeout} seconds.";
                } else {
                    $result['error'] = "Connection failed. Check URL: {$url} ({$curlErr})";
                }
                $this->lastRequestLog = $result;
                return $result;
            }

            $result['http_code'] = $status;
            // $result['response_raw'] = $body;

            $responseJson = json_decode($body, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new RuntimeException('Server returned non-JSON response: ' . substr($body, 0, 500));
            }

            if (isset($responseJson['ResponseBody'], $responseJson['UUID'])) {
                // $result['response_encrypted'] = [
                //     'ResponseBody' => $responseJson['ResponseBody'],
                //     'UUID'         => $responseJson['UUID'],
                // ];

                $decErrors = $this->encryption->validateKeysForDecrypt();
                if ($decErrors) {
                    throw new RuntimeException('Decryption key errors: ' . implode('; ', $decErrors));
                }

                $decrypted = $this->encryption->decryptResponse($responseJson);
                $result['response_decrypted'] = $decrypted;

                if ($apiName === 'GenerateToken') {
                    $this->tryExtractToken($decrypted);
                }
            } else {
                $result['response_decrypted'] = json_encode($responseJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            }

            $result['success'] = true;
        } catch (Throwable $e) {
            $result['error'] = $e->getMessage();
        }

        $this->lastRequestLog = $result;
        return $result;
    }

    /** @return array{0:?int,1:?string,2:?string} [httpCode, body, curlError] */
    private function httpPost(string $url, string $payload, array $headers, int $timeout): array
    {
        if (session_status() === PHP_SESSION_ACTIVE) { // in case of session timeout (manually added)
            session_write_close();
        }
        
        $ch = curl_init($url);
        $headerLines = [];
        foreach ($headers as $k => $v) {
            $headerLines[] = "{$k}: {$v}";
        }
        // curl_setopt_array($ch, [
        //     CURLOPT_POST           => true,
        //     CURLOPT_POSTFIELDS     => $payload,
        //     CURLOPT_HTTPHEADER     => $headerLines,
        //     CURLOPT_RETURNTRANSFER => true,
        //     CURLOPT_TIMEOUT        => $timeout,
        //     CURLOPT_CONNECTTIMEOUT => $timeout,
        // ]);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => $headerLines,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => $timeout,

            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_ENCODING       => '',
            CURLOPT_FORBID_REUSE   => true,
            CURLOPT_FRESH_CONNECT  => true,
        ]);
        $body = curl_exec($ch);
        $errNo = curl_errno($ch);
        $err = curl_error($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        // if (session_status() !== PHP_SESSION_ACTIVE) {
        if (session_status() === PHP_SESSION_NONE) { // enables session write
            session_start();
        }

        if ($errNo !== 0) {
            return [null, null, $err];
        }
        return [$status, $body, null];
    }

    private function tryExtractToken(string $decryptedString): void
    {
        $data = json_decode($decryptedString, true);
        if (is_array($data) && isset($data['Token'])) {
            $this->token = $data['Token'];
            $this->tokenGeneratedAt = microtime(true);
        }
    }

    public function getTokenStatus(): string
    {
        return $this->token ? 'TOKEN AVAILABLE' : 'NO TOKEN';
    }

    public function getLastRequestLog(): ?array
    {
        return $this->lastRequestLog;
    }

    /** Pretty multi-line text summary of a result (mirrors format_result). */
    public function formatResult(array $result): string
    {
        $bar = str_repeat('=', 60);
        $lines = [
            $bar,
            "  API: {$result['api_name']}",
            "  URL: {$result['url']}",
            '  Success: ' . ($result['success'] ? 'True' : 'False'),
            $bar,
        ];

        if (!empty($result['request_headers'])) {
            $lines[] = "\n--- REQUEST HEADERS ---";
            foreach ($result['request_headers'] as $k => $v) {
                $display = strlen((string) $v) > 80 ? substr((string) $v, 0, 80) . '...' : $v;
                $lines[] = "  {$k}: {$display}";
            }
        }

        $lines[] = "\n--- REQUEST PLAIN JSON ---";
        $lines[] = '  ' . $result['request_plain'];

        if (!empty($result['request_encrypted'])) {
            $lines[] = "\n--- REQUEST ENCRYPTED ---";
            $lines[] = '  RequestBody: ' . substr($result['request_encrypted']['RequestBody'], 0, 60) . '...';
            $lines[] = '  UUID: ' . substr($result['request_encrypted']['UUID'], 0, 60) . '...';
        }

        $lines[] = "\n--- HTTP RESPONSE CODE: {$result['http_code']} ---";

        if (!empty($result['response_encrypted'])) {
            $lines[] = "\n--- RESPONSE ENCRYPTED ---";
            $lines[] = '  ResponseBody: ' . substr($result['response_encrypted']['ResponseBody'], 0, 60) . '...';
            $lines[] = '  UUID: ' . substr($result['response_encrypted']['UUID'], 0, 60) . '...';
        }

        if (!empty($result['response_decrypted'])) {
            $lines[] = "\n--- RESPONSE DECRYPTED ---";
            $pretty = self::tryPretty($result['response_decrypted']);
            $lines[] = '  ' . $pretty;
        }

        if (!empty($result['error'])) {
            $lines[] = "\n--- ERROR ---";
            $lines[] = '  ' . $result['error'];
        }

        $lines[] = "\n" . $bar;
        return implode("\n", $lines);
    }

    private static function tryPretty(string $maybeJson): string
    {
        $decoded = json_decode($maybeJson, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }
        return $maybeJson;
    }
}
