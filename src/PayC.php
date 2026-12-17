<?php

declare(strict_types=1);

namespace PayC;

// Generado por generate.mjs a partir de los contratos de PayC.
final class PayC extends Client
{
    /**
     * Crear el link de pago
     * @param array{amount: int, buy_order: int, session_id: string, returnUrl: string, metodo_pago?: string, commerce_code?: string, comision_pagador?: int, iva_pagador?: int, comision_cliente?: int, iva_cliente?: int, monto_dispersion?: int, rut?: string, telefono?: string, email?: string, nombre?: string} $params
     * @throws PayCException
     */
    public function generarLink(array $params): array
    {
        return $this->request(
            '{"id":"generarLink","perfil":"comercio","path":"/api/generarLink","verb":"POST","json":false,"statuses":[200],"fields":{"amount":{"type":"integer","minimum":1},"buy_order":{"type":"integer","maximum":99999999999},"session_id":{"type":"string"},"returnUrl":{"type":"string","format":"uri"},"metodo_pago":{"type":"string"},"commerce_code":{"type":"string"},"comision_pagador":{"type":"integer"},"iva_pagador":{"type":"integer"},"comision_cliente":{"type":"integer"},"iva_cliente":{"type":"integer"},"monto_dispersion":{"type":"integer"},"rut":{"type":"string"},"telefono":{"type":"string"},"email":{"type":"string","format":"email","maxLength":100},"nombre":{"type":"string","maxLength":255}},"required":["amount","buy_order","session_id","returnUrl"]}',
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
            '{"id":"obtenerEstado","perfil":"comercio","path":"/api/v3/obtenerEstado","verb":"POST","json":false,"statuses":[200],"fields":{"uuid":{"type":"string"}},"required":["uuid"]}',
            $params,
            $esperar
        );
    }

    /**
     * Solicitar la anulación de un pago
     * @param array{uuid: string, amount: int, motivo?: string} $params
     * @throws PayCException
     */
    public function solicitarAnulacion(array $params): array
    {
        return $this->request(
            '{"id":"solicitarAnulacion","perfil":"comercio","path":"/api/v3/anular","verb":"POST","json":false,"statuses":[202],"fields":{"uuid":{"type":"string"},"amount":{"type":"integer","minimum":1},"motivo":{"type":"string","maxLength":255}},"required":["uuid","amount"]}',
            $params
        );
    }

    /**
     * Consultar el estado de una solicitud de anulación
     * @param array{solicitud_id?: int, uuid?: string} $params
     * @throws PayCException
     */
    public function estadoSolicitudAnulacion(array $params): array
    {
        return $this->request(
            '{"id":"estadoSolicitudAnulacion","perfil":"comercio","path":"/api/v3/estadoAnulacion","verb":"POST","json":false,"statuses":[200],"fields":{"solicitud_id":{"type":"integer"},"uuid":{"type":"string"}},"required":[]}',
            $params
        );
    }

    /**
     * Crear una inscripción de tarjeta
     * @param array{referencia: string, detalle?: string, email?: string, url_retorno?: string} $params
     * @throws PayCException
     */
    public function inscribirTarjeta(array $params): array
    {
        return $this->request(
            '{"id":"inscribirTarjeta","perfil":"comercio","path":"/api/v3/inscribirTarjeta","verb":"POST","json":false,"statuses":[200,201],"fields":{"referencia":{"type":"string","pattern":"^[A-Za-z0-9._-]{1,64}$"},"detalle":{"type":"string","maxLength":255},"email":{"type":"string","format":"email"},"url_retorno":{"type":"string","format":"uri","maxLength":512}},"required":["referencia"]}',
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
            '{"id":"obtenerInscripcion","perfil":"comercio","path":"/api/v3/obtenerInscripcion","verb":"POST","json":false,"statuses":[200],"fields":{"uuid":{"type":"string"}},"required":["uuid"]}',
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
            '{"id":"cobrarInscripcion","perfil":"comercio","path":"/api/v3/cobrarInscripcion","verb":"POST","json":false,"statuses":[200,201,202],"fields":{"uuid":{"type":"string"},"orden_compra":{"type":"integer","minimum":1,"maximum":1000000000000000000},"monto":{"type":"integer","minimum":1,"maximum":999999999}},"required":["uuid","orden_compra","monto"]}',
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
            '{"id":"obtenerCobro","perfil":"comercio","path":"/api/v3/obtenerCobro","verb":"POST","json":false,"statuses":[200,202],"fields":{"uuid":{"type":"string"},"orden_compra":{"type":"integer"}},"required":["uuid","orden_compra"]}',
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
            '{"id":"eliminarInscripcion","perfil":"comercio","path":"/api/v3/eliminarInscripcion","verb":"POST","json":false,"statuses":[200],"fields":{"uuid":{"type":"string"}},"required":["uuid"]}',
            $params
        );
    }

