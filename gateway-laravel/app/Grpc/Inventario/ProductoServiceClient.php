<?php

namespace App\Grpc\Inventario;

use Grpc\BaseStub;

class ProductoServiceClient extends BaseStub
{
    public function __construct($hostname, $opts, $channel = null)
    {
        parent::__construct($hostname, $opts, $channel);
    }

    public function Crear(\App\Grpc\Inventario\CrearProductoRequest $argument, $metadata = [], $options = [])
    {
        return $this->_simpleRequest('/inventario.ProductoService/Crear', $argument, ['\App\Grpc\Inventario\Producto', 'decode'], $metadata, $options);
    }

    public function ObtenerPorId(\App\Grpc\Inventario\ObtenerProductoRequest $argument, $metadata = [], $options = [])
    {
        return $this->_simpleRequest('/inventario.ProductoService/ObtenerPorId', $argument, ['\App\Grpc\Inventario\Producto', 'decode'], $metadata, $options);
    }

    public function ListarTodo(\App\Grpc\Inventario\ListarProductosRequest $argument, $metadata = [], $options = [])
    {
        return $this->_simpleRequest('/inventario.ProductoService/ListarTodo', $argument, ['\App\Grpc\Inventario\ListarProductosResponse', 'decode'], $metadata, $options);
    }

    public function Actualizar(\App\Grpc\Inventario\ActualizarProductoRequest $argument, $metadata = [], $options = [])
    {
        return $this->_simpleRequest('/inventario.ProductoService/Actualizar', $argument, ['\App\Grpc\Inventario\Producto', 'decode'], $metadata, $options);
    }

    public function Eliminar(\App\Grpc\Inventario\EliminarProductoRequest $argument, $metadata = [], $options = [])
    {
        return $this->_simpleRequest('/inventario.ProductoService/Eliminar', $argument, ['\App\Grpc\Inventario\EliminarProductoResponse', 'decode'], $metadata, $options);
    }
}