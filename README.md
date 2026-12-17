# SDK PHP de PayC

Cliente para servidores con PHP 8.2 o superior, Composer y ext-curl. Funciona sin CodeIgniter ni Node.js.

## Instalación

```sh
composer require payc/sdk
```

## Crear y confirmar un pago

```php
<?php
require __DIR__ . '/vendor/autoload.php';

use PayC\PayC;
use PayC\PayCException;

$payc = new PayC((string) getenv('PAYC_APP_TOKEN'), timeoutMs: 60000);
try {
    $link = $payc->generarLink([
        'amount' => 15000,
        'buy_order' => 10045,
        'session_id' => '10045-a',
        'returnUrl' => 'https://tienda.example/retorno',
    ]);
    // Guardá $link['uuid'] junto a la orden y redirigí a $link['redirect'].
} catch (PayCException $e) {
    // Registrar solo tipo y estado HTTP, sin el token ni los datos del pagador.
    error_log($e->tipo . ' HTTP ' . $e->status);
    throw $e;
}
```

Al recibir el retorno, recuperar el UUID guardado en el servidor:

```php
$resultado = $payc->obtenerEstado(['uuid' => $uuid], esperar: true);
if ($resultado['data']['estado'] === 'AUTHORIZED') {
    // Verificar monto y orden, y entregar una única vez.
}
```

Se consulta una vez por defecto. Con `esperar: true` se repite solo en PENDING tras 2, 5, 10 y luego cada 30 segundos dentro del timeout total (15 segundos por defecto). Las escrituras nunca se repiten automáticamente. Para recuperar un link tras un timeout, conservar buy_order y session_id. Tras rechazo, cambiar session_id.

## Operaciones

Los métodos se llaman igual que los operationId de los contratos de [comercio](https://app.cpagos.cl/docs/api/v3) e [integradores PST](https://app.cpagos.cl/docs/integradores). Usan arrays asociativos con los nombres de campo de la API. Consultá las firmas en [PayC](src/PayC.php) y [PayCPst](src/PayCPst.php).

- Comercio admite `listarPagos`, `obtenerPago`, `actualizarDatosPago`, `listarAnulaciones`, `obtenerAnulacion`, `listarAbonos` y `obtenerAbono`. Para anular, usar `solicitarAnulacion` y `estadoSolicitudAnulacion` con solicitud_id o uuid. Ante HTTP 409 consultar la solicitud existente en `$e->data`.
- Para PST crear `new \PayC\PayCPst(...)` desde el espacio de nombres global con el token de integrador. Identificar el colegio con colegium_id o commerce_code cuando aplique. Servicios requiere commerce_code y devuelve data.url, data.token y data.uuid.
- **El token determina el efecto de una anulación.** Verificarlo antes de operar. Con token PST, incluso en el cliente de comercio, se puede anular directamente en el banco. PST usa `anularDirecto` y `estadoAnulacionDirecta` con anulacion_id. Ante EN_REVISION consultar sin reenviar.
- Ambos perfiles admiten `inscribirTarjeta`, `obtenerInscripcion`, `eliminarInscripcion`, `cobrarInscripcion` y `obtenerCobro`. Ante IN_REVIEW consultar con el mismo uuid y orden_compra. Para EPAC usar `registrarPagoEpac` y `obtenerPagoEpac`, conservando referencia en los reintentos.

## Mantenimiento

Las pruebas inyectan un transporte simulado sin conexión a PayC. Verificar el modo staging del comercio antes de probar contra el servidor. El host es compartido con producción.

Para ejecutar las pruebas desde la raíz del repositorio:

```sh
composer install
composer test
```

## Licencia

[MIT](LICENSE) © 2026 PayC.
