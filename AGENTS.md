# Restaurant Management System — Agent Rules & Guidelines

## 1. Project Overview

This is a **multi-tenant SaaS restaurant management platform** built with **Laravel 13** and **Filament v5**. The system provides a complete end-to-end solution for restaurant operations including POS, kitchen display, online ordering, inventory, delivery tracking, and financial analytics. All agents working in this codebase **must** follow the conventions, architecture decisions, and project specifications outlined below.

---

## 2. Tech Stack & Versions

| Component | Version | Notes |
|---|---|---|
| PHP | 8.3+ | Required by Laravel 13 |
| Laravel | 13.x | Released March 2026 |
| Filament | 5.x | Latest stable: v5.7.6 |
| Livewire | 4.x | Required by Filament v5 |
| Tailwind CSS | 4.x | Required by Filament v5 |
| Alpine.js | 3.x | Bundled |
| Database | MySQL 8+ / PostgreSQL 16+ | |
| Cache / Queue | Redis | |
| WebSockets | Laravel Reverb | |
| Storage | S3-compatible (DigitalOcean Spaces) | |
| Search | Laravel Scout (Meilisearch) | |
| Auth | Laravel Sanctum (API) + Filament Auth (panels) | |
| Permissions | spatie/laravel-permission + Filament Shield | |
| Tenancy | stancl/tenancy (backend) + Filament built-in (UI) | |
| Payments | Stripe (Cashier + Connect + Terminal) | |
| PDF/Export | spatie/laravel-pdf | |
| Notifications | Laravel Notifications (email, SMS, database, broadcast) | |
| Monitoring | Laravel Pulse + Sentry | |
| Deployment | Laravel Forge + DigitalOcean | |

---

## 3. Key Framework Features

### Laravel 13

- **PHP 8.3 minimum** — enables typed class constants, JIT optimizations, and removal of legacy polyfills.
- **Native PHP Attributes** — use attributes to configure models, jobs, controllers, and middleware:
  ```php
  use Illuminate\Database\Eloquent\Attributes\{Table, Fillable, Hidden};

  #[Table('users')]
  #[Fillable(['name', 'email', 'password'])]
  #[Hidden(['password', 'remember_token'])]
  class User extends Authenticatable { }
  ```
- **Laravel AI SDK (Stable)** — unified, provider-agnostic interface for text generation, tool-calling agents, embeddings, and image/audio generation.
- **Passkey Authentication** — native passkey support built-in.
- **Reverb Database Driver** — WebSocket broadcasting without requiring Redis.
- **`Cache::touch()`** — update cache item TTL without re-fetching the value.
- **JSON:API Resources** — improved serialization, relationship handling, and sparse fieldsets.

### Filament v5

- **Livewire 4 Support** — enables Livewire Islands for isolated, efficient component re-rendering.
- **Unified Schema API** — use `->schema()` instead of `->form()` on actions and modals.
- **Deferred Table Loading by Default** — tables load asynchronously; no need for `->deferLoading()`.
- **Unified Component Graph** — columns, fields, and entries share the same underlying component architecture.
- **Performance** — forms render up to 92% faster, tables render up to 52% faster.

---

## 4. Architecture Overview

```mermaid
graph TB
    subgraph "Super Admin Panel"
        SA[Platform Admin<br/>Filament Panel]
    end

    subgraph "Tenant Admin Panel"
        TA[Restaurant Admin<br/>Filament Panel]
    end

    subgraph "Operational Interfaces"
        POS[POS Terminal<br/>Livewire SPA]
        KDS[Kitchen Display<br/>Livewire Real-time]
        DRV[Driver App<br/>Web/PWA]
    end

    subgraph "Customer Facing"
        DM[Digital Menu<br/>& Online Ordering]
        QR[QR Code<br/>Table Ordering]
    end

    subgraph "Backend Services"
        API[Laravel API]
        WS[Reverb WebSockets]
        Q[Queue Workers]
    end

    subgraph "Data Layer"
        DB[(MySQL/PostgreSQL)]
        CACHE[(Redis Cache)]
        S3[S3 / Storage]
    end

    SA --> API
    TA --> API
    POS --> API
    KDS --> WS
    DRV --> API
    DM --> API
    QR --> API
    API --> DB
    API --> CACHE
    API --> S3
    API --> Q
    WS --> DB
```

