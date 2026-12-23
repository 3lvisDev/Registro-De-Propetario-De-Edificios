# Sistema de registro de copropietarios

Aplicación web en Laravel para organizar información de departamentos, copropietarios y personas autorizadas de un edificio. Busca reducir la dependencia de registros dispersos y facilitar las consultas del personal autorizado.

## Qué resuelve

| Necesidad | Solución |
| --- | --- |
| Organizar copropietarios y departamentos | Registro, edición, consulta y búsqueda |
| Gestionar accesos | Registro de personas autorizadas y autenticación |
| Consultar información de forma ordenada | Panel web y detalle de registros |
| Evitar errores o solicitudes repetidas | Validaciones, manejo de errores y límites de solicitudes en rutas de creación |

El alcance documentado corresponde a la aplicación web de este repositorio. No se afirma que exista una demostración pública operativa o un despliegue certificado.

## Arquitectura y tecnologías

- **Backend:** Laravel 10 y PHP (restricción `^8.1` del proyecto).
- **Frontend:** vistas Laravel Blade, AdminLTE/Bootstrap y recursos compilados con Vite.
- **Persistencia:** MySQL/MariaDB, modelos Eloquent y migraciones.
- **Verificación:** PHPUnit, pruebas unitarias y pruebas de integración.

```mermaid
flowchart LR
    U[Usuario autenticado] --> R[Rutas web]
    R --> C[Controladores Laravel]
    C --> M[Modelos Eloquent]
    M --> D[(Base de datos)]
    C --> V[Vistas Blade]
    V --> U
```

### Evidencia técnica

- [Rutas web y protección de recursos](routes/web.php): autenticación, recursos y límites de solicitudes de creación.
- [Pruebas de copropietarios](tests/Feature/CopropietarioIntegrationTest.php).
- [Pruebas de personas autorizadas](tests/Feature/PersonaAutorizadaIntegrationTest.php).
- [Pruebas del panel](tests/Feature/DashboardIntegrationTest.php).
- [Pruebas de rate limiting](tests/Feature/ResourceCreationRateLimitingTest.php).
- [Dependencias PHP](composer.json) y [frontend](package.json).

Estos enlaces documentan código y pruebas existentes; no representan una ejecución reciente de la suite ni una auditoría de seguridad completa.

## Demostración local

Usar únicamente datos ficticios y una base de datos aislada. Una demostración sugerida:

1. Iniciar sesión con un usuario de pruebas creado localmente.
2. Registrar un departamento y un copropietario ficticios.
3. Buscar el registro por departamento y revisar sus detalles.
4. Registrar una persona autorizada y comprobar la edición.
5. Cerrar la sesión y verificar que el panel requiere autenticación.

Las capturas reales de este recorrido se incorporarán después de verificar una ejecución aislada. No se publican credenciales ni registros de residentes reales.

## Instalación en desarrollo

Requiere PHP y Composer compatibles con las dependencias del repositorio, Node.js/npm y una base de datos local MySQL o MariaDB. Los siguientes comandos están escritos para una terminal Bash y se ejecutan desde la raíz del repositorio.

```bash
git clone https://github.com/3lvisDev/Registro-De-Propetario-De-Edificios.git
cd Registro-De-Propetario-De-Edificios

composer install
npm ci
cp .env.example .env
php artisan key:generate
```

Configurar `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` en el archivo local `.env`, apuntando exclusivamente a una base nueva de desarrollo.

```bash
php artisan migrate
npm run build
php artisan serve
```

Abrir la dirección local indicada por Artisan. La instalación está basada en los manifiestos y estructura del repositorio; queda pendiente confirmarla con una ejecución limpia.

### Pruebas

Configurar primero una base de pruebas independiente (sin datos de producción). Ejecutar:

```bash
php artisan test
```

Consultar [tests/Feature](tests/Feature) y [tests/Unit](tests/Unit) para revisar los casos existentes. No ejecutar las pruebas contra una base con información real.

## Seguridad y privacidad

Para cualquier despliegue:

- `APP_ENV=production` y `APP_DEBUG=false`.
- Generar una clave propia y mantener `.env` y credenciales fuera de Git.
- Configurar HTTPS, permisos mínimos, registros con acceso restringido, respaldo y restauración.
- Revisar dependencias, autorización y configuración antes de utilizar datos reales.
- No publicar capturas, bases de datos, fichas, direcciones, nombres ni credenciales de residentes.

El código incluye rutas autenticadas y límites de solicitudes; estas medidas no sustituyen una revisión independiente antes de operar en producción.

## Convenciones del proyecto

Este proyecto sigue las convenciones estándar de Laravel para mantener consistencia y facilitar el mantenimiento:

### Nombres de Campos en Base de Datos
* **snake_case** para todos los nombres de columnas
* Ejemplos: `nombre_completo`, `numero_departamento`, `rut_pasaporte`

### Nombres de Tablas
* **Plural en snake_case**
* Ejemplos: `copropietarios`, `persona_autorizadas`, `users`

### Propiedades de Modelos
* **snake_case** (Laravel convierte automáticamente desde la base de datos)
* Acceso: `$copropietario->nombre_completo`

### Métodos de Modelos
* **camelCase** para métodos y relaciones
* Ejemplos: `getNombreCompletoAttribute()`, `personasAutorizadas()`

### Campos Estandarizados Importantes

#### Campo `rut_pasaporte`
Este campo fue estandarizado en toda la aplicación para identificar a personas autorizadas:
* **Migración**: columna `rut_pasaporte`
* **Modelo**: incluido en `$fillable` como `rut_pasaporte`
* **Validación**: reglas definidas para `rut_pasaporte`
* **Vistas**: formularios usan `name="rut_pasaporte"`

#### Campo `numero_departamento`
Identifica el departamento asociado a copropietarios:
* Usado consistentemente en toda la aplicación
* Tipo: string (permite formatos como "101", "A-5", etc.)

### Campos protegidos
Los siguientes campos **NO** pueden ser asignados masivamente (protección contra mass assignment):
* `id` - Clave primaria
* `created_at` - Timestamp de creación
* `updated_at` - Timestamp de actualización

### Tipos de Copropietario
El campo `tipo` acepta solo dos valores:
* `"Propietario"` - Dueño legal del departamento
* `"Arrendatario"` - Persona que arrienda el departamento

## Hoja de ruta

- [ ] Validar una demostración reproducible con datos sintéticos y capturas.
- [ ] Revisar y actualizar dependencias y configuración de seguridad.
- [ ] Evaluar módulos de gastos comunes, pagos y exportación según necesidades reales.
- [ ] Evaluar soporte multi-edificio.

## Autor

[Elvis Da Silva · GitHub](https://github.com/3lvisDev)

Licencia declarada en `composer.json`: MIT.
