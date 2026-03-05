# FPG Portal - Пълна Документация

## 📋 Общ Преглед

**FPG Portal** е интегрирана платформа за управление на застрахователна агенция с 28 модула.

---

## 🗂️ Структура на Проекта

```
portal-fpg/
├── app/
│   ├── Models/              # 21 модела
│   ├── Livewire/            # 19 Livewire компонента
│   │   ├── Clients/
│   │   ├── Consultants/
│   │   ├── Commissions/
│   │   ├── Marketing/
│   │   ├── Documents/
│   │   ├── Links/
│   │   ├── Policies/
│   │   ├── Offers/
│   │   ├── Presentations/
│   │   ├── Calculators/
│   │   ├── DebitNotes/
│   │   ├── Library/
│   │   ├── FpgDirectory/
│   │   ├── Content/
│   │   ├── PayAccounts/
│   │   ├── ZkContacts/
│   │   └── Dashboard/
│   └── Http/
│       └── Controllers/
├── database/
│   └── migrations/          # 21 миграции
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── portal.blade.php
│       └── livewire/
│           └── [всички view-та]
└── routes/
    └── web.php
```

---

## 📊 Всички 28 Модула

| # | Модул | Тип | Описание | Route |
|---|-------|-----|----------|-------|
| 1 | FPG Акаунт | 🔗 Линк | Препратка | `/links` |
| 2 | СИРМА | 🔗 Линк | Препратка | `/links` |
| 3 | Презентации | 📄 Контент | ДЗО ФЛ, здравни, живот | `/presentations` |
| 4 | Оферти | ⚙️ CRUD | Запитване + създаване | `/offers` |
| 5 | Калкулатори | 🔗 Линк | Уника, ДЗИ, Алианц | `/calculators` |
| 6 | База с документи | 📁 CRUD | Папки + прикачване | `/documents` |
| 7 | Дебит Нота | 📄 PDF | 10 полета + Email | `/debit-notes` |
| 8 | Маркетинг | 📄 PDF | PDF за клиенти | `/marketing` |
| 9 | Гаранционен Фонд | 🔗 Линк | Препратка | `/links` |
| 10 | Преобразувай в PDF | 🔧 Инструмент | Препратка | `/links` |
| 11 | Карвертикал | 🔗 Линк | FPG сайт | `/links` |
| 12 | Библиотека | 📁 CRUD | Файлове + YouTube | `/library` |
| 13 | Обучения | 🔗 Линк | Препратка | `/links` |
| 14 | Указател FPG | 👥 CRUD | Служители, телефони | `/fpg-directory` |
| 15 | Пароли | 🔐 CRUD | Потребителски данни | `/passwords` |
| 16 | Пенсионен Фонд | 📄 Контент | Съдържание | `/content/pension_fund` |
| 17 | ПФ Портал | 🔗 Линк | Препратка | `/content/pf_portal` |
| 18 | Имоти | 📄 Контент | Съдържание | `/content/properties` |
| 19 | Лечение в чужбина | 📄 Контент | Съдържание | `/content/medical_abroad` |
| 20 | Екскурзии | 📄 Контент | Съдържание | `/content/excursions` |
| 21 | Плати Акаунт | 💳 CRUD | Плащания | `/pay-accounts` |
| 22 | ЗК Портали | 🔗 Линкове | Всички застрахователни | `/links` |
| 23 | Указател ЗК | 👥 CRUD | Контакти ЗК | `/zk-contacts` |
| 24 | Куриер | 🔗 Линк | Препратка | `/links` |
| 25 | Консултанти | 👤 CRUD | Име, тел, имейл, снимка | `/consultants` |
| 26 | Клиенти | 👥 CRUD | Име, ЕГН, тел, имейл | `/clients` |
| 27 | Комисионни и Резултати | 📊 Сложна | Таблица с изчисления | `/commissions` |
| 28 | Табло с Резултати | 📊 Dashboard | Топ 3/4/5, класация | `/stats` |

