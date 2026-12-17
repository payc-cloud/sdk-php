<?php

declare(strict_types=1);

use PayC\PayC;
use PayC\PayCPst;
use PayC\PayCException;

require __DIR__ . '/../vendor/autoload.php';

function check(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

function expectError(string $type, Closure $run): PayCException
{
    try {
        $run();
    } catch (PayCException $e) {
        check($e->tipo === $type, 'Error inesperado ' . $e->tipo);
        return $e;
    }
    throw new RuntimeException('Se esperaba ' . $type);
}

$requests = [];
$transport = static function (...$args) use (&$requests, &$response): array {
    $requests[] = $args;
    return $response;
};
$uuid = ['uuid' => 'abc'];
$link = ['buy_order' => 123, 'amount' => 500, 'session_id' => 'a+b c', 'returnUrl' => 'https://example.com/retorno'];
$order = $uuid + ['orden_compra' => '999999999999999999'];
$ref = ['referencia' => 'r-1'];
$epac = $ref + ['monto' => 1000, 'fecha_cargo' => '2026-10-01', 'cargo[cuenta]' => '00123'];
$school = ['colegium_id' => '001'];
$state = ['data' => ['estado' => 'AUTHORIZED'], 'error' => null];
$review = ['data' => ['estado' => 'IN_REVIEW'], 'error' => null];
$refund = ['data' => ['estado' => 'PENDIENTE', 'solicitud_id' => 1], 'error' => null];
$direct = ['data' => ['estado' => 'EN_REVISION', 'anulacion_id' => 2], 'error' => null];
$enrolled = ['data' => ['estado' => 'ACTIVA'], 'error' => null];
$paid = ['data' => ['pago_id' => 10], 'error' => null];
$merchant = new PayC('demo', 1000, $transport);
$pst = new PayCPst('demo', 1000, $transport);
foreach ([$merchant, $pst] as $client) {
    $selector = $client === $pst ? $school : [];
    $cases = [
        'generarLink' => ['generarLink', $link + $selector, 200, $uuid + ['status' => 'Existent', 'redirect' => 'https://example.com']],
        'obtenerEstado' => ['v3/obtenerEstado', $uuid, 200, $state],
        'inscribirTarjeta' => ['v3/inscribirTarjeta', $ref + $selector, 201, $enrolled],
        'obtenerInscripcion' => ['v3/obtenerInscripcion', $uuid, 200, $enrolled],
        'eliminarInscripcion' => ['v3/eliminarInscripcion', $uuid, 200, ['data' => ['estado' => 'ELIMINADA']]],
        'cobrarInscripcion' => ['v3/cobrarInscripcion', $order + ['monto' => 500], 202, $review],
        'obtenerCobro' => ['v3/obtenerCobro', $order, 200, $state],
        'registrarPagoEpac' => ['v3/registrarPagoEpac', $epac + $selector, 201, $paid],
        'obtenerPagoEpac' => ['v3/obtenerPagoEpac', $ref + $selector, 200, $paid],
    ] + ($client === $pst ? [
        'anularDirecto' => ['v3/anular', $uuid + ['amount' => 200], 202, $direct],
        'estadoAnulacionDirecta' => ['v3/estadoAnulacion', ['anulacion_id' => 2], 200, $direct],
    ] : [
        'solicitarAnulacion' => ['v3/anular', $uuid + ['amount' => 200], 202, $refund],
        'estadoSolicitudAnulacion' => ['v3/estadoAnulacion', ['solicitud_id' => 1], 200, $refund],
        'actualizarDatosPago' => ['actualizarDatosPago', $uuid + ['nombre' => 'María'], 200, ['data' => $uuid + ['nombre' => 'María']]],
        'listarPagos' => ['pagos/2', ['page' => 2], 200, ['pagos' => []]],
        'obtenerPago' => ['pago/123', ['buy_order' => 123], 200, ['pago' => []]],
        'listarAnulaciones' => ['anulaciones/1', ['page' => 1], 200, ['pagos' => []]],
        'obtenerAnulacion' => ['anulacion/123', ['buy_order' => 123], 200, ['pago' => []]],
        'listarAbonos' => ['abonos', [], 200, ['abonos' => []]],
        'obtenerAbono' => ['abono/2026-12-01', ['fecha' => '2026-12-01'], 200, ['abono' => []]],
    ]);
    foreach ($cases as $method => [$path, $input, $status, $result]) {
        $response = [$status, json_encode($result)];
        check($client->$method($input) === $result, $method);
        [$verb, $url, $headers, $body] = end($requests);
        check($url === 'https://app.cpagos.cl/api/' . $path, $path);
        check(in_array('Authorization: Bearer demo', $headers, true), 'Bearer');
        if (str_starts_with($method, 'listar') || isset($input['buy_order']) && $method !== 'generarLink' || $method === 'obtenerAbono') {
            check($verb === 'GET' && $body === null, $method);
        } elseif ($method === 'actualizarDatosPago') {
            check($verb === 'POST' && json_decode($body, true) === $input, 'JSON');
        } else {
            check($verb === 'POST' && $body === http_build_query($input), $method);
        }
    }
}
check(count($requests) === 29, 'Cobertura');
expectError('VALIDACION', fn () => $merchant->generarLink(['amount' => 1.5] + $link));
expectError('VALIDACION', fn () => $merchant->obtenerAbono(['fecha' => '2026-02-30']));
expectError('VALIDACION', fn () => $pst->generarLink($link));
expectError('VALIDACION', fn () => $merchant->estadoSolicitudAnulacion([]));
check(count($requests) === 29, 'Solicitud inválida enviada');
$response = [200, '{"error":"Acceso no autorizado"}'];
expectError('AUTENTICACION', fn () => $merchant->generarLink($link));
$response = [409, json_encode(['error' => 'Pendiente'] + $refund)];
$e = expectError('API', fn () => $merchant->solicitarAnulacion($uuid + ['amount' => 100]));
check($e->status === 409 && $e->data['solicitud_id'] === 1, 'Conflicto');
$response = [200, 'invalid'];
expectError('PROTOCOLO', fn () => $merchant->obtenerEstado($uuid));
$response = [200, '{"data":{"estado":"PENDING"}}'];
expectError('ESPERA', fn () => (new PayC('demo', 25, $transport))->obtenerEstado($uuid, true));
echo "OK: 18 operaciones de comercio y 11 PST, validaciones, errores y espera.\n";
