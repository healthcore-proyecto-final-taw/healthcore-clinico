# Health-Core Clínico (`healthcore-clinico`)

Nodo periférico **Centro Clínico / Consulta** del sistema distribuido **Health-Core**.  
Desarrollado en **Laravel + Blade**, sin base de datos propia (`SESSION_DRIVER=file`), comunicándose con el **Nodo Central (Core)** mediante `CoreApi`.

---

## Funcionalidades principales

- **Autenticación médica:** inicio y cierre de sesión contra `POST /api/auth/medicos/login`, validación de nodo (`GET /api/nodos/me`) y protección de rutas mediante el middleware `MedicoAutenticado`.
- **Pacientes:** búsqueda por CURP (`GET /api/pacientes?curp=`), registro de nuevos pacientes (`POST /api/pacientes`) y consulta de perfil.
- **Expedientes y consultas:** historial clínico (`GET /api/pacientes/{id}/expedientes`) y registro de nuevas consultas (`POST /api/expedientes`).
- **Emisión de recetas digitales:** consulta del catálogo (`GET /api/medicamentos`) destacando sustancias **controladas**, emisión firmada (`POST /api/recetas`) y comprobante con **folio** y **código de verificación de 6 caracteres**.
- **Recarga de cobertura:** abono de cobertura (`POST /api/pacientes/{id}/recargas`) con `Idempotency-Key` único por formulario para evitar cobros duplicados por doble clic.

---

## Instalación local

### Requisitos
- PHP 8.4+
- Composer 2+

### Pasos
```bash
git clone <url-del-repositorio> healthcore-clinico
cd healthcore-clinico
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

> Si deseas probar las pantallas sin tener el Nodo Central en línea, activa `CORE_MOCK=true` en tu `.env`.

---

## Variables de entorno

| Variable | Descripción | Ejemplo |
|---|---|---|
| `APP_KEY` | Llave de cifrado de Laravel (`php artisan key:generate`) | `base64:...` |
| `SESSION_DRIVER` | Driver de sesión (sin BD local) | `file` |
| `CACHE_STORE` | Almacén de caché sin BD | `file` |
| `CORE_URL` | URL base de la API del Nodo Central (`/api`) | `https://healthcore-core.onrender.com/api` |
| `CORE_API_KEY` | API Key de tipo `clinico` asignada al nodo | `hc_clinico_...` |
| `CORE_TIMEOUT` | Tiempo máximo de espera (segundos) hacia el núcleo | `10` |
| `CORE_MOCK` | Habilita respuestas simuladas del contrato (`true`/`false`) | `false` |

---

## Despliegue en Render

El repositorio incluye [Dockerfile](Dockerfile) y [render.yaml](render.yaml) listos para desplegar en **Render** sin necesidad de instalar Docker localmente:

1. Sube este repositorio a GitHub.
2. En Render, crea un nuevo **Blueprint** (o **Web Service** con runtime **Docker**) apuntando al repositorio.
3. Configura en Render las variables secretas:
   - `APP_KEY` (generada con `php artisan key:generate --show`)
   - `CORE_URL` (URL del núcleo desplegado + `/api`)
   - `CORE_API_KEY` (API Key de tipo `clinico` generada en el núcleo)
4. Render construirá la imagen y verificará la salud del servicio en `/up`.

---

## Capturas de pantalla

> Agrega aquí las capturas finales del flujo antes de la entrega:
> - Login de médico
> - Búsqueda y perfil de paciente
> - Nueva consulta médica
> - Emisión de receta (folio y código de verificación)
> - Recarga de cobertura