---

## 5. Multi-Tenancy Strategy

### Hybrid Architecture

| Layer | Solution | Responsibility |
|---|---|---|
| Backend | `stancl/tenancy` (Single Database) | Context initialization, background jobs, artisan commands |
| UI | Filament Built-in Tenancy | User dashboard routing, session scoping, resource filtering |

### Why Hybrid?
Filament's native tenancy is excellent for UI panels (giving you `/app/tenant-slug` routing for free) but doesn't handle console commands, queued jobs, or API routes as cleanly as `stancl/tenancy`. By combining them, we get the best of both worlds: robust background context switching and a seamless, first-party panel experience. We use a **Single Database** approach with a `restaurant_id` on all tenant-scoped tables.

### Architecture Decisions

| Component | Decision |
|---|---|
| Database Isolation | Single database, row-level isolation via `restaurant_id`. |
| Tenant Model | `App\Models\Restaurant` implements `Stancl\Tenancy\Contracts\Tenant`. |
| Scoping Mechanism | Global scopes applied automatically by `BelongsToTenant` trait. |
| Subdomains vs Paths | Path-based routing in UI (`/admin/{tenant}`). |

### Implementation Blueprint

**1. Restaurant Model:**
```php
namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends BaseTenant implements TenantWithDatabase
{
    // Custom logic for the Restaurant tenant
    public function getTenantKeyName(): string
    {
        return 'id';
    }

    public function getInternalId(): string
    {
        return $this->id;
    }
}
```

**2. BelongsToTenant Trait:**
```php
namespace App\Concerns;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    public static function bootBelongsToTenant()
    {
        static::addGlobalScope('tenant', function ($builder) {
            if (tenancy()->initialized) {
                $builder->where('restaurant_id', tenant('id'));
            }
        });

        static::creating(function ($model) {
            if (tenancy()->initialized && ! $model->restaurant_id) {
                $model->restaurant_id = tenant('id');
            }
        });
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
```

**3. Filament Panel Setup:**
```php
use App\Models\Restaurant;
use Filament\Panel;

public function panel(Panel $panel): Panel
{
    return $panel
        ->id('admin')
        ->path('admin')
        ->tenant(Restaurant::class)
        ->tenantRoutePrefix('r');
}
```

**4. stancl/tenancy Config:**
```php
// config/tenancy.php
'tenant_model' => \App\Models\Restaurant::class,
'id_generator' => \Stancl\Tenancy\UUID\TenantUUIDGenerator::class,
```

### Request Flow

```mermaid
sequenceDiagram
    participant User
    participant Router
    participant TenancyMiddleware
    participant Controller/Livewire
    participant Database

    User->>Router: GET /admin/r/awesome-burgers
    Router->>TenancyMiddleware: Parse tenant from route
    TenancyMiddleware->>TenancyMiddleware: Initialize Tenancy Context
    TenancyMiddleware->>Controller/Livewire: Handle Request
    Controller/Livewire->>Database: Query (Global Scope Applied)
    Database-->>Controller/Livewire: Scoped Data
    Controller/Livewire-->>User: Response
```

> **IMPORTANT:** Every single tenant-scoped table MUST have a `restaurant_id` column. If you create a migration for a tenant-specific entity, add `$table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();`.

> **CAUTION:** When dispatching queue jobs, ensure the tenant context is properly serialized or re-initialized within the job's `handle()` method.

---

## 6. Project Structure

