# FPG Portal — Code Tickets

**Platform:** Laravel 11 + Livewire 3  
**Last Updated:** 2026-03-05

---

## ✅ SPRINT 1 — Security & Auth (100% COMPLETE)

### PORTAL-1.1 — Auth Middleware on All Routes

**Priority:** CRITICAL  
**Status:** ✅ COMPLETE  
**Completed:** 2026-02-25

#### Implementation
- All routes wrapped in `Route::middleware(['auth'])->group()`
- Login/Logout routes public
- Redirect to login for unauthenticated users

---

### PORTAL-1.2 — RBAC Permission System

**Priority:** CRITICAL  
**Status:** ✅ COMPLETE  
**Completed:** 2026-02-27

#### Implementation
- `HasRolesAndPermissions` trait in `app/Traits/`
- Custom `Role` and `Permission` models
- `user_roles`, `user_permissions`, `role_permissions` tables
- Permission caching per request
- `hasAccess()` method with super-admin bypass

---

### PORTAL-1.3 — Menu Service (Permission-based)

**Priority:** HIGH  
**Status:** ✅ COMPLETE  
**Completed:** 2026-02-26

#### Implementation
- `MenuService.php` with permission filtering
- Support for nested menus and dividers
- Active state detection
- Admin section dynamically shown based on permissions

---

### PORTAL-1.4 — Login/Logout Pages

**Priority:** HIGH  
**Status:** ✅ COMPLETE  
**Completed:** 2026-02-25

#### Implementation
- `Login.php` Livewire component
- Login with username OR email
- Rate limiting (5 attempts per 5 minutes)
- Remember me functionality
- Proper error messages (no email leak)

---

## ✅ SPRINT 2 — Reviews Dashboard (100% COMPLETE)

### PORTAL-2.1 — Reviews Migration & Model

**Status:** ✅ COMPLETE

#### Implementation
- `reviews` table: id, title, content, category, rating, status, user_id, reviewer_id
- `review_comments` table for threaded comments
- `review_likes` table for reactions
- `Review` model with `approve()`, `reject()` methods

---

### PORTAL-2.2 — Reviews List Component

**Status:** ✅ COMPLETE

#### Implementation
- `ReviewList.php` Livewire component
- Search by title, content, user name
- Filters: status, category
- Sortable columns
- Pagination (10 per page)

---

### PORTAL-2.3 — Review Detail & Comments

**Status:** ✅ COMPLETE

#### Implementation
- Modal for create/edit
- Approve/Reject buttons with permission check
- Delete with rate limiting
- Audit logging for all actions

---

### PORTAL-2.4 — Review Create/Edit

**Status:** ✅ COMPLETE

#### Implementation
- Form in modal
- Validation: title (3-255 chars), content (min 10), category required
- Rating 0-5 stars
- Featured flag

---

## ✅ SPRINT 3 — Settings / Admin Foundation (100% COMPLETE)

### PORTAL-3.1 — Audit Viewer UI

**Status:** ✅ COMPLETE

---

### PORTAL-3.2 — Audit Logs System

**Status:** ✅ COMPLETE

#### Implementation
- `AuditLog` model with user relationship
- Migration: user_id, action, entity_type, entity_id, old_values, new_values, ip_address, url, metadata
- No PII in logs

---

### PORTAL-3.3 — Audit Viewer Component

**Status:** ✅ COMPLETE

#### Implementation
- `AuditLogViewer.php` with filters
- Search by user, action, entity
- Date range filter (last N days)
- CSV export
- Auto-refresh option

---

### PORTAL-3.4 — Users List Component

**Status:** ✅ COMPLETE

#### Implementation
- `UserList.php` with full CRUD
- Search by name/email
- Filter by role, status
- Role assignment in modal
- Toggle active status

---

### PORTAL-3.5 — User Role Assignment

**Status:** ✅ COMPLETE

#### Implementation
- Multi-select for roles
- Prevent removing own admin role
- Audit logging for role changes

---

### PORTAL-3.6 — Roles List & Permission Matrix

**Status:** ✅ COMPLETE  
**Completed:** 2026-03-05

#### Implementation
- `RoleList.php` Livewire component
- Full CRUD for roles (except system roles)
- Permission matrix grouped by module
- Toggle all permissions for module
- Users count & permissions count display
- Audit logging for permission changes
- Route: `/roles` with `roles.view` permission
- Menu item added to admin section

---

## 📋 Summary by Sprint

| Sprint | Completion | Notes |
|--------|------------|-------|
| Sprint 1 | **100%** | ✅ All complete |
| Sprint 2 | **100%** | ✅ All complete |
| Sprint 3 | **100%** | ✅ All complete |

---

## 🎯 Current Status

All Sprint 1-3 tickets are complete! The portal now has:
- Full authentication & RBAC system
- Permission-based menu
- Reviews system with moderation
- Audit logging
- User management
- Role & permission management

---

## 📦 Future Sprints (Not Started)

### Sprint 4 — Marketing
- PII search (permission + rate limiting + audit)
- PDF generation (кирилица templates)

### Sprint 5 — Documents
- Companies/Folders/Documents models
- Upload + validation
- Private download ACL + audit

### Sprint 6 — KPI / Reports
- Dashboards + exports
- Role-based filtering

### Sprint 7 — Offers + Debit Notes
- Workflow + approvals
- PDF templates
- Final hardening + go-live