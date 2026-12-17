<?php

declare(strict_types=1);

namespace PayC;

// Generado por generate.mjs a partir de los contratos de PayC.
final class PayCPst extends Client
{
    /**
     * Crear el link de pago
     * @param array{amount: int, buy_order: int, session_id: string, returnUrl: string, metodo_pago?: string, colegium_id?: string, commerce_code?: string, comision_pagador?: int, iva_pagador?: int, comision_cliente?: int, iva_cliente?: int, monto_dispersion?: int, rut?: string, telefono?: string, email?: string, nombre?: string} $params
     * @throws PayCException
     */
    public function generarLink(array $params): array
    {
        return $this->request(
            '{"id":"generarLink","perfil":"pst","path":"/api/generarLink","verb":"POST","json":false,"statuses":[200],"fields":{"amount":{"type":"integer","minimum":1},"buy_order":{"type":"integer","maximum":99999999999},"session_id":{"type":"string"},"returnUrl":{"type":"string","format":"uri"},"metodo_pago":{"type":"string"},"colegium_id":{"type":"string"},"commerce_code":{"type":"string"},"comision_pagador":{"type":"integer"},"iva_pagador":{"type":"integer"},"comision_cliente":{"type":"integer"},"iva_cliente":{"type":"integer"},"monto_dispersion":{"type":"integer"},"rut":{"type":"string"},"telefono":{"type":"string"},"email":{"type":"string","format":"email","maxLength":100},"nombre":{"type":"string","maxLength":255}},"required":["amount","buy_order","session_id","returnUrl"]}',
            $params
        );
    }

    /**
     * Confirmar el estado de un pago
     * @param array{uuid: string} $params
     * @throws PayCException
     */
    public function obtenerEstado(array $params, bool $esperar = false): array
    {
        return $this->request(
            '{"id":"obtenerEstado","perfil":"pst","path":"/api/v3/obtenerEstado","verb":"POST","json":false,"statuses":[200],"fields":{"uuid":{"type":"string"}},"required":["uuid"]}',
            $params,
            $esperar
        );
    }

    /**
     * Anular un pago directamente en el banco
     * @param array{uuid: string, amount: int} $params
     * @throws PayCException
     */
    public function anularDirecto(array $params): array
    {
        return $this->request(
            '{"id":"anularDirecto","perfil":"pst","path":"/api/v3/anular","verb":"POST","json":false,"statuses":[200,202],"fields":{"uuid":{"type":"string"},"amount":{"type":"integer","minimum":1}},"required":["uuid","amount"]}',
            $params
        );
    }

    /**
     * Consultar el estado de una anulación
     * @param array{anulacion_id: int} $params
     * @throws PayCException
     */
    public function estadoAnulacionDirecta(array $params): array
    {
        return $this->request(
            '{"id":"estadoAnulacionDirecta","perfil":"pst","path":"/api/v3/estadoAnulacion","verb":"POST","json":false,"statuses":[200],"fields":{"anulacion_id":{"type":"integer"}},"required":["anulacion_id"]}',
            $params
        );
    }

    /**
     * Crear una inscripción de tarjeta
     * @param array{referencia: string, detalle?: string, email?: string, url_retorno?: string, colegium_id?: string, commerce_code?: string} $params
     * @throws PayCException
     */
    public function inscribirTarjeta(array $params): array
    {
        return $this->request(
            '{"id":"inscribirTarjeta","perfil":"pst","path":"/api/v3/inscribirTarjeta","verb":"POST","json":false,"statuses":[200,201],"fields":{"referencia":{"type":"string","pattern":"^[A-Za-z0-9._-]{1,64}$"},"detalle":{"type":"string","maxLength":255},"email":{"type":"string","format":"email"},"url_retorno":{"type":"string","format":"uri","maxLength":512},"colegium_id":{"type":"string"},"commerce_code":{"type":"string"}},"required":["referencia"]}',
            $params
        );
    }