```
app/
├── Concerns/
│   └── BelongsToTenant.php   # Tenant scoping trait
├── Enums/                     # PHP enums (OrderStatus, OrderType, PaymentMethod, PlanFeature, etc.)
├── Filament/
│   ├── SuperAdmin/            # Super admin panel resources
│   │   ├── Resources/
│   │   ├── Pages/
│   │   └── Widgets/
│   ├── Resources/             # Tenant admin CRUD resources
│   ├── Pages/                 # Custom standalone pages
│   ├── Widgets/               # Dashboard & resource widgets
│   ├── Clusters/              # Grouped resource clusters
│   └── Components/            # Custom schema components (unified namespace)
├── Models/                    # Eloquent models
├── Policies/                  # Authorization policies
├── Services/                  # Business logic services
├── Actions/                   # Single-purpose action classes
├── Providers/
│   └── Filament/              # Panel providers (SuperAdminPanelProvider, AdminPanelProvider)
database/
├── migrations/
├── factories/
└── seeders/
resources/
├── views/
│   ├── filament/              # Custom Filament Blade views
│   ├── pos/                   # POS interface views
│   ├── kds/                   # Kitchen display views
│   └── ordering/              # Customer-facing ordering views
├── css/
└── js/
    └── offline-queue.js       # POS offline queue (IndexedDB)
config/
└── tenancy.php                # stancl/tenancy config
```

---

## 7. Module Specifications

### 1. Platform Administration
**Features:** Global oversight, managing tenant accounts, subscription plans, SaaS billing, global usage analytics.
**Key Models:**
| Model | Purpose |
|---|---|
| User | Super admin users |
| Restaurant | Tenant model representing a business |
| Subscription | Billing subscription for a tenant |
| Plan | Defined billing plans (Free, Pro, etc.) |

### 2. Menu Management
**Features:** Categories, items, variants (e.g. Size: Large), modifiers (e.g. Extra Cheese), combo meals, nutritional info, dietary tags.
**Key Models:**
| Model | Purpose |
|---|---|
| MenuCategory | Grouping for items (Starters, Mains) |
| MenuItem | The core product |
| MenuVariant | Specific variations of an item |
| MenuModifierGroup | Group of modifiers (e.g., Toppings) |
| MenuModifier | Specific modifier (e.g., Pepperoni) |

```mermaid
erDiagram
    MenuCategory ||--o{ MenuItem : "contains"
    MenuItem ||--o{ MenuVariant : "has"
    MenuItem }o--o{ MenuModifierGroup : "allows"
    MenuModifierGroup ||--o{ MenuModifier : "contains"
```

### 3. Order Management
**Features:** Order creation (POS, Online, QR), cart management, discounts/promotions, payment processing, splitting bills.
**Key Models:**
| Model | Purpose |
|---|---|
| Order | Central order record |
| OrderItem | Individual lines on the order |
| Payment | Payment transaction log |

```php
enum OrderStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Preparing = 'preparing';
    case Ready = 'ready';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
```

### 4. Table & Reservation Management
**Features:** Floor plan design, table status tracking (available, occupied, dirty), reservation booking, waitlist management.
**Key Models:**
| Model | Purpose |
|---|---|
| Table | Physical table in the restaurant |
| Reservation | Customer booking |
| WaitlistEntry | Walk-in waitlist tracking |

### 5. POS
**Features:** Fast touch interface, barcode scanning, offline mode, quick cash/card checkout, receipt printing.
**Key Models:**
| Model | Purpose |
|---|---|
| PosSession | Shift tracking for cash drawers |
| PosDevice | Registered hardware |

### 6. Kitchen Display System (KDS)
**Features:** Real-time ticket routing, preparation time tracking, bump bars, station routing (Grill vs Fryer).
**Key Models:**
| Model | Purpose |
|---|---|
| KitchenStation | e.g. Grill, Salad, Expeditor |
| KitchenTicket | An order sent to the kitchen |

```mermaid
sequenceDiagram
    participant POS
    participant Reverb
    participant KDS
    POS->>Reverb: Order Placed Event
    Reverb->>KDS: Broadcast Ticket Data
    KDS-->>KDS: Render Ticket UI
    KDS->>Reverb: Ticket Bumped Event
    Reverb->>POS: Order Ready Event
```

### 7. Inventory & Stock Management
**Features:** Ingredient tracking, recipe costing, automatic stock deduction on sale, low stock alerts, physical counts.
**Key Models:**
| Model | Purpose |
|---|---|
| InventoryItem | Raw ingredients |
| Recipe | Link between MenuItem and InventoryItems |
| StockMovement | Log of stock changes |

