<?php

/**
 * Bootstrap - shared paths and config persistence for the web layer.
 * Cloud Integration Testing Tool V1.9 (PHP port)
 */

require_once __DIR__ . '/ApiDefinitions.php';
require_once __DIR__ . '/EncryptionHandler.php';
require_once __DIR__ . '/DPoPHandler.php';
require_once __DIR__ . '/ApiHandler.php';

const PROJECT_ROOT = __DIR__ . '/..';
const CONFIG_FILE = PROJECT_ROOT . '/config.json';

/** Default config used when config.json is absent. */
function default_config(): array
{
    return [
        'base_url'            => 'http://uat.vizpay.in:4456',
        'source_id'           => '',
        'aes_size'            => '256',
        'api_selected'        => 'GenerateToken',
        'client_public_key'   => '',
        'client_private_key'  => '',
        'vizpay_public_key'   => '',
        'token'               => '',
        'request_body'        => '',
        'request_field_cache' => new stdClass(),
    ];
}

function load_config(): array
{
    if (!is_file(CONFIG_FILE)) {
        return default_config();
    }
    $data = json_decode(file_get_contents(CONFIG_FILE), true);
    if (!is_array($data)) {
        return default_config();
    }
    return array_merge(default_config(), $data);
}

function save_config(array $data): bool
{
    $current = load_config();
    $merged = array_merge($current, $data);
    return file_put_contents(
        CONFIG_FILE,
        json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    ) !== false;
}

/**
 * Build a fully-configured set of handlers from a posted "state" payload plus
 * session-held values (token, EC key). Mirrors the desktop "_apply_keys_from_ui".
 */
function build_handlers(array $state): array
{
    $enc = new EncryptionHandler();
    $aes = (int) ($state['aes_size'] ?? 256);
    $enc->setAesKeySize(in_array($aes, [128, 256], true) ? $aes : 256);

    $pub  = trim((string) ($state['client_public_key'] ?? ''));
    $priv = trim((string) ($state['client_private_key'] ?? ''));
    $vpub = trim((string) ($state['vizpay_public_key'] ?? ''));
    if ($pub !== '' && $priv !== '') {
        $enc->setClientKeys($pub, $priv);
    } elseif ($priv !== '') {
        $enc->setClientKeys(null, $priv);
    }
    if ($vpub !== '') {
        $enc->setVizpayPublicKey($vpub);
    }

    $dpop = new DPoPHandler();
    // Reuse the EC key held in the session so the JKT is stable across calls.
    $pem = cache_icici(null, 'icici_ec_private_key_pem.pem');

    if (!empty($pem)) {
        $dpop->loadEcPrivateKey($pem);
    }

    $api = new ApiHandler($enc, $dpop);
    $api->setBaseUrl(trim((string) ($state['base_url'] ?? '')));
    $sourceId = trim((string) ($state['source_id'] ?? ''));
    if ($sourceId !== '') {
        $api->setSourceId($sourceId);
    }
    
    $token = cache_icici(null, 'icici_token.cache');
    if (!empty($token)) {
        $api->setToken($token);
    }

    return [$enc, $dpop, $api];
}

/** Persist the (possibly newly generated) EC key back to the session. */
function persist_ec_key(DPoPHandler $dpop): void
{
    $pem = $dpop->getEcPrivateKeyPem();

    if ($pem) {
        cache_icici($pem, 'icici_ec_private_key_pem.pem');
        // $_SESSION['ec_private_key_pem'] = $pem;
    }
}

/** Build the headers shown in the UI / cURL (mirrors _build_headers_for_api). */
function build_display_headers(string $apiName, string $sourceId, ?string $dpopString, ?string $token): array
{
    $headers = ['Content-Type' => 'application/json'];
    if ($sourceId !== '') {
        $headers['source_id'] = $sourceId;
    }
    if ($apiName === 'GenerateToken') {
        if ($dpopString) {
            $headers['Proof'] = $dpopString;
        }
    } else {
        if ($token) {
            $headers['Authorization'] = 'Bearer ' . $token;
        }
        if ($dpopString) {
            $headers['Proof'] = $dpopString;
        }
    }
    return $headers;
}

/** Generate a cURL command string (mirrors _generate_curl). */
function build_curl(string $url, array $headers, array $encryptedPayload): string
{
    $parts = ["curl --location '{$url}'"];
    foreach ($headers as $k => $v) {
        $parts[] = "--header '{$k}: {$v}'";
    }
    $body = json_encode($encryptedPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    $parts[] = "--data '{$body}'";
    return implode(" \\\n", $parts);
}

function cache_icici($pem = null, $file = 'icici_ec_private_key_pem.pem', $ttl = 7 * 60 * 60)
{
    $dir  = APPPATH . 'cache/';
    $file = $dir . $file;

    if ($pem !== null) {

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return file_put_contents($file, $pem) !== false;
    }

    if (file_exists($file)) {

        // Default expire after 7 hours
        if ((time() - filemtime($file)) > $ttl) {
            unlink($file);
            return null;
        }

        return file_get_contents($file);
    }

    return null;
}
