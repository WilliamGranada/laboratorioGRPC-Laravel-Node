<?php

namespace App\GraphQL\Queries;

use App\Grpc\Inventario\ProductoServiceClient;
use App\Grpc\Inventario\ObtenerProductoRequest;
use App\Grpc\Inventario\ListarProductosRequest;
use Grpc\ChannelCredentials;

class ProductoResolver
{
    protected $client;

    public function __construct()
    {
        $this->client = new ProductoServiceClient('127.0.0.1:50051', [
            'credentials' => ChannelCredentials::createInsecure(),
        ]);
    }

    public function obtener($root, array $args)
    {
        $request = new ObtenerProductoRequest();
        $request->setId($args['id']);

        [$response, $status] = $this->client->ObtenerPorId($request)->wait();

        if ($status->code !== 0) {
            throw new \Exception("Error gRPC desde Node: " . $status->details);
        }

        return [
            'id'          => $this->normalizeUtf8($response->getId()),
            'nombre'      => $this->normalizeUtf8($response->getNombre()),
            'descripcion' => $this->normalizeUtf8($response->getDescripcion()),
            'precio'      => $response->getPrecio(),
        ];
    }

    public function listar($root, array $args)
    {
        $request = new ListarProductosRequest();
        [$response, $status] = $this->client->ListarTodo($request)->wait();

        if ($status->code !== 0) {
            throw new \Exception("Error gRPC desde Node: " . $status->details);
        }

        $resultados = [];
        foreach ($response->getProductos() as $prod) {
            $resultados[] = [
                'id'          => $this->normalizeUtf8($prod->getId()),
                'nombre'      => $this->normalizeUtf8($prod->getNombre()),
                'descripcion' => $this->normalizeUtf8($prod->getDescripcion()),
                'precio'      => $prod->getPrecio(),
            ];
        }

        return $resultados;
    }

    private function normalizeUtf8($value): string
    {
        if ($value === null) {
            return '';
        }

        $value = (string) $value;
        if ($value === '') {
            return '';
        }

        if (function_exists('mb_check_encoding') && mb_check_encoding($value, 'UTF-8')) {
            return $value;
        }

        if (function_exists('mb_convert_encoding')) {
            $converted = @mb_convert_encoding($value, 'UTF-8', 'Windows-1252');
            if ($converted !== false && (!function_exists('mb_check_encoding') || mb_check_encoding($converted, 'UTF-8'))) {
                return $converted;
            }
        }

        $clean = @iconv('UTF-8', 'UTF-8//IGNORE', $value);

        return $clean === false ? '' : $clean;
    }
}