### 8. Supplier & Purchase Management
**Features:** Supplier directory, purchase orders, receiving goods, invoice tracking.
**Key Models:**
| Model | Purpose |
|---|---|
| Supplier | Vendor details |
| PurchaseOrder | Request for goods |
| PurchaseReceipt | Log of received goods |

### 9. Staff & Role Management
**Features:** Employee profiles, role-based access control, time clock / shifts, payroll reporting.
**Key Models:**
| Model | Purpose |
|---|---|
| Employee | Staff member |
| Shift | Time clock entry |
| Role | Spatie permission role |

### 10. Customer Management & Loyalty
**Features:** Customer CRM, order history, loyalty points accumulation and redemption, personalized promotions.
**Key Models:**
| Model | Purpose |
|---|---|
| Customer | Patron profile |
| LoyaltyTransaction | Point addition/deduction |

### 11. Delivery Management & Driver Tracking
**Features:** Delivery zones, driver assignments, route optimization, real-time GPS tracking.
**Key Models:**
| Model | Purpose |
|---|---|
| Driver | Delivery personnel |
| DeliveryRoute | Tracking delivery |

### 12. Online Ordering & Digital Menu
**Features:** Branded web interface, shopping cart, checkout, order status tracking page.
**Routes:**
| Route | Purpose |
|---|---|
| `/{tenant}/menu` | Public digital menu |
| `/{tenant}/checkout` | Order processing |
| `/{tenant}/track/{order}` | Real-time status |

### 13. Financial Reports & Analytics Dashboard
**Features:** Daily sales summaries, top selling items, labor cost percentage, end-of-day reports.
**Dashboard Widgets:**
| Widget | Purpose |
|---|---|
| SalesChartWidget | Line chart of revenue |
| TopItemsWidget | List of best sellers |
| LaborCostWidget | Metric card |

---

## 8. Database Schema Overview

```mermaid
erDiagram
    RESTAURANT {
        bigint id PK
        string name
        string slug
    }
    MENU_ITEM {
        bigint id PK
        bigint restaurant_id FK
        string name
        decimal price
    }
    ORDER {
        bigint id PK
        bigint restaurant_id FK
        string status
        decimal total
    }
    ORDER_ITEM {
        bigint id PK
        bigint order_id FK
        bigint menu_item_id FK
        integer quantity
    }
    RESTAURANT ||--o{ MENU_ITEM : "has"
    RESTAURANT ||--o{ ORDER : "has"
    ORDER ||--o{ ORDER_ITEM : "contains"
    MENU_ITEM ||--o{ ORDER_ITEM : "ordered in"
```

---

## 9. Filament Panel Structure

```text
Super Admin Panel (/super)
├── Dashboard
├── Tenants (Restaurants)
├── Subscriptions & Plans
├── System Users
└── Settings

Tenant Admin Panel (/admin/{tenant})
├── Dashboard
├── Menu Management
│   ├── Categories
│   ├── Items
│   └── Modifiers
├── Operations
│   ├── Live Orders
│   ├── Table Management
│   └── KDS Configuration
├── Inventory
│   ├── Ingredients
│   ├── Recipes
│   └── Purchase Orders
├── Staff & HR
│   ├── Employees
│   ├── Roles & Permissions
│   └── Timesheets
├── Customers & Marketing
│   ├── Customer Directory
│   └── Loyalty Programs
└── Settings
    ├── General Profile
    ├── Billing
    └── Payment Gateways
```

---

## 10. Filament Conventions & Code Style

### Resources

- Use `php artisan make:filament-resource ModelName --generate` to scaffold resources.
- Place all resources under `app/Filament/Resources/`.
- Always define both `form()` and `table()` methods.
- Use **Sections** and **Fieldsets** to organize complex forms.
- Custom components should extend `Filament\Schemas\Components\Component` and live under `app/Filament/Components/`.

### Forms

```php
use Filament\Forms\Components\{TextInput, Select, Toggle, RichEditor, Section, DatePicker};

public static function form(Form $form): Form
{
    return $form->schema([
        Section::make('General Information')->schema([
            TextInput::make('name')->required()->maxLength(255),
            Select::make('status')
                ->options(StatusEnum::class)
                ->required(),
            RichEditor::make('description')->columnSpanFull(),
        ])->columns(2),
    ]);
}
```

