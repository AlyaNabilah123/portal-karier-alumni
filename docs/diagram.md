# Diagram Aplikasi

```mermaid
flowchart LR
  P[Pengunjung] --> H[Halaman publik Blade]
  A[Admin] --> L[Login] --> D[Halaman admin]
  H --> C[Controller Laravel]
  D --> C
  C --> DB[(MySQL lokal / PostgreSQL Supabase)]
```

```mermaid
erDiagram
  study_programs ||--o{ alumni : memiliki
```

Tabel lain: users, job_vacancies, posts, facilities, pages.
