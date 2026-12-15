<?php
// session_start();
require_once __DIR__ . '/src/bootstrap.php';

class ICICI
{
    protected string $sourceId;

    public function __construct()
    {
        $this->sourceId = ICICI_SOURCE_ID;
    }

    private function success(array $data = []): array
    {
        return array_merge(['status' => true], $data);
    }

    private function fail(string $message): array
    {
        return [
            'status' => false,
            'error'  => $message,
        ];
    }

    public function generateDpop(array $state): array
    {
        // EC key already exists and hasn't expired
        if (cache_icici(null, 'icici_ec_private_key_pem.pem')) {
            return $this->success([
                'result' => [
                    'success' => true,
                    'http_code' => 200,
                    'error' => '',
                    'response_decrypted' => json_encode(['RspCode' => "00", 'RspDesc' => "From Cache"])
                ]
            ]);
        }

        [$enc, $dpop, $api] = build_handlers($state);

        $sourceId = trim($this->sourceId);

        if ($sourceId === '') {
            return $this->fail('Source ID is required.');
        }

        $apiName = 'GenerateToken';

        $url = $api->buildUrl($apiName);

        $dpopStr = $dpop->generateDpop($url, 'POST');

        persist_ec_key($dpop);

        return $this->success([
            'dpop'   => $dpopStr,
            'status' => $dpop->getDpopStatus(),
            'jkt'    => $dpop->getJktPublic(),
            'result' => [
                'success' => true,
                'http_code' => 200,
                'error' => '',
                'response_decrypted' => json_encode(['RspCode' => "00"])
            ]
        ]);
    }

    public function sendRequest(array $state): array
    {
        [$enc, $dpop, $api] = build_handlers($state);
        $sourceId = trim((string) ($state['source_id'] ?? ''));
        if ($sourceId === '') {
            return $this->fail('Source ID is required.');
        }
        $plain = trim((string) ($state['request_body'] ?? ''));
        if ($plain === '') {
            return $this->fail('Request body is empty.');
        }
        json_decode($plain);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->fail('Invalid JSON: ' . json_last_error_msg());
        }

        $apiName = (string) ($state['api_selected'] ?? 'GenerateToken');
        $token = cache_icici(null, 'icici_token.cache', (18 * 24 * 60 * 60));
        if(($apiName == 'GenerateToken') && !empty($token)) {
            return $this->success([
                'result' => [
                    'success' => true,
                    'http_code' => 200,
                    'error' => '',
                    'response_decrypted' => json_encode(['RspCode' => "00", 'RspDesc' => "From Cache", 'token' => $token])
                ],
                'token'   => $token
            ]);
        }

        $info = ApiDefinitions::info($apiName);
        if ($info['needs_token'] && empty($token)) {
            return $this->fail('Bearer Token is required for ' . $apiName . '. Run GenerateToken first.');
        }

        $result = $api->sendRequest($apiName, $plain, 30);
        persist_ec_key($dpop);

        // Persist any token obtained from GenerateToken.
        $newToken = $api->getToken();
        if (!empty($newToken)) {
            cache_icici($newToken, 'icici_token.cache', (18 * 24 * 60 * 60));
        }

        // Generate a cURL for the sent request.
        // $curl = '';
        // if ($result['request_headers'] && $result['request_encrypted'] && $result['url']) {
        //     $curl = build_curl($result['url'], $result['request_headers'], $result['request_encrypted']);
        // }

        return $this->success([
            'result'    => $result,
            // 'curl'      => $curl,
            'token'     => cache_icici(null, 'icici_token.cache', (18 * 24 * 60 * 60)) ?? '',
            // 'formatted' => $api->formatResult($result),
        ]);
    }
}
