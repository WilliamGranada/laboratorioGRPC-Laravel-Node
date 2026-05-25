<?php

namespace App\GraphQL\Mutations;

use App\Grpc\Inventario\ProductoServiceClient;
use App\Grpc\Inventario\CrearProductoRequest;
use App\Grpc\Inventario\ActualizarProductoRequest;
use App\Grpc\Inventario\EliminarProductoRequest;
use Grpc\ChannelCredentials;
use Illuminate\Support\Facades\Log;

class ProductoResolver
{
    protected $client;

    public function __construct()
    {

      $host = env('GRPC_INVENTARIO_HOST', '127.0.0.1:50051');

        // 2. Inicializar el cliente gRPC
        $this->client = new ProductoServiceClient($host, [
            'credentials' => ChannelCredentials::createInsecure(),
        ]);
    }
    public function crear($root, array $args)
    {
        $request = new CrearProductoRequest();
        $request->setNombre($args['nombre']);
        $request->setDescripcion($args['descripcion']);
        $request->setPrecio($args['precio']);

        [$response, $status] = $this->client->Crear($request)->wait();

        if ($status->code !== 0) {
            throw new \Exception("Error gRPC desde Node: " . $status->details);
        }

        Log::debug('grpc_producto_crear_raw', [
            'id_hex' => bin2hex((string) $response->getId()),
            'nombre_hex' => bin2hex((string) $response->getNombre()),
            'descripcion_hex' => bin2hex((string) $response->getDescripcion()),
        ]);

        return [
            'id'          => $this->normalizeUtf8($response->getId()),
            'nombre'      => $this->normalizeUtf8($response->getNombre()),
            'descripcion' => $this->normalizeUtf8($response->getDescripcion()),
            'precio'      => (float)  $response->getPrecio(),
        ];
    }

    public function actualizar($root, array $args)
    {
        $request = new ActualizarProductoRequest();
        $request->setId($args['id']);
        $request->setNombre($args['nombre']);
        $request->setDescripcion($args['descripcion']);
        $request->setPrecio($args['precio']);

        [$response, $status] = $this->client->Actualizar($request)->wait();

        if ($status->code !== 0) {
            throw new \Exception("Error gRPC desde Node: " . $status->details);
        }

        return [
            'id'          => $this->normalizeUtf8($response->getId()),
            'nombre'      => $this->normalizeUtf8($response->getNombre()),
            'descripcion' => $this->normalizeUtf8($response->getDescripcion()),
            'precio'      => (float)  $response->getPrecio(),
        ];
    }

    public function eliminar($root, array $args)
    {
        $request = new EliminarProductoRequest();
        $request->setId($args['id']);

        [$response, $status] = $this->client->Eliminar($request)->wait();

        if ($status->code !== 0) {
            throw new \Exception("Error gRPC desde Node: " . $status->details);
        }

        return [
            'exito'   => $response->getExito(),
            'mensaje' => $this->normalizeUtf8($response->getMensaje()),
        ];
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