    /**
     * Consultar una inscripción
     * @param array{uuid: string} $params
     * @throws PayCException
     */
    public function obtenerInscripcion(array $params): array
    {
        return $this->request(
            '{"id":"obtenerInscripcion","perfil":"pst","path":"/api/v3/obtenerInscripcion","verb":"POST","json":false,"statuses":[200],"fields":{"uuid":{"type":"string"}},"required":["uuid"]}',
            $params
        );
    }

    /**
     * Cobrar con una tarjeta inscrita
     * @param array{uuid: string, orden_compra: int|string, monto: int} $params
     * @throws PayCException
     */
    public function cobrarInscripcion(array $params): array
    {
        return $this->request(
            '{"id":"cobrarInscripcion","perfil":"pst","path":"/api/v3/cobrarInscripcion","verb":"POST","json":false,"statuses":[200,201,202],"fields":{"uuid":{"type":"string"},"orden_compra":{"type":"integer","minimum":1,"maximum":1000000000000000000},"monto":{"type":"integer","minimum":1,"maximum":999999999}},"required":["uuid","orden_compra","monto"]}',
            $params
        );
    }

    /**
     * Consultar un cobro recurrente
     * @param array{uuid: string, orden_compra: int|string} $params
     * @throws PayCException
     */
    public function obtenerCobro(array $params): array
    {
        return $this->request(
            '{"id":"obtenerCobro","perfil":"pst","path":"/api/v3/obtenerCobro","verb":"POST","json":false,"statuses":[200,202],"fields":{"uuid":{"type":"string"},"orden_compra":{"type":"integer"}},"required":["uuid","orden_compra"]}',
            $params
        );
    }

    /**
     * Eliminar una inscripción
     * @param array{uuid: string} $params
     * @throws PayCException
     */
    public function eliminarInscripcion(array $params): array
    {
        return $this->request(
            '{"id":"eliminarInscripcion","perfil":"pst","path":"/api/v3/eliminarInscripcion","verb":"POST","json":false,"statuses":[200],"fields":{"uuid":{"type":"string"}},"required":["uuid"]}',
            $params
        );
    }

    /**
     * Registrar un pago EPAC
     * @param array{colegium_id?: string, commerce_code?: string, referencia: string, monto: int, fecha_cargo: string, orden_compra?: int|string, nombre?: string, email?: string, 'cargo[codigo_banco]'?: string, 'cargo[cuenta]'?: string, 'cargo[numero_convenio]'?: string, 'cargo[numero_servicio]'?: string} $params
     * @throws PayCException
     */
    public function registrarPagoEpac(array $params): array
    {
        return $this->request(
            '{"id":"registrarPagoEpac","perfil":"pst","path":"/api/v3/registrarPagoEpac","verb":"POST","json":false,"statuses":[200,201],"fields":{"colegium_id":{"type":"string"},"commerce_code":{"type":"string"},"referencia":{"type":"string","pattern":"^[A-Za-z0-9._-]{1,64}$"},"monto":{"type":"integer","minimum":1,"maximum":999999999},"fecha_cargo":{"type":"string","format":"date"},"orden_compra":{"type":"integer","minimum":1,"maximum":1000000000000000000},"nombre":{"type":"string","maxLength":255},"email":{"type":"string","format":"email"},"cargo[codigo_banco]":{"type":"string","maxLength":10},"cargo[cuenta]":{"type":"string","pattern":"^[0-9]{1,30}$"},"cargo[numero_convenio]":{"type":"string","maxLength":30},"cargo[numero_servicio]":{"type":"string","maxLength":30}},"required":["referencia","monto","fecha_cargo"]}',
            $params
        );
    }

    /**
     * Consultar un pago EPAC
     * @param array{pago_id?: int, referencia?: string, colegium_id?: string, commerce_code?: string} $params
     * @throws PayCException
     */
    public function obtenerPagoEpac(array $params): array
    {
        return $this->request(
            '{"id":"obtenerPagoEpac","perfil":"pst","path":"/api/v3/obtenerPagoEpac","verb":"POST","json":false,"statuses":[200],"fields":{"pago_id":{"type":"integer","minimum":1},"referencia":{"type":"string"},"colegium_id":{"type":"string"},"commerce_code":{"type":"string"}},"required":[]}',
            $params
        );
    }
}
