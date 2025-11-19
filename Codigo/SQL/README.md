-0

# Configurar MySQL con XAMPP/phpMyAdmin

Pasos rápidos para levantar la base de datos que usa `Codigo/PHP/auth.php`.

## 1) Encender MySQL
- En XAMPP, inicia el servicio **MySQL** y verifica que aparece en verde.
- phpMyAdmin estará disponible en `http://localhost/phpmyadmin`.

## 2) Crear la base y tablas
- En phpMyAdmin, pestaña **Importar** -> selecciona el archivo [`proyectofinalbdmm_schema.sql`](./proyectofinalbdmm_schema.sql) y ejecútalo.
  - Crea la base `proyectofinalbdmm`, tablas `usuarios` y `administrador`, y opcionalmente inserta un admin `admin@goleando.com.mx` con contraseña `admin123` (misma que el fallback de `auth.php`).
- Si prefieres consola MySQL:
  ```bash
  mysql -u root -p < Codigo/SQL/proyectofinalbdmm_schema.sql
  ```

## 3) Revisar credenciales de conexión
`Codigo/PHP/conexion.php` usa por defecto:
- Host: `127.0.0.1`
- Usuario: `root`
- Contraseña: *(vacía)*
- Base: `proyectofinalbdmm`

Ajusta `DB_USER`, `DB_PASS` o `DB_HOST` si en tu XAMPP cambiaste los valores (por ejemplo, si asignaste contraseña a `root`).

## 4) Probar la API
1. Asegúrate de servir el proyecto desde `htdocs` o un virtual host que apunte a `Codigo/`.
2. Llama al endpoint desde tu navegador o `curl` para verificar que responde:
   ```bash
   curl -i -X POST http://localhost/Codigo/PHP/auth.php \
     -H 'Content-Type: application/json' \
     -d '{"action":"login","email":"admin@goleando.com.mx","password":"admin123"}'
   ```
3. Si devuelve `200` y un JSON con usuario admin, el backend está conectado a la BD.

## 5) Cómo se usa desde el front
`Codigo/JS/script.js` envía `fetch` a `../PHP/auth.php` para registro e inicio de sesión.
- Registro: inserta un usuario en `usuarios` y guarda la sesión en PHP + `localStorage`.
- Login: valida en `usuarios`, luego en `administrador`, y como último recurso acepta `admin/admin123`.

Con esto ya tienes la base lista para trabajar en local tanto en XAMPP/phpMyAdmin como en MySQL puro.