<?php

const BASE_URL = 'http://localhost:8000';

function check(bool $ok, string $label): void
{
    echo ($ok ? 'OK    ' : 'ECHEC ') . $label . PHP_EOL;
}

function request(string $method, string $path, array $data = [], string $cookie = ''): array
{
    $context = stream_context_create(['http' => [
        'method' => $method,
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n"
            . ($cookie !== '' ? "Cookie: $cookie\r\n" : ''),
        'content' => http_build_query($data),
        'follow_location' => 0,
        'ignore_errors' => true,
    ]]);

    $body = @file_get_contents(BASE_URL . $path, false, $context);

    if ($body === false) {
        exit("Serveur injoignable : lance 'php -S localhost:8000 -t public'." . PHP_EOL);
    }

    $headers = function_exists('http_get_last_response_headers')
        ? http_get_last_response_headers()
        : $http_response_header;

    $result = ['status' => 0, 'location' => '', 'cookie' => $cookie, 'body' => $body];

    foreach ($headers as $header) {
        if (preg_match('#^HTTP/\S+ (\d+)#', $header, $m)) {
            $result['status'] = (int) $m[1];
        } elseif (stripos($header, 'Location:') === 0) {
            $result['location'] = trim(substr($header, 9));
        } elseif (preg_match('/^Set-Cookie: (PHPSESSID=[^;]+)/i', $header, $m)) {
            $result['cookie'] = $m[1];
        }
    }

    return $result;
}

function csrf_from(string $html): string
{
    preg_match('/name="csrf_token" value="([^"]+)"/', $html, $m);

    return $m[1] ?? '';
}

function login_as(string $email, string $password): string
{
    $page = request('GET', '/login.php');
    $response = request('POST', '/login.php', [
        'csrf_token' => csrf_from($page['body']),
        'email' => $email,
        'password' => $password
    ], $page['cookie']);

    return $response['cookie'];
}
