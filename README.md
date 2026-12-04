# GeoRisk-Navigator (Full-Stack Web-GIS)

Eine interaktive Full-Stack-Web-GIS-Anwendung zur **Kartierung und Analyse von Erdbeben- und Erdrutschgefahren**, entwickelt mit **PostgreSQL/PostGIS**, **PHP (PDO)** und **Leaflet.js**.

---

### Kernfunktionen
* **Leaflet.js-Frontend:** Leistungsstarke, leichtgewichtige und responsive Kartendarstellung.
* **PostgreSQL / PostGIS-Backend:** Räumliche Datenspeicherung, Geometrieverwaltung (`EPSG:4326`) und räumliche Abfragen.
* **PHP-PDO-API:** Schlanke REST-orientierte Schnittstelle (`api_getData.php`, `api_addPoint.php`) für den sicheren Datenaustausch.
* **Interaktive Datenerfassung:** Direktes Hinzufügen neuer Gefahrenpunkte per Klick auf die Karte.
* **Risikoklassifizierung:** Dynamische farbcodierte Darstellung von Risikostufen (*Low*, *Medium*, *High*) inklusive detaillierter Popup-Informationen.

---

### Installation & Lokale Einrichtung

1. **PostGIS-Erweiterung** in der PostgreSQL-Datenbank aktivieren:
```sql
CREATE EXTENSION postgis;
```

2. **Datenbanktabelle** für die Gefahrenpunkte anlegen:
```sql
CREATE TABLE risk_points (
    id SERIAL PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    category VARCHAR(50) NOT NULL,
    risk_level VARCHAR(20) NOT NULL,
    description TEXT,
    geom GEOMETRY(Point, 4326)
);
```

3. **Datenbankzugangsdaten** in der Datei `db-connect.php` anpassen.
4. Projekt auf einem lokalen Webserver (z. B. Apache/Nginx mit PHP) bereitstellen und `index.html` im Browser öffnen.