### Tables

```php
use Filament\Tables\Columns\{TextColumn, BadgeColumn, ToggleColumn};
use Filament\Tables\Filters\{SelectFilter, TernaryFilter};

public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('name')->searchable()->sortable(),
            BadgeColumn::make('status')->colors([
                'success' => 'active',
                'danger' => 'inactive',
            ]),
            TextColumn::make('created_at')->dateTime()->sortable(),
        ])
        ->filters([
            SelectFilter::make('status')->options(StatusEnum::class),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
```

> **Note (v5):** Tables use deferred loading by default. No need for `->deferLoading()`. To opt out: `->deferLoading(false)`.

### Actions with Schema (v5 Idiom)

```php
// ✅ v5 preferred — schema-first
Action::make('approve')
    ->schema([
        TextInput::make('reason')->required(),
    ]);

// ⚠️ v4 legacy — still works but deprecated
Action::make('approve')
    ->form([
        TextInput::make('reason')->required(),
    ]);
```

### Relations

- Use `RelationManagers` for HasMany / BelongsToMany relationships.
- Scaffold: `php artisan make:filament-relation-manager ResourceName relationName column`.

### Notifications

```php
use Filament\Notifications\Notification;

Notification::make()
    ->title('Saved successfully')
    ->success()
    ->send();
```

---

## 11. Code Style Rules

1. **Use PHP 8.3 features** — typed class constants, `#[Override]` attribute, `json_validate()`, etc.
2. **Use Native PHP Attributes** (Laravel 13) — prefer `#[Table]`, `#[Fillable]`, `#[Hidden]` over property definitions.
3. **Use PHP Enums** for status fields and fixed option sets — never hardcode string arrays.
4. **Use Policies** for authorization — Filament auto-discovers policies.
5. **Use Form Components** from Filament's built-in set before creating custom ones.
6. **Use `->relationship()`** on Select/BelongsTo fields instead of manually loading options.
7. **Use `->schema()`** over `->form()` for action modals (v5 schema-first pattern).
8. **Use `BelongsToTenant` trait** on every tenant-scoped model.
9. **Feature-gate modules** using `PlanFeature` enum + `tenant()->hasFeature()`.
10. **Translations:** Use `__()` or `trans()` helpers for all user-facing strings.
11. **Validation:** Define validation in form components directly.
12. **Database:** Always create migrations — never modify the database manually.
13. **Business logic** goes in Services or Action classes — never in Resource classes.

---

## 12. Naming Conventions

| Item | Convention | Example |
|---|---|---|
| Resource | `{Model}Resource` | `MenuItemResource` |
| Relation Manager | `{Relation}RelationManager` | `OrderItemsRelationManager` |
| Page | `{Action}{Model}` | `CreateOrder`, `ListOrders` |
| Widget | `{Description}Widget` | `TodayRevenueWidget` |
| Enum | PascalCase, singular | `OrderStatus`, `PlanFeature` |
| Policy | `{Model}Policy` | `OrderPolicy` |
| Migration | snake_case with timestamp | `create_orders_table` |
| Model | PascalCase, singular | `MenuItem`, `OrderItem` |
| Service | `{Domain}Service` | `OrderService`, `InventoryService` |
| Action | `{Verb}{Noun}Action` | `ProcessOrderAction` |
| Trait | PascalCase, descriptive | `BelongsToTenant` |
| Custom Component | PascalCase, under `Components/` | `StatusBadge` |

---

## 13. Testing

- Write **Feature tests** for resource CRUD operations.
- Use `Livewire::test()` for testing Filament pages and components.
- Use **Factories** and **Seeders** for test data.
- **Important (v5):** Tables use deferred loading — must call `->loadTable()` before asserting on table records.

