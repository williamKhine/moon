# Lab 09/10 FlightPHP Portal (`https://lab09.khine.dev/`)

Unified landing portal for CPS530 Lab 09/10 built with [FlightPHP](https://flightphp.com/) (`flightphp/core`), containerized with `php:8.3-apache`, and exposed via a `cloudflared` tunnel sidecar.

## Cloudflare Tunnel & Homelab Deployment

1. In Cloudflare Zero Trust (**Networks → Tunnels**), create or edit your tunnel and add a Public Hostname:
   - **Hostname**: `lab09.khine.dev`
   - **Service**: `HTTP` → `lab09-portal:80`
2. Copy `.env.example` to `.env` inside `lab09-portal/` and set your tunnel token:

```bash
cd lab09-portal
cp .env.example .env
```

3. Build and start both containers:

```bash
docker compose up -d --build
```

4. Verify the portal locally and via your tunnel:

```bash
curl -fsS http://127.0.0.1:8080/health
curl -fsS https://lab09.khine.dev/health
```

Expected response: `{"status":"ok","framework":"FlightPHP"}`.
