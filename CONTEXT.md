# FPG Portal — Session Boot Pack

## Project Summary
- **Laravel 11** портал за вътрешно ползване (Clients, Consultants, Commissions, Documents, Offers, Marketing)
- RBAC deny-by-default с permission-based menu и audit trail
- **28 модула** покриващи всички бизнес нужди на FPG
- 7 Sprint-а: Skeleton → Reviews → Admin → Marketing → Documents → KPI → Offers/ERP

## Stack & Repo Structure
- **Framework:** Laravel 11 (PHP 8.2+)
- **Frontend:** Livewire 3 + Blade
- **CSS:** Custom CSS variables (без Bootstrap/Tailwind)
- **Database:** SQLite (local) / MySQL (prod)
- **Migrations:** `database/migrations/`
- **Controllers:** `app/Http/Controllers/`
- **Livewire:** `app/Livewire/` 
- **Models:** `app/Models/`
- **Views:** `resources/views/` (Blade components)
- **Routes:** `routes/web.php`

## Roles (FINAL)
1. Admin
2. Assistant Admin
3. Consultant
4. Employee
5. Partner

## RBAC Rules
- **DEFAULT DENY:** Липсващ permission → 403
- **Permission keys:** `module.action` (без префикси)
- **Всеки защитен route декларира permission**
- **Public routes:** само тези в allowlist

## Public Allowlist
- `GET /login`
- `POST /login`
- `GET /logout`
- `GET /register`

## Audit Rules
- **ZERO PII:** Не логвай email, password, raw query/request payload
- **Allowlist metadata само:** user_id, action, entity_type, entity_id, ip, timestamp
- **No raw search values** (hash-вай ги)

## Review Process (CRITICAL)
- **Reviewer НЯМА file access/tools**
- **CODE предоставя Review Pack:** paste-based diff или пълно съдържание на файлове
- **Review output формат:**
  - MUST FIX
  - SHOULD FIX
  - TEST CASES
  - Approve: yes/no

## Current Roadmap
- ✅ Sprint 1: Skeleton + RBAC + Auth
- ✅ Sprint 2: Reviews
- ⏳ Sprint 3: Audit Viewer + Users/Roles + Links
- ⏳ Sprint 4: Marketing (PII Search + PDF)
- ⏳ Sprint 5: Documents (ACL)
- ⏳ Sprint 6: KPI / Reports
- ⏳ Sprint 7: Offers + Debit Notes + ERP

## How We Work
1. **ORCH** пише tickets и поддържа документацията
2. **ARCH** само за high-risk архитектурни решения
3. **CODE** имплементира според TICKETS.md
4. **REVIEW** gates — не bypass-ваме
5. **SURGEON** прави refactors и чисти техен дълг

## Boot Instructions
При нова сесия:
1. Прочети `docs/CONTEXT.md` (този файл)
2. Прочети `docs/SPRINTS.md`
3. Прочети `docs/TICKETS.md`
4. Върни status board: текущ спринт + готовност + блокери

---

**Platform:** Laravel 11 + Livewire 3
**Last Updated:** 2026-02-25