```php
use function Pest\Livewire\livewire;

it('can list orders', function () {
    $orders = Order::factory()->count(5)->create();

    livewire(ListOrders::class)
        ->loadTable()  // Required in v5
        ->assertCanSeeTableRecords($orders);
});

it('can create a menu item', function () {
    livewire(CreateMenuItem::class)
        ->fillForm([
            'name' => 'Margherita Pizza',
            'base_price' => 12.99,
            'category_id' => $category->id,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('menu_items', ['name' => 'Margherita Pizza']);
});
```

---

## 14. Artisan Commands Reference

```bash
# Resources
php artisan make:filament-resource ModelName --generate
php artisan make:filament-resource ModelName --simple

# Relation Managers
php artisan make:filament-relation-manager ResourceName relationName columnName

# Pages & Widgets
php artisan make:filament-page PageName
php artisan make:filament-widget WidgetName

# Panel
php artisan make:filament-panel PanelName

# User (for Filament login)
php artisan make:filament-user
```

---

## 15. Do's and Don'ts

### ✅ Do

- Follow Filament's component API — use built-in components before building custom ones.
- Use `->relationship()` for relational selects.
- Leverage Filament's built-in authorization via Policies.
- Use `Section`, `Grid`, `Tabs`, `Wizard` for complex form layouts.
- Keep resource classes focused — extract complex logic to Actions or Services.
- Use `->schema()` for action modals (v5 schema-first pattern).
- Use `->loadTable()` in tests (v5 deferred loading).
- Use native PHP attributes where supported (Laravel 13).
- Extend `Filament\Schemas\Components\Component` for custom components.
- Always use `BelongsToTenant` trait on tenant-scoped models.
- Use `PlanFeature` enum to gate module access.
- Use Reverb WebSocket for real-time features (KDS, order tracking, delivery tracking).
- Use Livewire Islands for dashboard widgets that refresh independently.

### ❌ Don't

- Don't bypass Filament's form/table API with raw Blade unless absolutely necessary.
- Don't put business logic in Resource classes — use Services or Actions.
- Don't hardcode role/permission strings — use an Enum or spatie/laravel-permission.
- Don't skip migrations — always version your schema changes.
- Don't ignore Filament's built-in search, filter, and sort capabilities.
- Don't use `->form()` on actions — use `->schema()` instead (v5).
- Don't assume tables load synchronously in tests — use `->loadTable()`.
- Don't query without tenant scoping — always use `BelongsToTenant` trait.
- Don't create tenant models without `restaurant_id` foreign key.
- Don't process card payments in offline mode — cash only.
- Don't integrate third-party delivery in v1 — deferred to post-launch.

---

## 16. Architectural Decisions

### Payments: Stripe First

| Use Case | Solution | Package |
|---|---|---|
| **SaaS billing** (tenants pay us) | Stripe Subscriptions | `laravel/cashier-stripe` |
| **Restaurant payments** (customers pay restaurants) | Stripe Connect (Standard) | `stripe/stripe-php` |
| **In-person POS** | Stripe Terminal | Stripe Terminal SDK |

PayPal and local providers deferred to post-launch.

### Deployment: Forge + DigitalOcean

| Component | Service |
|---|---|
| Server provisioning | Laravel Forge |
| Cloud provider | DigitalOcean Droplets |
| Database | DigitalOcean Managed MySQL/PostgreSQL |
| Redis | DigitalOcean Managed Redis |
| Object Storage | DigitalOcean Spaces (S3-compatible) |
| CDN | Cloudflare (free tier) |
| SSL | Let's Encrypt (auto via Forge) |
| CI/CD | GitHub Actions → Forge deploy hook |
| Monitoring | Laravel Pulse + Sentry |
| WebSockets | Reverb on same server (or dedicated Droplet at scale) |

Migrate to AWS/Vapor only if scale demands it.

### Mobile: PWA-First

| Interface | Approach |
|---|---|
| POS | Full-screen Livewire SPA, installable via PWA manifest, touch-optimized |
| KDS | Real-time Livewire + Reverb, wall-mounted tablets, always-on |
| Driver App | Responsive web + Geolocation API, installable PWA |
| Customer Ordering | Mobile-responsive web, no install needed |

Native apps are a post-launch consideration (Capacitor wrapper if needed).

### Offline POS: Lightweight Queue

