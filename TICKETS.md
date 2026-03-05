# FPG Portal — Code Tickets

**Platform:** Laravel 11 + Livewire 3  
**Last Updated:** 2026-02-25

---

## 🔴 SPRINT 1 — Security & Auth (CRITICAL GAPS)

### PORTAL-1.1 — Auth Middleware on All Routes

**Priority:** CRITICAL  
**Status:** ⏳ PENDING  
**Est.:** 2h

#### Description
Всички routes трябва да изискват authentication. В момента всеки може да достъпи `/clients`, `/commissions`, etc.

#### Acceptance Criteria
- [ ] Add `->middleware(['auth'])` to ALL routes in `routes/web.php`
- [ ] Create `RouteServiceProvider` with auth defaults
- [ ] Public routes allowed: `/login`, `/logout`, `/register`
- [ ] Redirect unauthenticated users to `/login`

#### Technical Notes
- Use Laravel's default `auth` middleware
- Consider `auth` middleware group in `bootstrap/app.php`
- Test: try accessing `/clients` without login → should redirect to login

---

### PORTAL-1.2 — RBAC Permission System

**Priority:** CRITICAL  
**Status:** ⏳ PENDING  
**Est.:** 4h

#### Description
Имплементиране на permission-based access control в Livewire компоненти.

#### Acceptance Criteria
- [ ] Create `HasPermissions` trait for Livewire components
- [ ] Add `authorize($permission)` method in base component
- [ ] Create permissions table seed with all modules:
  - `clients.view`, `clients.create`, `clients.edit`, `clients.delete`
  - `consultants.view`, `consultants.create`, `consultants.edit`
  - `commissions.view`, `commissions.export`
  - `marketing.view`, `marketing.pdf.generate`
  - `documents.view`, `documents.upload`, `documents.delete`
  - `settings.admin`, `audit.view`, `users.manage`, `roles.manage`
- [ ] Create middleware `CheckPermission`
- [ ] Add permission checks to all components

#### Technical Notes
- Use `Spatie/laravel-permission` package OR custom implementation
- Permissions stored in DB, cache with Redis
- Each component should check `authorize()` in `mount()` or `boot()`

---

### PORTAL-1.3 — Menu Service (Permission-based)

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 3h

#### Description
Динамично меню което се генерира според permissions на потребителя.

#### Acceptance Criteria
- [ ] Create `MenuService` class
- [ ] Define menu structure in config (with permission requirements)
- [ ] Menu items filtered by user's permissions
- [ ] Active state detection
- [ ] Support for nested menus
- [ ] Cache menu per user

#### Menu Structure
```php
[
  ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'home', 'permission' => null],
  ['label' => 'Clients', 'route' => 'clients.index', 'icon' => 'users', 'permission' => 'clients.view'],
  ['label' => 'Consultants', 'route' => 'consultants.index', 'icon' => 'user-tie', 'permission' => 'consultants.view'],
  ['label' => 'Commissions', 'route' => 'commissions.index', 'icon' => 'money-bill', 'permission' => 'commissions.view'],
  ['label' => 'Marketing', 'route' => 'marketing.index', 'icon' => 'bullhorn', 'permission' => 'marketing.view'],
  ['label' => 'Documents', 'route' => 'documents.index', 'icon' => 'folder', 'permission' => 'documents.view'],
  ['label' => 'Library', 'route' => 'library.index', 'icon' => 'book', 'permission' => 'library.view'],
]
```

---

### PORTAL-1.4 — Login/Logout Pages

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 2h

#### Description
Създаване на login и logout functionality.