    /**
     * Actualizar nombre y email del tarjetahabiente
     * @param array{uuid: string, nombre: string, email?: string} $params
     * @throws PayCException
     */
    public function actualizarDatosPago(array $params): array
    {
        return $this->request(
            '{"id":"actualizarDatosPago","perfil":"comercio","path":"/api/actualizarDatosPago","verb":"POST","json":true,"statuses":[200],"fields":{"uuid":{"type":"string"},"nombre":{"type":"string"},"email":{"type":"string","format":"email"}},"required":["uuid","nombre"]}',
            $params
        );
    }

    /**
     * Pagos del comercio, paginados de a 15
     * @param array{page: int} $params
     * @throws PayCException
     */
    public function listarPagos(array $params): array
    {
        return $this->request(
            '{"id":"listarPagos","perfil":"comercio","path":"/api/pagos/{page}","verb":"GET","json":false,"statuses":[200],"fields":{"page":{"type":"integer","minimum":1}},"required":["page"]}',
            $params
        );
    }

    /**
     * Un pago por número de orden
     * @param array{buy_order: int} $params
     * @throws PayCException
     */
    public function obtenerPago(array $params): array
    {
        return $this->request(
            '{"id":"obtenerPago","perfil":"comercio","path":"/api/pago/{buy_order}","verb":"GET","json":false,"statuses":[200],"fields":{"buy_order":{"type":"integer"}},"required":["buy_order"]}',
            $params
        );
    }

    /**
     * Anulaciones (movimientos con monto negativo), paginadas de a 15
     * @param array{page: int} $params
     * @throws PayCException
     */
    public function listarAnulaciones(array $params): array
    {
        return $this->request(
            '{"id":"listarAnulaciones","perfil":"comercio","path":"/api/anulaciones/{page}","verb":"GET","json":false,"statuses":[200],"fields":{"page":{"type":"integer","minimum":1}},"required":["page"]}',
            $params
        );
    }

    /**
     * Una anulación por número de orden
     * @param array{buy_order: int} $params
     * @throws PayCException
     */
    public function obtenerAnulacion(array $params): array
    {
        return $this->request(
            '{"id":"obtenerAnulacion","perfil":"comercio","path":"/api/anulacion/{buy_order}","verb":"GET","json":false,"statuses":[200],"fields":{"buy_order":{"type":"integer"}},"required":["buy_order"]}',
            $params
        );
    }

    /**
     * Dispersiones (depósitos) hacia tu cuenta bancaria
     * @param array{} $params
     * @throws PayCException
     */
    public function listarAbonos(array $params = []): array
    {
        return $this->request(
            '{"id":"listarAbonos","perfil":"comercio","path":"/api/abonos","verb":"GET","json":false,"statuses":[200],"fields":{},"required":[]}',
            $params
        );
    }

    /**
     * Dispersión de una fecha
     * @param array{fecha: string} $params
     * @throws PayCException
     */
    public function obtenerAbono(array $params): array
    {
        return $this->request(
            '{"id":"obtenerAbono","perfil":"comercio","path":"/api/abono/{fecha}","verb":"GET","json":false,"statuses":[200],"fields":{"fecha":{"type":"string","format":"date"}},"required":["fecha"]}',
            $params
        );
    }

    /**
     * Registrar un pago EPAC
     * @param array{referencia: string, monto: int, fecha_cargo: string, orden_compra?: int|string, nombre?: string, email?: string, 'cargo[codigo_banco]'?: string, 'cargo[cuenta]'?: string, 'cargo[numero_convenio]'?: string, 'cargo[numero_servicio]'?: string} $params
     * @throws PayCException
     */
    public function registrarPagoEpac(array $params): array
    {
        return $this->request(
            '{"id":"registrarPagoEpac","perfil":"comercio","path":"/api/v3/registrarPagoEpac","verb":"POST","json":false,"statuses":[200,201],"fields":{"referencia":{"type":"string","pattern":"^[A-Za-z0-9._-]{1,64}$"},"monto":{"type":"integer","minimum":1,"maximum":999999999},"fecha_cargo":{"type":"string","format":"date"},"orden_compra":{"type":"integer","minimum":1,"maximum":1000000000000000000},"nombre":{"type":"string","maxLength":255},"email":{"type":"string","format":"email"},"cargo[codigo_banco]":{"type":"string","maxLength":10},"cargo[cuenta]":{"type":"string","pattern":"^[0-9]{1,30}$"},"cargo[numero_convenio]":{"type":"string","maxLength":30},"cargo[numero_servicio]":{"type":"string","maxLength":30}},"required":["referencia","monto","fecha_cargo"]}',
            $params
        );
    }

    /**
     * Consultar un pago EPAC
     * @param array{pago_id?: int, referencia?: string} $params
     * @throws PayCException
     */
    public function obtenerPagoEpac(array $params): array
    {
        return $this->request(
            '{"id":"obtenerPagoEpac","perfil":"comercio","path":"/api/v3/obtenerPagoEpac","verb":"POST","json":false,"statuses":[200],"fields":{"pago_id":{"type":"integer","minimum":1},"referencia":{"type":"string"}},"required":[]}',
            $params
        );
    }
}
