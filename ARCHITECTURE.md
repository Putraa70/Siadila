# SIADILA Architecture

## System Architecture

SIADILA follows the enterprise layering defined in the blueprint:

```text
Controller -> Service -> Repository -> Model
```

Controllers handle request, authorization, validation, and Inertia or HTTP responses. Services orchestrate business flow, transactions, events, jobs, notification, and audit logging. Repositories isolate database queries. Models own relationships, casts, soft delete behavior, and policy targets.

Production runtime:

- Nginx terminates HTTP/HTTPS and forwards PHP requests.
- PHP-FPM runs Laravel.
- MySQL stores transactional data.
- Redis powers cache, queues, rate limiting, and optional sessions.
- OpenSearch stores search indexes.
- Queue workers run OCR, indexing, notification, and scheduled reporting jobs.
- Scheduler runs monitoring, alerting, and backup automation.

## Database Architecture

Core tables remain aligned with the SIADILA blueprint:

- users, units.
- klasifikasi_arsips, jadwal_retensis.
- arsips, arsip_files, arsip_versions.
- disposisis, disposisi_logs.
- retensis.
- peminjamans, peminjaman_logs.
- pemusnahans.
- audit_logs.

Production health extends the existing Phase 9 table:

- system_health_logs.
- scheduled_reports.

## Search Architecture

OpenSearch is the search backend for metadata and document content. OCR and indexing jobs run asynchronously through Redis-backed queues. Search endpoints must be rate-limited and should use cached aggregates for dashboard analytics.

## OCR Architecture

Tesseract OCR runs inside the application container for scan/image PDF extraction. OCR jobs are background processed through dedicated queues and should write extracted content before dispatching indexing jobs.

## Security Architecture

Security controls:

- Laravel policy and Spatie permission authorization.
- CSRF protection on web routes.
- Password hashing through Laravel casts.
- Private storage for archive files.
- Rate limiting for health, search, and download surfaces.
- Security headers at Laravel middleware and Nginx level.
- Audit logging through `audit_logs`.
- Queue and backup failure alerting to operator roles.
