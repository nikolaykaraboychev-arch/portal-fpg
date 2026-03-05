# Portal FPG - Project Memory

## Quick Links
- **GitHub:** https://github.com/nikolaykaraboychev-arch/portal-fpg
- **Local:** /Users/nikolay/portal-fpg

## Session History
- [2026-03-05](memory/2026-03-05.md) - GitHub setup, deployment config, October CMS ERP analysis
- [2026-03-04](memory/2026-03-04.md) - Premium UI conversion, CRUD drawers, CSS fixes
- [2026-02-28](memory/2026-02-28.md) - Initial setup

## Current Status
- ✅ Laravel 12 project with Livewire 4
- ✅ Premium UI with dark mode
- ✅ GitHub repository configured
- ⏳ Railway deployment (config ready, pending deployment)
- ⏳ October CMS ERP migration planning

## Key Commands
```bash
# Start development
php artisan serve
npm run dev

# Build for production
npm run build
php artisan config:cache

# Deploy to Railway
# (via GitHub integration)
```

## Environment
- PHP 8.2+
- Node.js 25.x
- SQLite (local dev)
- MySQL (ERP data source)