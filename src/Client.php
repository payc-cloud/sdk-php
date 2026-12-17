<?php

declare(strict_types=1);

namespace PayC;

abstract class Client
{
    /** @param null|\Closure(string, string, array, ?string, int): array{int,string} $transport */
    final public function __construct(
        #[\SensitiveParameter] private readonly string $token,
        private readonly int $timeoutMs = 15000,
        private readonly ?\Closure $transport = null,
    ) {
        if (!preg_match('/^[!-~]+$/D', $token) || $timeoutMs < 1) {
            throw new PayCException('VALIDACION', 'Token o timeout inválido.');
        }
    }

    final public function __debugInfo(): array
    {
        return ['timeoutMs' => $this->timeoutMs];
    }

    final protected function request(string $schema, #[\SensitiveParameter] array $params, bool $esperar = false): array
    {
        $op = json_decode($schema, true, flags: JSON_THROW_ON_ERROR);
        self::validate($op, $params);
        $path = $op['path'];
        $headers = ['Authorization: Bearer ' . $this->token, 'Accept: application/json'];
        $body = null;
        if ($op['verb'] === 'GET') {
            foreach ($params as $key => $value) {
                $path = str_replace('{' . $key . '}', rawurlencode((string) $value), $path);
            }
        } elseif ($op['json']) {
            $headers[] = 'Content-Type: application/json';
            $body = json_encode($params, JSON_THROW_ON_ERROR);
        } else {
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            $body = http_build_query($params, '', '&');
        }

        $send = $this->transport ?? self::send(...);
        $deadline = hrtime(true) + $this->timeoutMs * 1000000;
        for ($attempt = 0; ; ++$attempt) {
            $remaining = (int) ceil(($deadline - hrtime(true)) / 1000000);
            if ($remaining < 1) {
                throw new PayCException('ESPERA', 'Se agotó la espera.');
            }
            try {
                [$status, $raw] = $send($op['verb'], 'https://app.cpagos.cl' . $path, $headers, $body, $remaining);
            } catch (\Throwable) {
                throw new PayCException('TRANSPORTE', 'No se pudo completar la solicitud.');
            }
            $result = self::decode($op, $status, $raw);
            if (!$esperar || ($result['data']['estado'] ?? null) !== 'PENDING') {
                return $result;
            }
            $delay = [2, 5, 10][$attempt] ?? 30;
            $pause = min($delay * 1000000, (int) ceil(($deadline - hrtime(true)) / 1000));
            if ($pause > 0) {
                usleep($pause);
            }
        }
    }

    private static function send(string $method, string $url, #[\SensitiveParameter] array $headers, #[\SensitiveParameter] ?string $body, int $timeout): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT_MS => $timeout,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }
        $raw = curl_exec($ch);
        if ($raw === false) {
            throw new \RuntimeException();
        }
        return [curl_getinfo($ch, CURLINFO_RESPONSE_CODE), $raw];
    }

    private static function validate(array $op, array $params): void
    {
        foreach ($op['required'] as $key) {
            if (!isset($params[$key])) {
                throw new PayCException('VALIDACION', 'Falta ' . $key);
            }
        }
        foreach ($params as $key => $value) {
            $field = $op['fields'][$key] ?? null;
            if (!$field) {
                throw new PayCException('VALIDACION', 'Parámetro desconocido.');
            }
            if ($key === 'orden_compra') {
                $ok = (is_int($value) || is_string($value)) && preg_match('/^[1-9][0-9]{0,17}$/D', (string) $value);
            } elseif ($field['type'] === 'integer') {
                $ok = is_int($value) && $value >= ($field['minimum'] ?? 0) && $value <= ($field['maximum'] ?? PHP_INT_MAX);
            } else {
                $ok = is_string($value) && trim($value) !== '' && preg_match('//u', $value)
                    && (!isset($field['maxLength']) || preg_match_all('/./us', $value) <= $field['maxLength'])
                    && (!isset($field['pattern']) || preg_match('~' . $field['pattern'] . '~D', $value))
                    && match ($field['format'] ?? '') {
                        'email' => filter_var($value, FILTER_VALIDATE_EMAIL) !== false,
                        'uri' => filter_var($value, FILTER_VALIDATE_URL) && in_array(parse_url($value, PHP_URL_SCHEME), ['https', 'http'], true),
                        'date' => preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $value)
                            && checkdate((int) substr($value, 5, 2), (int) substr($value, 8), (int) substr($value, 0, 4)),
                        default => true,
                    };
            }
            if (!$ok) {
                throw new PayCException('VALIDACION', 'Valor inválido para ' . $key);
            }
        }
        $one = static function (string $a, string $b) use ($params): void {
            if (isset($params[$a]) === isset($params[$b])) {
                throw new PayCException('VALIDACION', "Indicá exactamente uno de $a o $b.");
            }
        };
        if ($op['id'] === 'estadoSolicitudAnulacion') {
            $one('uuid', 'solicitud_id');
        }
        if ($op['id'] === 'obtenerPagoEpac') {
            $one('pago_id', 'referencia');
        }
        if ($op['perfil'] === 'pst' && isset($op['fields']['colegium_id']) && !isset($params['pago_id'])) {
            $one('colegium_id', 'commerce_code');
        }
    }

    private static function decode(array $op, int $status, #[\SensitiveParameter] string $raw): array
    {
        $result = json_decode($raw, true, flags: JSON_BIGINT_AS_STRING);
        $error = $result['error'] ?? null;
        $data = $result['data'] ?? null;
        if (in_array($status, [401, 403], true) || (is_string($error) && preg_match('/token|acceso no autorizado/i', $error))) {
            throw new PayCException('AUTENTICACION', 'Credencial inválida o sin acceso.', $status);
        }
        if ($status >= 400 || $error !== null) {
            throw new PayCException('API', $error === 'Orden pagada' ? $error : 'PayC rechazó la operación.', $status, is_array($data) ? $data : null);
        }
        $valid = match ($op['id']) {
            'generarLink' => (isset($result['uuid'], $result['redirect']) && in_array($result['status'] ?? '', ['Created', 'Existent'], true))
                || ($op['perfil'] === 'pst' && isset($result['message'], $data['url'], $data['uuid'], $data['token'])),
            'listarPagos', 'listarAnulaciones' => is_array($result['pagos'] ?? null),
            'obtenerPago', 'obtenerAnulacion' => is_array($result['pago'] ?? null),
            'listarAbonos' => is_array($result['abonos'] ?? null),
            'obtenerAbono' => is_array($result['abono'] ?? null),
            'actualizarDatosPago' => isset($data['uuid'], $data['nombre']),
            'obtenerPagoEpac', 'registrarPagoEpac' => isset($data['pago_id']),
            'solicitarAnulacion', 'estadoSolicitudAnulacion' => isset($data['solicitud_id'], $data['estado']),
            'anularDirecto', 'estadoAnulacionDirecta' => isset($data['anulacion_id'], $data['estado']),
            default => is_string($data['estado'] ?? null),
        };
        if (!$valid || !in_array($status, $op['statuses'], true)) {
            throw new PayCException('PROTOCOLO', 'Respuesta inesperada de PayC.', $status);
        }
        return $result;
    }
}
