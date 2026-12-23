# Evolución del Registro de Propietarios

## Propósito

Convertir el registro en una herramienta profesional de operación de edificios, manteniendo el núcleo Laravel y sin obligar al cliente a contratar alojamiento. Este documento define entregas propuestas, no funcionalidades ya implementadas ni certificaciones.

## Línea base

- La raíz del repositorio contiene la aplicación web Laravel 10, Sanctum y Vite, con modelos de copropietarios, arrendatarios y personas autorizadas.
- La API actualmente contiene la consulta de usuario autenticado; la API de administración de edificios todavía requiere diseño.
- Existe una segunda copia en `laravel-panel/`; no se modifica ni se elimina hasta establecer su uso.
- La variante Android offline se conserva. Su código y su formato de importación deberán validarse por separado antes de prometer interoperabilidad.
- El flujo empieza desde una copia aislada de `main`; no usa instalaciones ni bases de datos reales.

## Entregas

| Fase | Entregable | Criterio de aceptación |
|---|---|---|
| 0. Calidad | CI, pruebas aisladas, compilación y diagnóstico de dependencias | El PR muestra resultados reales de las pruebas y el build, sin usar datos de producción. Se resuelven los bloqueos antes de fusionar. |
| 1. Seguridad por edificio | Edificios, departamentos, membresías, roles y aislamiento | Dos edificios ficticios con departamento 101; cada usuario accede únicamente a los datos autorizados. Se prueba acceso directo, búsqueda, listados, indicadores y operaciones de escritura cruzadas. |
| 2. Operación | Gestión de propietarios, residentes, autorizados y encomiendas | Flujos completos con datos ficticios, validaciones, historial y permisos por rol. Compatibilidad de datos revisada. |
| 3. API e interoperabilidad | Contrato versionado, autenticación, revocación, importación y exportación | API documentada, pruebas de contrato y permisos; Android puede operar sin conexión y la sincronización, si se implementa, se activa explícitamente. |
| 4. Confianza operativa | Auditoría, respaldo, restauración y despliegue reproducible | Restauración comprobada en entorno vacío; secretos externos al repositorio, migración reversible o recuperación documentada, sin exposición pública de datos reales. |
| 5. Comercialización | Soporte, integraciones opcionales, instancia autogestionada o administrada | Piloto autorizado con un edificio, retroalimentación documentada, manual de operación y propuesta de soporte. Pagos/contabilidad solo tras validar demanda. |

## Decisiones de diseño para la fase 1

- Asociar los departamentos a un edificio mediante identificadores estables; el número visible no es una clave global.
- Definir una membresía de usuario por edificio con rol explícito. Propuesta: administrador del edificio, conserjería y consulta. Los permisos de soporte global deben estar separados y auditados.
- Aplicar autorización en servidor y limitar las consultas, incluidos conteos, búsquedas, relaciones, exportaciones y operaciones masivas. No confiar en un identificador enviado por el navegador.
- Planificar el traspaso de registros anteriores a un edificio explícito: copiar y verificar en una base descartable, conciliando cantidades y relaciones. No asignar registros arbitrariamente ni ejecutar migraciones sobre la instalación de trabajo.
- Revisar las versiones y dependencias antes de producción; no actualizar todas las dependencias en el PR de una funcionalidad.

## Evidencia para el portafolio

Mantener README con arquitectura y pasos reproducibles, decisiones de diseño, PRs pequeños, pruebas unitarias y de integración, y una demo del flujo de un edificio ficticio. Publicar capturas únicamente de la demo, sin cuentas, correos, registros ni imágenes reales. Los resultados se documentan después de verificarlos; no se presentan como terminadas las fases pendientes.

## Reglas de publicación

Una rama y un PR por cambio; no fusionar con pruebas fallidas. Sin cambios en producción, publicación de credenciales ni despliegue público automático. La protección de la rama y los cambios necesarios de infraestructura se validan por separado.
