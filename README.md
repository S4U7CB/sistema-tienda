# Sistema Tienda de Videojuegos — Sistemas Distribuidos

Sistema web en PHP que corre en contenedores Docker junto a dos bases de datos.

| Servicio    | Contenedor         | Dirección              |
|-------------|--------------------|------------------------|
| Sitio web   | tienda_web         | http://localhost:8080  |
| pgAdmin     | tienda_pgadmin     | http://localhost:5050  |
| phpMyAdmin  | tienda_phpmyadmin  | http://localhost:8081  |
| PostgreSQL  | tienda_postgres    | interno (db:5432)      |
| MySQL       | tienda_mysql       | interno (mysql:3306)   |

## Encender
    docker compose up -d --build

## Apagar (los datos se conservan)
    docker compose down

## Accesos
- pgAdmin: admin@admin.com / admin123 · Servidor: host `db`, usuario `admin`, contraseña `admin123`
- phpMyAdmin: usuario `admin` / admin123 (o `root` / root123)

## Base de datos (4 tablas)
usuarios · categorias · juegos · compras
- compras.usuario_id → usuarios.id
- compras.juego_id → juegos.id
- juegos.categoria_id → categorias.id
