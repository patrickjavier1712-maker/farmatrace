# FarmaTrace

Sistema web de gestión integral, inventario con trazabilidad por lotes (FEFO), punto de venta (POS) y facturación electrónica (SUNAT Perú UBL 2.1) para boticas y farmacias, desarrollado con **Laravel 11 + MySQL** bajo prácticas de aseguramiento de calidad de software (QA).

---

## Stack tecnológico

- **Backend:** PHP 8.2+ / Laravel 11 (Arquitectura MVC + Capa de Servicios y Drivers)
- **Base de datos:** MySQL 5.7+ / MariaDB 10.3+ (Eloquent ORM)
- **Frontend:** Blade, Tailwind CSS, Alpine.js y Chart.js
- **Facturación electrónica:** Greenter (`greenter/lite`) para XML UBL 2.1, firma digital XAdES y envío SOAP a SUNAT + `laravel-dompdf` para comprobantes PDF
- **Aseguramiento de calidad (QA):** PHPUnit 11 integrado con **Qase.io (TestOps)**, Cypress (E2E), k6 / JMeter (rendimiento), OWASP ZAP (DAST) y `composer audit` (SCA)
- **Gestión y versionado:** Flujo **Kanban** (Linear.app) y estrategia **Git Flow** (`main`, `develop`, `feature/*`, `test/*`, `fix/*`)

---

## Requisitos previos

- **PHP 8.2 o superior** con las extensiones: `pdo_mysql`, `mbstring`, `openssl`, `soap`, `curl`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `zip`.
- **Composer** (https://getcomposer.org)
- **MySQL / MariaDB** corriendo en `localhost:3306` (XAMPP o Laragon)

> Tailwind CSS y Chart.js se cargan vía CDN, por lo que no se requiere compilación con Node.js para levantar la interfaz web.

---

## Instalación (paso a paso)

Abre una terminal dentro de la carpeta del proyecto (`C:\SAAS\farmatrace`).

### 1. Instalar dependencias de PHP
```bash
composer install