- IndexedDB via `idb` library for local order storage.
- Service Worker caches POS shell (HTML/CSS/JS).
- On reconnect: push queued orders to server, pull latest data.
- Cash-only in offline mode.
- POS terminal only — KDS, admin, and delivery require live connection.

### Pricing Model: Tiered Flat Monthly

| Plan | Price/mo | Limits & Features |
|---|---|---|
| **Free** | $0 | 1 terminal, 50 orders/day, basic menu & orders, no online ordering |
| **Starter** | $49 | 2 terminals, 200 orders/day, + reservations, + basic reports |
| **Pro** | $129 | 5 terminals, unlimited orders, + KDS, + inventory, + delivery, + loyalty, + online ordering |
| **Enterprise** | $299 | Unlimited terminals, + multi-branch, + API access, + custom branding, + priority support |

Feature-gated via `PlanFeature` enum:

```php
enum PlanFeature: string
{
    case OnlineOrdering = 'online_ordering';
    case KitchenDisplay = 'kitchen_display';
    case Inventory = 'inventory';
    case Delivery = 'delivery';
    case Loyalty = 'loyalty';
    case MultiBranch = 'multi_branch';
    case ApiAccess = 'api_access';
    case CustomBranding = 'custom_branding';
}

public static function canAccess(): bool
{
    return tenant()->hasFeature(PlanFeature::Inventory);
}
```

---

## 17. Development Phases

### Phase 1 — Foundation (Weeks 1–3)
- [ ] Project scaffolding (Laravel 13 + Filament v5)
- [ ] Multi-tenancy setup (stancl/tenancy + Filament tenant)
- [ ] Auth & role/permission system
- [ ] Super Admin panel (restaurant CRUD, plans)
- [ ] Basic tenant admin panel shell

### Phase 2 — Core Operations (Weeks 4–7)
- [ ] Menu Management (full CRUD with variants, modifiers, tags)
- [ ] Table Management & floor plans
- [ ] Order Management (create, status lifecycle, basic payments)
- [ ] POS interface (Livewire touch-friendly)

### Phase 3 — Kitchen & Inventory (Weeks 8–10)
- [ ] Kitchen Display System (Reverb real-time)
- [ ] Kitchen stations & order routing
- [ ] Inventory items & recipes
- [ ] Stock movements & auto-deduction
- [ ] Low stock alerts

### Phase 4 — Customers & Delivery (Weeks 11–13)
- [ ] Customer profiles & order history
- [ ] Loyalty points system
- [ ] Reservation system & waitlist
- [ ] Delivery zones & driver management
- [ ] Real-time delivery tracking

### Phase 5 — Online & Analytics (Weeks 14–16)
- [ ] Digital menu (public-facing)
- [ ] Online ordering flow
- [ ] QR code table ordering
- [ ] Analytics dashboard & reports
- [ ] Supplier & purchase management

### Phase 6 — Polish & Launch (Weeks 17–18)
- [ ] Notification system (email, SMS)
- [ ] PDF receipts & report exports
- [ ] Performance optimization
- [ ] Security audit
- [ ] Documentation & deployment

---

## 18. Useful Packages

| Package | Purpose |
|---|---|
| `stancl/tenancy` | Multi-tenancy backend |
| `laravel/cashier-stripe` | SaaS subscription billing |
| `stripe/stripe-php` | Stripe Connect + Terminal |
| `spatie/laravel-permission` | Roles & permissions |
| `bezhansalleh/filament-shield` | Auto-generate Filament permissions |
| `spatie/laravel-medialibrary` | File/media management |
| `spatie/laravel-activitylog` | Audit logging |
| `spatie/laravel-pdf` | PDF generation |
| `filament/spatie-laravel-media-library-plugin` | Filament media integration |
| `filament/spatie-laravel-settings-plugin` | Settings pages |
| `filament/spatie-laravel-tags-plugin` | Tag management |

---

> **References:** [Filament Docs](https://filamentphp.com/docs) · [Laravel 13 Docs](https://laravel.com/docs/13.x) · [stancl/tenancy Docs](https://tenancyforlaravel.com/docs) · [Stripe Docs](https://stripe.com/docs)
