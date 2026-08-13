# RestoOS — Enterprise Multi-Tenant SaaS Restaurant & POS Platform 🏔️🍲

**RestoOS** is a high-performance, omnichannel Multi-Tenant Restaurant SaaS and POS system built with **Laravel 13**, **Filament v5**, **Livewire 4**, and **Tailwind CSS v4**. 

Designed for both physical in-house dining and online digital storefronts, RestoOS powers multi-restaurant SaaS operations, kitchen touch displays (KDS), real-time order tracking, recipe ingredient inventory BOM deduction, and customer CRMs.

---

## 🚀 Key Modules & Capabilities

### 🏢 1. Super Admin SaaS Platform (`/super-admin`)
- **Multi-Tenant Administration**: Onboard, suspend, or configure tenant restaurants (`/super-admin/restaurants`).
- **SaaS Subscription Plans**: Tiered plan management (*Free, Starter, Pro, Enterprise*) with feature flag toggles (`PlanFeature`).
- **Financial Analytics & MRR**: Real-time Monthly Recurring Revenue (MRR) metrics widget and 6-month historical MRR growth line chart.
- **1-Click Tenant Panel Launch**: Instantly launch and inspect any restaurant's admin dashboard without asking for login credentials.
- **System Audit Logs**: Platform-wide security audit trail monitoring model mutations and admin activities (`ActivityLogResource`).
- **Role-Based Access Control (RBAC)**: Visually manage roles and permissions (`RoleResource`).

### 🍕 2. Tenant Restaurant Administration (`/admin/{tenant:slug}`)
- **Menu Management**: Categories, dish variants (*sizes/proteins*), modifier groups (*toppings/spice levels*), and image uploads.
- **Dining Room Table Management**: Table capacity, dining sections (*Main Dining, Bar, Terrace*), status badges (*Available, Occupied, Reserved*), and floor plan coordinates.
- **Order Lifecycle POS**: Order flow (*Pending ➔ Confirmed ➔ Preparing ➔ Ready ➔ Served/Delivered ➔ Completed*), tax, tip, discount, subtotal, and total math.
- **Inventory & Recipe Stock Deduction**: Ingredient catalog, low-stock alerts, stock adjustments, and automatic recipe BOM stock deduction upon order completion.
- **Suppliers & Purchase Orders**: Vendor catalog, PO creation, and inventory receiving logs.
- **Customer CRM & Loyalty**: Lifetime order count, lifetime spend tracking, dietary preferences, and allergen alerts.
- **Analytics Widgets**: Daily Revenue, Order Volume, AOV (Average Order Value), and 7-Day Revenue Trend Line Chart.

### 👨‍🍳 3. Kitchen Display System (KDS) Touch Panel
- **High-Contrast Touch UI**: Designed for kitchen touch monitors (`/admin/{tenant}/kitchen-display-system`).
- **Urgency Glow Timers**: 
  - 🟢 **Fresh Tickets (< 8 mins)**: Emerald glow
  - 🟡 **Waiting Tickets (8 - 14 mins)**: Amber glow
  - 🔴 **Delayed Tickets (15+ mins)**: Pulsing red border + warning alert icon
- **Touch Bump Buttons**: Large touch-friendly action buttons (*`🔥 START COOKING`* & *`✅ MARK READY & BUMP`*).
- **Auto-Poll Engine**: 5-second automatic Livewire polling (`wire:poll.5s`).
- **Auto Inventory Deduction**: Bumping an order to *Ready* automatically calculates and deducts recipe ingredient stock.

### 📱 4. Public Customer Digital Menu & Order Tracker
- **Digital Storefront (`/{tenant}/menu`)**: Mobile-first responsive digital menu with sticky category pills, dish descriptions, variants, and prices in **Myanmar Kyat (MMK)**.
- **Real-Time Order Tracker (`/{tenant}/order/{orderNumber}/track`)**: Live customer tracking progress bar showing order status.

---

## 🇲🇲 Myanmar Regional Localization
- **Default Country**: `MM` (*Myanmar / Burma*)
- **Default Timezone**: `Asia/Yangon` (*MMT, UTC+6:30*)
- **Default Currency**: `MMK` (*Myanmar Kyat*)
- **State/Region Selector**: Searchable dropdown with all 15 States, Regions, and Union Territory of Myanmar.
- **Sample Dataset**: Pre-seeded with authentic **Kachin Native Kitchen** dishes (*Kachin Shat Jam, Kachin Beef Curry with Sour Bamboo Shoots, Kachin Pala Steamed Fish in Banana Leaf, Si Hkak Beef Herb Salad, Kachin Wild Herbal Tea*).

---

## 🛠️ Technology Stack

| Component | Technology / Package |
|---|---|
| **Framework** | Laravel 13 (PHP 8.4) |
| **Admin Panels** | Filament v5 |
| **Frontend & Logic** | Livewire 4, Tailwind CSS v4 |
| **Multi-Tenancy** | `stancl/tenancy` v3 (Hybrid single-database tenant isolation) |
| **Security & RBAC** | `spatie/laravel-permission` |
| **System Audit Logs** | `spatie/laravel-activitylog` |
| **AI Integration** | `laravel/boost` |

---

## 🔑 Login Credentials & Demo Access

### 1. Super Admin Panel (Platform SaaS Management)
- **URL**: [http://127.0.0.1:8000/super-admin](http://127.0.0.1:8000/super-admin)
- **Email**: `admin@platform.com`
- **Password**: `password`

### 2. Tenant Admin Panel (Restaurant Operations)
- **URL**: [http://127.0.0.1:8000/admin/kachin-kitchen](http://127.0.0.1:8000/admin/kachin-kitchen)
- **Email**: `manager@kachinkitchen.com`
- **Password**: `password`

### 3. Kitchen Display System (KDS)
- **URL**: [http://127.0.0.1:8000/admin/kachin-kitchen/kitchen-display-system](http://127.0.0.1:8000/admin/kachin-kitchen/kitchen-display-system)

### 4. Customer Public Digital Menu
- **URL**: [http://127.0.0.1:8000/kachin-kitchen/menu](http://127.0.0.1:8000/kachin-kitchen/menu)

---

## ⚡ Quick Setup & Installation

```bash
# 1. Clone the repository
git clone https://github.com/your-org/laravel-filament.git
cd laravel-filament

# 2. Install PHP dependencies
composer install

# 3. Setup environment configuration
cp .env.example .env
php artisan key:generate

# 4. Run database migrations and seeders
php artisan migrate:fresh --seed

# 5. Build assets and run local dev server
npm run build
php artisan serve
```

---

## 🧪 Testing

Execute the complete automated PHPUnit test suite covering accounting math, KDS live bumps, public ordering, and resource CRUD operations:

```bash
php artisan test
```

All **12 test suites (71 assertions)** pass clean with **0 errors**.

---

## 📄 License
This project is open-sourced software licensed under the [MIT license](LICENSE).
