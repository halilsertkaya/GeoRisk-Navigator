# GeoRisk-Navigator (Full-Stack PostGIS Web-GIS)

Eine interaktive Full-Stack-Web-GIS-Anwendung zur **Kartierung und Analyse geologischer Gefahrenzonen (Erdbeben, Hangrutschungen, Setzungen)**, entwickelt mit **PostgreSQL/PostGIS**, **PHP (PDO)** und **Leaflet.js**.

**Serverlose Live-Demo (Browser / LocalStorage-Edition):** [GeoRisk-Navigator-JS auf GitHub Pages öffnen](https://halilsertkaya.github.io/GeoRisk-Navigator/GeoRisk-Navigator-JS/)

---

### Kernfunktionen
* **Leaflet.js-Frontend:** Leistungsstarke, leichtgewichtige und responsive Kartendarstellung (zentriert auf die Niederrheinische Bucht / Region Köln) mit clientseitiger XSS-Sanitisierung.
* **PostgreSQL / PostGIS-Backend:** Räumliche Datenspeicherung (`GEOMETRY(Point, 4326)`), räumlicher `GiST`-Index und GeoJSON-Serialisierung (`ST_AsGeoJSON`).
* **Gehärtete PHP-PDO-API:** Schlanke REST-orientierte Schnittstelle (`api_getData.php`, `api_addPoint.php`) mit Prepared Statements (`ATTR_EMULATE_PREPARES = false`), Koordinaten- und Whitelist-Validierung sowie umgebungsvariablenbasierter Konfiguration (`db-connect.php`).
* **Zwei Betriebsmodi:**
  * **Full-Stack-Modus (`/`)**: Persistente Speicherung in PostgreSQL/PostGIS über PHP-PDO.
  * **Browser-Demo (`/GeoRisk-Navigator-JS/`)**: Serverlose Demonstrationsvariante mit `LocalStorage` für sofortiges Testen über GitHub Pages.

---

### Installation & Lokale Einrichtung (Full-Stack-Modus)

1. **PostGIS-Erweiterung** in der PostgreSQL-Datenbank aktivieren:
```sql
CREATE EXTENSION IF NOT EXISTS postgis;
```

2. **Datenbanktabelle & räumlichen Index** für die Gefahrenpunkte anlegen:
```sql
CREATE TABLE risk_points (
    id SERIAL PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    risk_level VARCHAR(20) NOT NULL,
    description TEXT,
    created_at TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP,
    geom GEOMETRY(Point, 4326) NOT NULL
);

CREATE INDEX idx_risk_points_geom ON risk_points USING GIST (geom);
```

3. **Datenbankzugangsdaten** über Umgebungsvariablen (`PGHOST`, `PGPORT`, `PGDATABASE`, `PGUSER`, `PGPASSWORD`) setzen oder lokal in `db-connect.php` konfigurieren.
4. Projekt auf einem Webserver (z. B. Nginx / PHP-FPM oder Apache) bereitstellen und `index.html` im Browser öffnen.