#### Acceptance Criteria
- [ ] Create `Login` Livewire component
- [ ] Create `resources/views/auth/login.blade.php`
- [ ] Form: email, password, remember me
- [ ] Rate limiting: 5 attempts per minute
- [ ] Proper error messages (don't leak if email exists)
- [ ] Redirect to intended URL after login
- [ ] Logout clears session

---

## 🔴 SPRINT 2 — Reviews Dashboard (NOT STARTED)

### PORTAL-2.1 — Reviews Migration & Model

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 1h

#### Description
Създаване на reviews система за управление на review-та.

#### Acceptance Criteria
- [ ] Migration `create_reviews_table`:
  - `id`, `title`, `description`, `status` (draft|pending|approved|rejected)
  - `reviewer_id` (user), `assigned_to_id` (user)
  - `entity_type`, `entity_id` (polymorphic)
  - `priority` (low|medium|high|critical)
  - `due_date`, `completed_at`, `created_at`, `updated_at`, `deleted_at`
- [ ] Model `Review` with relationships
- [ ] Model `ReviewComment` (comments on reviews)

---

### PORTAL-2.2 — Reviews List Component

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 3h

#### Description
Списък с всички reviews с филтри и търсене.

#### Acceptance Criteria
- [ ] Livewire component `ReviewsList`
- [ ] Table columns: ID, Title, Status, Priority, Due Date, Assigned To
- [ ] Filters: status, priority, assigned user, date range
- [ ] Search by title/description
- [ ] Pagination
- [ ] RBAC: `reviews.view`
- [ ] Consultants see only own reviews

---

### PORTAL-2.3 — Review Detail & Comments

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 3h

#### Description
Детайлна страница за review с коментари.

#### Acceptance Criteria
- [ ] Livewire component `ReviewDetail`
- [ ] Display review details
- [ ] Status change workflow (buttons: Submit for Review, Approve, Reject, Request Changes)
- [ ] Comments section (add, display)
- [ ] Audit: log all status changes
- [ ] RBAC: `reviews.edit` for status changes

---

### PORTAL-2.4 — Review Create/Edit

**Priority:** MEDIUM  
**Status:** ⏳ PENDING  
**Est.:** 2h

#### Acceptance Criteria
- [ ] Livewire component `ReviewForm`
- [ ] Form fields: title, description, priority, due date, assigned_to
- [ ] Validation rules
- [ ] RBAC: `reviews.create`, `reviews.edit`

---

## 🟡 SPRINT 3 — Settings / Admin Foundation

### PORTAL-3.1 — Audit Viewer UI ✅ (DONE)

**Status:** ✅ COMPLETED  
**Notes:** Links module is implemented

---

### PORTAL-3.2 — Audit Logs System

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 4h

#### Description
Система за audit logging на всички важни действия.

#### Acceptance Criteria
- [ ] Create `AuditLog` model & migration
- [ ] Create `Audit` trait for models
- [ ] Log on: create, update, delete, status change
- [ ] Log fields: user_id, action, entity_type, entity_id, old_values, new_values, ip_address
- [ ] Middleware to auto-log requests
- [ ] NO PII in logs (no emails, passwords, personal data)

---

### PORTAL-3.3 — Audit Viewer Component

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 3h

#### Acceptance Criteria
- [ ] Livewire component `AuditViewer`
- [ ] Table: User, Action, Entity, Timestamp
- [ ] Filters: user, action type, entity type, date range
- [ ] Detail view showing changes (diff)
- [ ] RBAC: `audit.view`
- [ ] Export to CSV

---

### PORTAL-3.4 — Users List Component

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 3h

#### Acceptance Criteria
- [ ] Livewire component `UsersList`
- [ ] Table: Name, Email, Roles, Status, Last Login
- [ ] Search by name/email
- [ ] Filters: role, status
- [ ] Pagination
- [ ] RBAC: `users.view`
- [ ] Action: View details, Edit, Deactivate

---

### PORTAL-3.5 — User Role Assignment

**Priority:** HIGH  
**Status:** ⏳ PENDING  
**Est.:** 3h

#### Acceptance Criteria
- [ ] Livewire component `UserRoles`
- [ ] Multi-select for roles
- [ ] Validation: at least one role
- [ ] Prevent removing own admin role (lockout protection)
- [ ] Audit: log role changes
- [ ] RBAC: `users.edit`

---

### PORTAL-3.6 — Roles List & Permission Matrix

**Priority:** MEDIUM  
**Status:** ⏳ PENDING  
**Est.:** 4h

#### Acceptance Criteria
- [ ] Livewire component `RolesList`
- [ ] Table: Role name, Users count, Permissions count
- [ ] Permission Matrix: grid with roles × permissions
- [ ] Read-only view for now
- [ ] RBAC: `roles.view`
- [ ] System roles marked (non-deletable)

---

## 📋 Summary by Sprint

| Sprint | Completion | Critical Missing |
|--------|------------|------------------|
| Sprint 1 | 70% | Auth, RBAC, Menu |
| Sprint 2 | 0% | ALL (4 tickets) |
| Sprint 3 | 25% | Audit, Users, Roles |

**Total Remaining:** ~38 dev hours

---

## 🎯 Priority Order

1. **PORTAL-1.1** — Auth Middleware (CRITICAL)
2. **PORTAL-1.2** — RBAC Permissions (CRITICAL)
3. **PORTAL-1.4** — Login Pages (CRITICAL)
4. **PORTAL-2.1** — Reviews Migration (HIGH)
5. **PORTAL-2.2** — Reviews List (HIGH)
6. **PORTAL-3.2** — Audit System (HIGH)
7. **PORTAL-3.4** — Users List (HIGH)

---

## Notes for CODE Agent

- All components should extend base component with auth check
- Use existing UI pattern from current components (portal-panel, portal-table)
- Follow Laravel conventions (PSR-12, type hints)
- Always add RBAC checks
- Never log PII in audit
- Test each component after creation

