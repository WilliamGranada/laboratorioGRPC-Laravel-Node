import 'dotenv/config';
import * as grpc from '@grpc/grpc-js';
import * as protoLoader from '@grpc/proto-loader';
import { PrismaClient } from '@prisma/client';
import path from 'path';

const prisma = new PrismaClient();

const PROTO_PATH = path.resolve(__dirname, '../../contratos/producto.proto');

const packageDefinition = protoLoader.loadSync(PROTO_PATH, {
  keepCase: true,
  longs: String,
  enums: String,
  defaults: true,
  oneofs: true,
});

const protoDescriptor = grpc.loadPackageDefinition(packageDefinition) as any;
const inventarioPackage = protoDescriptor.inventario;

const productoHandlers = {
  Crear: async (call: any, callback: any) => {
    try {
      const { nombre, descripcion, precio } = call.request;

      const nuevoProducto = await prisma.producto.create({
        data: {
          nombre,
          descripcion,
          precio: Number(precio),
        },
      });

      callback(null, nuevoProducto);
    } catch (error: any) {
      console.error('❌ Error en Crear:', error);
      callback({ code: grpc.status.INTERNAL, message: error.message });
    }
  },

  ObtenerPorId: async (call: any, callback: any) => {
    try {
      const { id } = call.request;

      const producto = await prisma.producto.findUnique({
        where: { id: Number(id) },
      });

      if (!producto) {
        return callback({
          code: grpc.status.NOT_FOUND,
          message: 'Producto no encontrado',
        });
      }

      callback(null, producto);
    } catch (error: any) {
      console.error('❌ Error en ObtenerPorId:', error);
      callback({ code: grpc.status.INTERNAL, message: error.message });
    }
  },

  ListarTodo: async (_call: any, callback: any) => {
    try {
      const productos = await prisma.producto.findMany();

      callback(null, { productos });
    } catch (error: any) {
      console.error('❌ Error en ListarTodo:', error);
      callback({ code: grpc.status.INTERNAL, message: error.message });
    }
  },

  Actualizar: async (call: any, callback: any) => {
  try {
    const { id, nombre, descripcion, precio } = call.request;

    const productoActualizado = await prisma.producto.update({
      where: { id: String(id) },
      data: {
        nombre,
        descripcion,
        precio: Number(precio),
      },
    });

    callback(null, productoActualizado);
  } catch (error: any) {
    console.error('❌ Error en Actualizar:', error);
    callback({ code: grpc.status.INTERNAL, message: error.message });
  }
},

  Eliminar: async (call: any, callback: any) => {
    try {
      const { id } = call.request;

      await prisma.producto.delete({
        where: { id: Number(id) },
      });

      callback(null, {
        exito: true,
        mensaje: 'Producto eliminado exitosamente',
      });
    } catch (error: any) {
      console.error('❌ Error en Eliminar:', error);
      callback({ code: grpc.status.INTERNAL, message: error.message });
    }
  },
};

async function encenderServidor() {
  try {
    console.log('DATABASE_URL:', process.env.DATABASE_URL);

    await prisma.$connect();
    console.log('✅ Prisma conectado correctamente');

    const server = new grpc.Server();

    server.addService(
      inventarioPackage.ProductoService.service,
      productoHandlers
    );

    server.bindAsync(
      '127.0.0.1:50051',
      grpc.ServerCredentials.createInsecure(),
      (err, port) => {
        if (err) {
          console.error(`❌ Error al levantar gRPC: ${err.message}`);
          return;
        }

        console.log(`🚀 Servidor gRPC activo en puerto: ${port}`);
      }
    );
  } catch (error: any) {
    console.error('❌ Error iniciando servidor:', error);
  }
}

encenderServidor();