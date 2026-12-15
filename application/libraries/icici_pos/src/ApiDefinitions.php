<?php
/**
 * API Definitions & Merchant field templates
 * Cloud Integration Testing Tool V1.9 (PHP port)
 *
 * Mirrors API_DEFINITIONS (api_handler.py) and MERCHANT_API_FIELDS (main.py).
 */

final class ApiDefinitions
{
    /** All endpoints exposed by DUX CORE V2. */
    public const APIS = [
        'GenerateToken' => [
            'name'        => 'GenerateToken',
            'path'        => '/erp/secureauthservice/SecurityTokenManager/GenerateToken',
            'method'      => 'POST',
            'needs_token' => false,
            'needs_dpop'  => true,
            'description' => 'Generate auth token using DPoP proof',
        ],
        'PushTxnV2' => [
            'name'        => 'PushTxnV2',
            'path'        => '/erp/erpservice/ERP/V2/PushTxn',
            'method'      => 'POST',
            'needs_token' => true,
            'needs_dpop'  => true,
            'description' => 'Push transaction (Sale/DQR) to POS',
        ],
        'CheckStatusV2' => [
            'name'        => 'CheckStatusV2',
            'path'        => '/erp/erpservice/ERP/V2/CheckStatus',
            'method'      => 'POST',
            'needs_token' => true,
            'needs_dpop'  => true,
            'description' => 'Check transaction status',
        ],
        'CallbackCheckStatusV2' => [
            'name'        => 'CallbackCheckStatusV2',
            'path'        => '/erp/erpservice/ERP/V2/CallbackStatusCheck',
            'method'      => 'POST',
            'needs_token' => true,
            'needs_dpop'  => true,
            'description' => 'Callback check transaction status',
        ],
        'CancelV2' => [
            'name'        => 'CancelV2',
            'path'        => '/erp/erpservice/ERP/Transaction/V2/CancelTxn',
            'method'      => 'POST',
            'needs_token' => true,
            'needs_dpop'  => true,
            'description' => 'Cancel a transaction',
        ],
    ];

    /**
     * Dynamic input fields per API.
     * Each field: [key, label, sample, placeholder, required]
     */
    public const MERCHANT_FIELDS = [
        'GenerateToken' => [
            ['UserName', 'Username', '', 'Merchant API username', true],
            ['PassKey', 'Passkey', '', 'Merchant API pass key', true],
        ],
        'PushTxnV2' => [
            ['mid', 'Merchant ID', '', 'MID shared during onboarding', true],
            ['tid', 'Terminal ID', '', 'Terminal ID', true],
            ['tran_type', 'Transaction type', '1', '1 for sale/payment test', true],
            ['amount', 'Amount', '', 'Example: 1 or 100.50', true],
            ['tip', 'Tip', '', 'Optional tip amount', false],
            ['bill_no', 'Bill number', '', 'Merchant bill or invoice number', true],
            ['erp_tran_id', 'ERP transaction ID', '', 'Unique transaction reference', true],
        ],
        'CheckStatusV2' => [
            ['mid', 'Merchant ID', '', 'MID used for the original transaction', true],
            ['tid', 'Terminal ID', '', 'TID used for the original transaction', true],
            ['tran_type', 'Transaction type', '1', 'Transaction type used originally', true],
            ['bill_no', 'Bill number', '', 'Original bill number', true],
            ['erp_tran_id', 'ERP transaction ID', '', 'Original transaction reference', true],
        ],
        'CallbackCheckStatusV2' => [
            ['mid', 'Merchant ID', '', 'MID used for the original transaction', true],
            ['tid', 'Terminal ID', '', 'TID used for the original transaction', true],
            ['tran_type', 'Transaction type', '1', 'Transaction type used originally', true],
            ['erp_tran_id', 'ERP transaction ID', '', 'Original transaction reference', true],
            ['bill_no', 'Bill number', '', 'Original bill number', true],
        ],
        'CancelV2' => [
            ['mid', 'Merchant ID', '', 'MID used for the transaction', true],
            ['tid', 'Terminal ID', '', 'TID used for the transaction', true],
            ['tran_type', 'Transaction type', '1', 'Transaction type to cancel', true],
            ['bill_no', 'Bill number', '', 'Bill or invoice number', true],
            ['erp_tran_id', 'ERP transaction ID', '', 'Transaction reference to cancel', true],
        ],
    ];

    public static function names(): array
    {
        return array_keys(self::APIS);
    }

    public static function info(string $apiName): ?array
    {
        return self::APIS[$apiName] ?? null;
    }
}