---

## 🗃️ База Данни - Таблици

### Основни
- `users` - Потребители на системата
- `roles` - Роли (admin, manager, consultant)
- `permissions` - Права за достъп
- `role_user` - Връзка потребител-роля
- `permission_role` - Връзка роля-права

### Бизнес Модули
- `clients` - Клиенти (име, ЕГН, телефон, имейл, адрес)
- `consultants` - Консултанти (име, телефон, имейл, снимка)
- `commissions` - Комисионни (продукт, период, суми)
- `policies` - Застрахователни полици
- `offers` - Оферти към клиенти
- `documents` - Документи с PII флаг
- `portal_links` - Линкове към външни системи
- `password_entries` - Пароли за външни системи
- `marketing_templates` - Шаблони за PDF-ове

### Разширени
- `presentations` - Презентации за обучение
- `calculator_links` - Линкове към калкулатори
- `debit_notes` - Дебитни нотации
- `library_items` - Библиотека с материали
- `fpg_employees` - Служители на FPG
- `content_pages` - CMS страници
- `pay_accounts` - Плащания
- `zk_contacts` - Контакти на застрахователни компании
- `dashboard_stats` - Статистики за табло

---

## 🎨 UI Компоненти

### Layout
- `portal.blade.php` - Главен layout със sidebar

### Стилове (CSS Variables)
```css
--bg: #f6f7fb
--panel: #fff
--muted: #5a6b8f
--text: #0b1220
--line: #d8e1f2
--accent: #5b6bff
--ok: #16a34a
--warn: #d97706
--bad: #dc2626
```

### Компоненти
- `.portal-panel` - Панел със сянка
- `.portal-table` - Таблица с hover ефекти
- `.portal-btn` - Бутони с варианти (ok, danger)
- `.portal-badge` - Етикети за статуси
- `.portal-input` - Полета за въвеждане

---

## 🔐 Сигурност

### Роли
1. **Admin** - Пълен достъп до всички модули
2. **Manager** - Достъп до комисионни, статистики, клиенти
3. **Consultant** - Само собствени клиенти и комисионни

### PII (Personally Identifiable Information)
- Поле `has_pii` в documents таблицата
- Отделно съхранение на чувствителни документи

---

## 🚀 Команди

```bash
# Миграции
php artisan migrate --force

# Seed с тестови данни
php artisan db:seed --class=PortalSeeder

# Стартиране на сървър
php artisan serve --port=8080

# Кеширане
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 📱 URL-ове

| URL | Описание |
|-----|----------|
| `/` | Главно табло |
| `/dashboard` | Алтернативен път до табло |
| `/stats` | Класация и резултати |
| `/clients` | Списък клиенти |
| `/consultants` | Списък консултанти |
| `/commissions` | Комисионни и резултати |
| `/policies` | Застрахователни полици |
| `/offers` | Оферти |
| `/marketing` | Маркетинг PDF |
| `/documents` | Документи |
| `/links` | Линкове |
| `/presentations` | Презентации |
| `/calculators` | Калкулатори |
| `/debit-notes` | Дебит ноти |
| `/library` | Библиотека |
| `/fpg-directory` | Указател FPG |
| `/passwords` | Пароли |
| `/pay-accounts` | Плащания |
| `/zk-contacts` | Указател ЗК |
| `/content/{slug}` | CMS страници |

---

## 📝 TODO

- [ ] Добавяне на тестове (PHPUnit)
- [ ] API endpoints за мобилно приложение
- [ ] Email нотификации
- [ ] Excel импорт/експорт
- [ ] PDF генерация
- [ ] Чат/комуникация между консултанти
- [ ] Календар със събития
- [ ] Мобилна оптимизация

---

**Създадено:** 25.02.2026
**Версия:** 1.0.0
**Автор:** FPG Team
