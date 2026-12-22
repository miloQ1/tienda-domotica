# Tienda de domótica (panel)

WooCommerce en Docker, configurado desde el panel de WordPress.

## Primer arranque

Requiere Docker Desktop abierto.

```powershell
Copy-Item .env.example .env   # cambia las claves en .env
docker compose up -d
```

Abre http://localhost:8081 y completa el asistente de instalación.

## Comandos

| Comando | Qué hace |
|---|---|
| `docker compose up -d` | Enciende la tienda |
| `docker compose stop` | La apaga y conserva los datos |
| `docker compose logs -f wordpress` | Muestra los registros |
| `docker compose down -v` | **Borra todo**, incluida la base de datos |

## Qué se versiona

- Sí: Docker y el plugin propio en `plugins/tienda-core/`.
- No: WordPress, plugins de terceros, `.env` ni la base de datos.

Lo configurado en el panel vive en la base de datos y no llega a git.
Anota los cambios importantes en `docs/configuracion.md`.

## Flujo de trabajo

1. `main` siempre funciona.
2. Cada cambio va en su rama: `feat/...` o `fix/...`.
3. Commits cortos: `feat: agregar aviso de envío`.
4. Se integra a `main` con un pull request.
