import { defineConfig } from '@prisma/config';

export default defineConfig({
  // En Prisma 7 la URL de conexión se inyecta obligatoriamente AQUÍ afuera
  datasource: {
    url: "mysql://root:root@localhost:3306/laboratorio",
  }
});