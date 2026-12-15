<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jatayu_auth
{
    protected $CI;
    protected $config;

    public function __construct()
    {
        $this->CI = &get_instance();

        $this->CI->config->load('jatayu', TRUE);
        $this->CI->load->library('session');
        $this->CI->load->model('Clinical_assessment_model');

        $this->config = $this->CI->config->item('jatayu');
    }

    protected function getDoctorConfig()
    {
        if (empty($this->config['enabled'])) {
            return FALSE;
        }

        // Check authenticated doctor session
        if (
            $this->CI->session->userdata('login_type') !== 'doctor' ||
            !$this->CI->session->userdata('validated')
        ) {
            return FALSE;
        }

        $doctorId = (int) $this->CI->session->userdata('id');

        if ($doctorId <= 0) {
            return FALSE;
        }

        $config = $this->CI->Clinical_assessment_model->getActiveConfig($doctorId);

        return !empty($config) ? $config : FALSE;
    }

    protected function configFingerprint(array $config)
    {
        return hash(
            'sha256',
            $config['id'] . '|' .
                $config['email'] . '|' .
                $config['password_encrypted']
        );
    }

    protected function isTokenExpiringSoon($token)
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return TRUE;
        }

        $base64 = strtr($parts[1], '-_', '+/');

        $base64 = str_pad(
            $base64,
            (int) (ceil(strlen($base64) / 4) * 4),
            '=',
            STR_PAD_RIGHT
        );

        $decoded = base64_decode($base64, TRUE);

        if ($decoded === FALSE) {
            return TRUE;
        }

        $payload = json_decode($decoded, TRUE);

        if (empty($payload['exp'])) {
            return TRUE;
        }

        return ((int) $payload['exp'] - time()) <= 300;
    }

    /*
    public function login($email = NULL)
    {
        if (empty($this->config['enabled'])) {
            return FALSE;
        }

        $email = strtolower(trim(
            $email ?: $this->config['email']
        ));

        $password = $this->config['password'];

        if (empty($email) || empty($password)) {
            return FALSE;
        }

        try {

            // Step 1: Authenticate
            try {

                $response = $this->authenticate(
                    $email,
                    $password
                );
            } catch (RuntimeException $e) {

                $alreadyLoggedIn =
                    (int) $e->getCode() === 401 &&
                    stripos(
                        $e->getMessage(),
                        'User is already logged in'
                    ) !== FALSE;

                if (
                    !$alreadyLoggedIn ||
                    empty($this->config['force_logout_on_conflict'])
                ) {
                    throw $e;
                }

                // Step 2: Logout existing Jatayu session
                log_message(
                    'debug',
                    'Jatayu: Existing session detected'
                );

                $this->forceLogout($email);

                // Step 3: Retry login only once
                $response = $this->authenticate(
                    $email,
                    $password
                );
            }

            if (
                empty($response['token']) ||
                empty($response['refreshtoken'])
            ) {
                throw new RuntimeException(
                    'Invalid Jatayu authentication response'
                );
            }

            $token = $response['token'];

            // Step 4: Generate session ID
            $sessionId = base64_encode(
                $email .
                    date('n-j-Y') .
                    date('g-i-s-A')
            );

            // Step 5: Register session
            $this->request(
                $this->config['helper_url'] . '/registerSession',
                'PUT',
                [
                    'session_id' => $sessionId
                ],
                $token
            );

            // Step 6: Store in HIIMS session
            $userData = [
                'email'        => $email,
                'token'        => $token,
                'refreshToken' => $response['refreshtoken'],
                'session_id'   => $sessionId,
                'timestamp'    => time() * 1000
            ];

            $this->CI->session->set_userdata(
                'jatayu_user_data',
                $userData
            );

            log_message(
                'debug',
                'Jatayu authentication successful'
            );

            return $userData;
        } catch (Throwable $e) {

            $this->CI->session->unset_userdata(
                'jatayu_user_data'
            );

            log_message(
                'error',
                'Jatayu authentication failed: ' .
                    $e->getMessage()
            );

            return FALSE;
        }
    } */

    public function login()
    {
        try {

            $doctorConfig = $this->getDoctorConfig();

            if (empty($doctorConfig)) {
                return FALSE;
            }

            $email = $doctorConfig['email'];

            $password = $this->CI->Clinical_assessment_model->decryptPassword($doctorConfig['password_encrypted']);

            if (empty($email) || $password === '') {
                return FALSE;
            }

            // Step 1: Authenticate
            try {

                $response = $this->authenticate(
                    $email,
                    $password
                );
            } catch (RuntimeException $e) {

                $alreadyLoggedIn =
                    (int) $e->getCode() === 401 &&
                    stripos(
                        $e->getMessage(),
                        'User is already logged in'
                    ) !== FALSE;

                if (
                    !$alreadyLoggedIn ||
                    empty($this->config['force_logout_on_conflict'])
                ) {
                    throw $e;
                }

                // Step 2: Logout existing Jatayu session
                customLogFile(['function' => 'jatayu_login()', 'error' => 'Jatayu: Existing session detected'], 'logs/jatayu-logs-');

                $this->forceLogout($email);

                // Step 3: Retry login only once
                $response = $this->authenticate(
                    $email,
                    $password
                );
            }

            if (
                empty($response['token']) ||
                empty($response['refreshtoken'])
            ) {
                throw new RuntimeException('Invalid Jatayu authentication response');
            }

            $token = $response['token'];

            // Step 4: Generate session ID
            $sessionId = base64_encode(
                $email .
                    date('n-j-Y') .
                    date('g-i-s-A')
            );

            // Step 5: Register session
            $this->request(
                $this->config['helper_url'] . '/registerSession',
                'PUT',
                [
                    'session_id' => $sessionId
                ],
                $token
            );

            // Step 6: Store in HIIMS session
            $userData = [
                'doctor_id'    => (int) $doctorConfig['doctor_id'],
                'config_hash'  => $this->configFingerprint($doctorConfig),
                'email'        => $email,
                'token'        => $token,
                'refreshToken' => $response['refreshtoken'],
                'session_id'   => $sessionId,
                'timestamp'    => time() * 1000
            ];

            $this->CI->session->set_userdata('jatayu_user_data', $userData);

            return $userData;
        } catch (Throwable $e) {

            $this->CI->session->unset_userdata('jatayu_user_data');

            customLogFile([
                'function'  => 'jatayu_login()',
                'doctor_id' => (int) $this->CI->session->userdata('id'),
                'code'      => $e->getCode(),
                'error'     => $e->getMessage()
            ], 'logs/jatayu-logs-');
            return FALSE;
        }
    }

    protected function authenticate($email, $password)
    {
        return $this->request(
            $this->config['auth_url'] . '/api/auth/login_wrapper',
            'POST',
            [
                'email' => $email,
                'pkd'   => $password
            ]
        );
    }

    protected function forceLogout($email)
    {
        if (empty($email)) {
            throw new RuntimeException(
                'Jatayu logout email is required'
            );
        }

        $this->request(
            $this->config['auth_url'] . '/logout',
            'POST',
            [
                'emailid' => $email
            ],
            NULL,
            'application/json'
        );

        $this->CI->session->unset_userdata(
            'jatayu_user_data'
        );

        return TRUE;
    }

    /*
    public function getSession()
    {
        $data = $this->CI->session->userdata(
            'jatayu_user_data'
        );

        if (empty($data['token'])) {
            return FALSE;
        }

        return $data;
    } */

    public function getSession()
    {
        $config = $this->getDoctorConfig();

        $data = $this->CI->session->userdata('jatayu_user_data');

        if (
            empty($config) ||
            empty($data['token']) ||
            (int) ($data['doctor_id'] ?? 0) !==
            (int) $config['doctor_id'] ||
            ($data['email'] ?? '') !== $config['email'] ||
            ($data['config_hash'] ?? '') !==
            $this->configFingerprint($config)
        ) {

            $this->CI->session->unset_userdata('jatayu_user_data');
            return FALSE;
        }

        return $data;
    }

    public function refresh()
    {
        $data = $this->getSession();

        if (empty($data['refreshToken'])) {
            return FALSE;
        }

        try {

            $response = $this->request(
                $this->config['auth_url'] . '/refreshtoken',
                'POST',
                [
                    'refreshtoken' => $data['refreshToken']
                ]
            );

            if (empty($response['id_token'])) {
                throw new RuntimeException(
                    'Unable to refresh Jatayu token'
                );
            }

            $data['token'] = $response['id_token'];

            if (!empty($response['refresh_token'])) {
                $data['refreshToken'] =
                    $response['refresh_token'];
            }

            $data['timestamp'] = time() * 1000;

            $this->CI->session->set_userdata(
                'jatayu_user_data',
                $data
            );

            return $data;
        } catch (Throwable $e) {

            customLogFile(['function' => 'jatayu_refresh()', 'error' => 'Jatayu refresh failed: ' . $e->getMessage()], 'logs/jatayu-logs-');

            $this->CI->session->unset_userdata('jatayu_user_data');
            return FALSE;
        }
    }

    /*
    public function getValidSession()
    {
        if (empty($this->config['enabled'])) {
            return FALSE;
        }

        $data = $this->getSession();

        if (!$data) {
            return $this->login();
        }

        $elapsed = (time() * 1000) -
            (int) $data['timestamp'];

        // Refresh after 45 minutes
        if ($elapsed >= (45 * 60 * 1000)) {
            return $this->refresh() ?: $this->login();
        }

        return $data;
    } */

    public function getValidSession()
    {
        $data = $this->getSession();

        if (!$data) {
            return $this->login();
        }

        // Refresh 5 minutes before actual token expiry
        if ($this->isTokenExpiringSoon($data['token'])) {

            return $this->refresh() ?: $this->login();
        }

        return $data;
    }

    public function logout()
    {
        try {

            $data = $this->CI->session->userdata('jatayu_user_data');

            $doctorId = (int) $this->CI->session->userdata('id');

            if (
                $doctorId > 0 &&
                $this->CI->session->userdata('login_type') === 'doctor' &&
                !empty($data['email']) &&
                (int) ($data['doctor_id'] ?? 0) === $doctorId
            ) {

                $this->forceLogout($data['email']);
            }

            return TRUE;

        } catch (Throwable $e) {

            customLogFile(['function' => 'jatayu_logout()', 'error' => 'Jatayu remote logout failed: ' . $e->getMessage()], 'logs/jatayu-logs-');

            return FALSE;

        } finally {

            $this->CI->session->unset_userdata(
                'jatayu_user_data'
            );
        }
    }

    protected function request(
        $url,
        $method,
        array $payload,
        $token = NULL,
        $contentType = 'application/json'
    ) {
        $headers = [
            'Accept: application/json',
            'Content-Type: ' . $contentType
        ];

        if (!empty($token)) {
            $headers[] = 'Authorization: Bearer ' . $token;
        }

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_POSTFIELDS     => json_encode(
                $payload,
                JSON_THROW_ON_ERROR
            ),
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => $this->config['timeout'],
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $response = curl_exec($ch);

        $httpCode = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $error = curl_error($ch);

        curl_close($ch);

        if ($response === FALSE) {

            throw new RuntimeException(
                'Jatayu API connection failed'
            );
        }

        if ($httpCode < 200 || $httpCode >= 300) {

            $errorData = json_decode($response, TRUE);

            // Handle double-encoded JSON
            if (is_string($errorData)) {

                $decoded = json_decode($errorData, TRUE);

                if (is_array($decoded)) {
                    $errorData = $decoded;
                }
            }

            $errorText = is_array($errorData)
                ? json_encode($errorData)
                : (is_string($errorData) ? $errorData : $response);

            // Identify known errors without logging sensitive responses
            if (stripos($errorText, 'User is already logged in') !== FALSE) {

                $message = 'User is already logged in.';
            } elseif (
                stripos($errorText, 'incorrect email id or password') !== FALSE
            ) {

                $message = 'Incorrect email id or password';
            } else {

                $message = 'Unexpected API error';
            }

            throw new RuntimeException(
                'Jatayu API: ' . parse_url($url, PHP_URL_PATH) .
                    ' | HTTP: ' . $httpCode .
                    ' | ' . $message,
                (int) $httpCode
            );
        }

        if (trim($response) === '') {
            return [];
        }

        $result = json_decode(
            $response,
            TRUE,
            512,
            JSON_THROW_ON_ERROR
        );

        // Vendor login API returns double-encoded JSON
        if (is_string($result)) {

            $result = json_decode(
                $result,
                TRUE,
                512,
                JSON_THROW_ON_ERROR
            );
        }

        return is_array($result) ? $result : [];
    }
}
