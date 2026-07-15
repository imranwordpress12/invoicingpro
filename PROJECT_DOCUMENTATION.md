# InvoicingPro — Complete Project Documentation

> **Reverse-Engineered from Source Code** | Generated: July 10, 2026
> This document serves as the **single source of truth** for the InvoicingPro project. It was produced by exhaustive analysis of every file in the codebase.

---

## Table of Contents

1. [Project Overview & Purpose](#1-project-overview--purpose)
2. [Technology Stack & Dependencies](#2-technology-stack--dependencies)
3. [Folder & File Structure](#3-folder--file-structure)
4. [Application Architecture](#4-application-architecture)
5. [Database Schema, Relationships & Migrations](#5-database-schema-relationships--migrations)
6. [Models & Relationships](#6-models--relationships)
7. [Controllers & Responsibilities](#7-controllers--responsibilities)
8. [Services, Helpers & Custom Classes](#8-services-helpers--custom-classes)
9. [Middleware](#9-middleware)
10. [Routes — Web & API](#10-routes--web--api)
11. [Authentication & Authorization Flow](#11-authentication--authorization-flow)
12. [User Roles & Permissions](#12-user-roles--permissions)
13. [Complete Business Logic](#13-complete-business-logic)
14. [Module & Feature Workflows](#14-module--feature-workflows)
15. [Frontend Architecture](#15-frontend-architecture)
16. [UI Pages & Navigation Flow](#16-ui-pages--navigation-flow)
17. [Forms, Validations & Request Lifecycle](#17-forms-validations--request-lifecycle)
18. [API Endpoints & FBR Integration](#18-api-endpoints--fbr-integration)
19. [Background Jobs, Queues & Scheduled Tasks](#19-background-jobs-queues--scheduled-tasks)
20. [Notifications System](#20-notifications-system)
21. [Storage, File Uploads & Media](#21-storage-file-uploads--media)
22. [Environment Variables](#22-environment-variables)
23. [Error Handling & Logging](#23-error-handling--logging)
24. [Security Mechanisms](#24-security-mechanisms)
25. [Coding Patterns & Architectural Decisions](#25-coding-patterns--architectural-decisions)
26. [Technical Debt, TODOs & Incomplete Features](#26-technical-debt-todos--incomplete-features)
27. [Potential Bugs & Inconsistencies](#27-potential-bugs--inconsistencies)
28. [Suggestions for Improvements](#28-suggestions-for-improvements)
29. [Deployment Requirements](#29-deployment-requirements)
30. [Installation & Setup Guide](#30-installation--setup-guide)
31. [Application Workflow Walkthrough](#31-application-workflow-walkthrough)

---

## 1. Project Overview & Purpose

**InvoicingPro** (internally named "Invoice ERP") is a **multi-tenant SaaS invoicing platform** built on Laravel 12. It serves two distinct user types:

| Actor | Purpose |
|-------|---------|
| **Super Admin** | Platform operator who manages companies, payments, subscriptions, and system settings |
| **Company** | A tenant (business) that creates sales invoices, manages customers/items, and submits invoices to Pakistan's **FBR (Federal Board of Revenue)** IRIS system |

### Core Business Domain

The platform is designed for Pakistani businesses that need to:
1. Create and submit **sales tax invoices** to the FBR via their API gateway
2. Manage customers, products/items, and sales invoice lifecycle
3. Handle subscription billing (Starter/Professional/Enterprise plans)
4. Track payments and billing cycles

### Key Distinguishing Features

- **Dual Invoice System**: Platform-level subscription invoices (SaaS billing) AND company-level sales invoices (FBR tax compliance)
- **FBR IRIS Integration**: Direct API integration with Pakistan's Federal Board of Revenue for sales tax invoice submission
- **Multi-Guard Authentication**: Separate login flows for Super Admin and Company users
- **Subscription Lifecycle Management**: Full trial → active → payment_due → grace_period → suspended → expired lifecycle
- **Custom RBAC**: Role-based access control with granular permissions per module

---

## 2. Technology Stack & Dependencies

### Backend

| Component | Technology | Version |
|-----------|-----------|---------|
| **Framework** | Laravel | 12.x |
| **Language** | PHP | ^8.2 |
| **Database** | MySQL | (via Laragon) |
| **PDF Generation** | barryvdh/laravel-dompdf | ^3.1 |
| **Task Runner** | Laravel Tinker | ^2.10.1 |

### Frontend

| Component | Technology | Version |
|-----------|-----------|---------|
| **CSS Framework** | Bootstrap (CDN) | 5.3.3 |
| **Icons** | Bootstrap Icons (CDN) | 1.11.3 |
| **Charts** | Chart.js (CDN) | 4.4.1 |
| **Alerts/Confirmations** | SweetAlert2 (CDN) | latest |
| **Build Tool** | Vite | ^6.0.11 |
| **CSS Build** | Tailwind CSS v4 | ^4.0.0 (welcome page only) |
| **HTTP Client** | Axios | ^1.7.4 |
| **Template Engine** | Blade | (Laravel built-in) |

### Dev Dependencies

| Package | Version | Purpose |
|---------|---------|---------|
| fakerphp/faker | ^1.23 | Test data generation |
| laravel/pail | ^1.2.2 | Real-time log viewer |
| laravel/pint | ^1.13 | Code style fixer |
| laravel/sail | ^1.41 | Docker dev environment |
| mockery/mockery | ^1.6 | Testing mocks |
| nunomaduro/collision | ^8.6 | CLI error reporting |
| phpunit/phpunit | ^11.5.3 | Unit testing |
| concurrently | ^9.0.1 | Parallel dev scripts |

> [!IMPORTANT]
> **No Spatie Permission, No Sanctum, No Breeze** — Despite what an old README.md suggested, the actual codebase uses a **custom RBAC system** with its own `roles`, `permissions`, `role_permission`, and `user_roles` tables. The README.md in the repo is the **default Laravel README**, not a custom project README.

---

## 3. Folder & File Structure

```
invoicingpro/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php              # Base abstract controller
│   │   │   ├── Admin/                       # EMPTY (admin layer removed)
│   │   │   ├── Company/                     # 14 controllers for company portal
│   │   │   │   ├── AccountController.php
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── BillingController.php
│   │   │   │   ├── ComplianceController.php
│   │   │   │   ├── CustomerController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── InvoiceController.php    # Subscription invoices
│   │   │   │   ├── ItemController.php
│   │   │   │   ├── NotificationController.php
│   │   │   │   ├── PasswordController.php
│   │   │   │   ├── PaymentController.php
│   │   │   │   ├── ProfileController.php
│   │   │   │   ├── SalesInvoiceController.php  # FBR sales invoices
│   │   │   │   └── SubscriptionController.php
│   │   │   └── SuperAdmin/                  # 7 controllers for super admin panel
│   │   │       ├── AuditLogController.php
│   │   │       ├── AuthController.php
│   │   │       ├── CompanyController.php
│   │   │       ├── DashboardController.php
│   │   │       ├── NotificationSettingsController.php
│   │   │       ├── PasswordController.php
│   │   │       └── PaymentController.php
│   │   └── Middleware/                      # 6 custom middleware
│   │       ├── AuditLoggerMiddleware.php
│   │       ├── CheckPermission.php
│   │       ├── CheckRole.php
│   │       ├── CompanyMiddleware.php
│   │       ├── CompanySuspendedMiddleware.php
│   │       └── SuperAdminMiddleware.php
│   ├── Jobs/                                # 5 queued jobs
│   │   ├── CleanupLogsJob.php
│   │   ├── GenerateMonthlyInvoicesJob.php
│   │   ├── SendPaymentReminderJob.php
│   │   ├── SendTrialEndingReminderJob.php
│   │   └── SuspendOverdueCompaniesJob.php
│   ├── Models/                              # 16 Eloquent models
│   │   ├── AppNotification.php
│   │   ├── AuditLog.php
│   │   ├── Company.php                      # Auth + Tenant (198 lines)
│   │   ├── Customer.php
│   │   ├── Invoice.php                      # Platform billing invoices
│   │   ├── Item.php
│   │   ├── Payment.php
│   │   ├── Permission.php
│   │   ├── Role.php
│   │   ├── SalesInvoice.php                 # FBR sales invoices
│   │   ├── SalesInvoiceItem.php
│   │   ├── Setting.php
│   │   ├── Subscription.php
│   │   ├── SubscriptionPlan.php
│   │   ├── SuperAdmin.php
│   │   └── User.php
│   ├── Notifications/                       # 7 email notifications
│   │   ├── CompanyReactivatedNotification.php
│   │   ├── CompanySuspendedNotification.php
│   │   ├── InvoiceGeneratedNotification.php
│   │   ├── PaymentReminderNotification.php
│   │   ├── PaymentSuccessNotification.php
│   │   ├── TrialEndingNotification.php
│   │   └── WelcomeNotification.php
│   ├── Policies/                            # 4 authorization policies
│   │   ├── CompanyPolicy.php
│   │   ├── InvoicePolicy.php
│   │   ├── PaymentPolicy.php
│   │   └── SubscriptionPlanPolicy.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── Services/                            # 5 service classes
│       ├── AuditLogService.php
│       ├── BillingService.php
│       ├── InvoiceService.php
│       ├── NotificationService.php
│       └── SalesInvoiceStatsService.php
├── bootstrap/
│   ├── app.php                              # Middleware registration
│   └── providers.php
├── config/                                  # 10 config files
│   ├── app.php
│   ├── auth.php                             # 3 guards: web, super_admin, company
│   ├── cache.php
│   ├── database.php
│   ├── filesystems.php
│   ├── logging.php
│   ├── mail.php
│   ├── queue.php
│   ├── services.php
│   └── session.php
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/                          # 15 migration files
│   └── seeders/                             # 6 seeder files
│       ├── DatabaseSeeder.php
│       ├── SuperAdminSeeder.php
│       ├── SubscriptionPlanSeeder.php
│       ├── RolePermissionSeeder.php
│       ├── CompanySeeder.php
│       └── SettingsSeeder.php
├── resources/
│   ├── css/app.css                          # Tailwind v4 (welcome page only)
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js                     # Axios setup
│   └── views/                               # 37 Blade templates
│       ├── auth/                            # 2 login pages
│       ├── components/                      # 2 reusable components
│       ├── layouts/                         # 6 layout files
│       ├── company/                         # 21 company views
│       └── super-admin/                     # 6 super admin views
├── routes/
│   ├── web.php                              # 83 lines, 2 route groups
│   ├── api.php                              # FBR API gateway routes
│   └── console.php                          # 6 scheduled tasks
├── public/
│   ├── .htaccess
│   ├── favicon.ico
│   ├── index.php
│   └── robots.txt
└── tests/
    ├── Unit/
    └── Feature/
```

> [!NOTE]
> **Directories that do NOT exist** (confirmed absent): `app/Repositories/`, `app/Traits/`, `app/Helpers/`, `app/Events/`, `app/Listeners/`, `app/Mail/`, `app/Console/`, `app/Exceptions/`, `app/Rules/`, `app/Http/Requests/`, `app/Http/Resources/`. No `helpers.php` autoloaded file exists.

---

## 4. Application Architecture

### High-Level Architecture Diagram

```mermaid
graph TB
    subgraph "Clients"
        SA["Super Admin<br/>(Browser)"]
        CO["Company User<br/>(Browser)"]
        FBR_EXT["FBR IRIS API<br/>(External)"]
    end

    subgraph "Web Layer"
        MW_SA["SuperAdmin Middleware"]
        MW_CO["Company Middleware"]
        MW_SUS["Suspended Middleware"]
        MW_AUDIT["Audit Logger"]
        MW_PERM["Permission Check"]
    end

    subgraph "Controller Layer"
        SA_CTRL["SuperAdmin Controllers (7)"]
        CO_CTRL["Company Controllers (14)"]
        API_CTRL["API Routes (FBR)"]
    end

    subgraph "Service Layer"
        BILL_SVC["BillingService"]
        INV_SVC["InvoiceService"]
        NOTIF_SVC["NotificationService"]
        AUDIT_SVC["AuditLogService"]
        STATS_SVC["SalesInvoiceStatsService"]
    end

    subgraph "Data Layer"
        MODELS["16 Eloquent Models"]
        DB[(MySQL Database)]
    end

    subgraph "Background"
        QUEUE["Queue Worker"]
        JOBS["5 Scheduled Jobs"]
        SCHED["Laravel Scheduler"]
    end

    SA --> MW_SA --> MW_AUDIT --> SA_CTRL
    CO --> MW_CO --> MW_SUS --> MW_AUDIT --> CO_CTRL
    CO_CTRL --> API_CTRL --> FBR_EXT

    SA_CTRL --> BILL_SVC
    SA_CTRL --> NOTIF_SVC
    CO_CTRL --> STATS_SVC
    CO_CTRL --> BILL_SVC

    BILL_SVC --> INV_SVC
    BILL_SVC --> NOTIF_SVC

    SA_CTRL --> MODELS
    CO_CTRL --> MODELS
    BILL_SVC --> MODELS
    MODELS --> DB

    SCHED --> JOBS --> QUEUE
    JOBS --> BILL_SVC
    JOBS --> NOTIF_SVC
    JOBS --> INV_SVC
```

### Architectural Patterns

| Pattern | Implementation |
|---------|---------------|
| **Multi-tenancy** | Company model acts as both authenticatable AND tenant. All business data scoped by `company_id` |
| **Service Layer** | Business logic extracted into 5 service classes, injected via constructor DI |
| **Multi-Guard Auth** | Three Laravel auth guards: `web` (unused), `super_admin`, `company` |
| **Custom RBAC** | Own `roles`/`permissions` tables with pivot relationships (not Spatie) |
| **Polymorphic Relations** | `AppNotification` and `AuditLog` use morphTo for both SuperAdmin and Company |
| **Inline Validation** | All validation done inline in controllers (no Form Request classes) |
| **Terminable Middleware** | Audit logging uses `terminate()` to log after response is sent |
| **Observer-like Pattern** | Model `boot()` methods on `SalesInvoiceItem` for auto-calculations |

### Request Lifecycle

```mermaid
sequenceDiagram
    participant Browser
    participant Middleware
    participant Controller
    participant Service
    participant Model
    participant Database
    participant AuditLog

    Browser->>Middleware: HTTP Request
    Middleware->>Middleware: Auth Guard Check
    Middleware->>Middleware: Suspended Check
    Middleware->>Controller: Pass Request
    Controller->>Controller: Inline Validation
    Controller->>Service: Business Logic
    Service->>Model: Eloquent Operations
    Model->>Database: SQL Queries
    Database-->>Model: Results
    Model-->>Service: Eloquent Objects
    Service-->>Controller: Processed Data
    Controller-->>Browser: View/Redirect
    Middleware->>AuditLog: terminate() - Log Action
```

---

## 5. Database Schema, Relationships & Migrations

### 5.1 Migration Execution Order (15 files)

| # | Migration | Tables Created |
|---|-----------|---------------|
| 1 | `0001_01_01_000000_create_users_table` | `users`, `password_reset_tokens`, `sessions` |
| 2 | `0001_01_01_000001_create_cache_table` | `cache`, `cache_locks` |
| 3 | `0001_01_01_000002_create_jobs_table` | `jobs`, `job_batches`, `failed_jobs` |
| 4 | `2025_01_01_000001_create_super_admins_table` | `super_admins`, `super_admin_password_reset_tokens` |
| 5 | `2025_01_01_000002_create_admins_table` | `admins`, `admin_password_reset_tokens` (**later dropped**) |
| 6 | `2025_01_01_000003_create_subscription_plans_table` | `subscription_plans` |
| 7 | `2025_01_01_000004_create_companies_table` | `companies`, `company_password_reset_tokens` |
| 8 | `2025_01_01_000005_create_rbac_tables` | `roles`, `permissions`, `role_permission`, `user_roles` |
| 9 | `2025_01_01_000006_create_subscriptions_table` | `subscriptions` |
| 10 | `2025_01_01_000007_create_invoices_table` | `invoices` (platform billing) |
| 11 | `2025_01_01_000008_create_payments_table` | `payments` |
| 12 | `2025_01_01_000009_create_notifications_audit_settings_tables` | `app_notifications`, `audit_logs`, `settings` |
| 13 | `2025_01_01_000010_create_sales_invoice_tables` | `customers`, `items`, `sales_invoices`, `sales_invoice_items` |
| 14 | `2025_01_01_000011_add_fbr_credentials_to_companies_table` | Alters `companies` (+FBR fields) |
| 15 | `2025_01_01_000012_remove_admin_from_system` | **Drops** `admins`, `admin_password_reset_tokens`; removes FK from companies |

### 5.2 Complete Entity-Relationship Diagram

```mermaid
erDiagram
    SUPER_ADMINS {
        bigint id PK
        string name
        string email UK
        string password
        string profile_image
        boolean is_active
        timestamp email_verified_at
        timestamps created_updated
        softDeletes deleted_at
    }

    SUBSCRIPTION_PLANS {
        bigint id PK
        string name
        string slug UK
        text description
        decimal monthly_price
        decimal yearly_price
        int trial_days
        bigint storage_limit
        int user_limit
        int branch_limit
        int invoice_limit
        int api_limit
        json features
        boolean is_active
        boolean is_custom
        int sort_order
        softDeletes deleted_at
    }

    COMPANIES {
        bigint id PK
        bigint subscription_plan_id FK
        string name
        string slug UK
        string email UK
        string phone
        string password
        string profile_image
        string logo
        string business_name
        string business_type
        string tax_number
        string registration_number
        text address
        string city
        string state
        string country
        string postal_code
        string website
        text description
        string owner_name
        string owner_email
        string owner_phone
        enum status
        enum billing_cycle
        timestamp trial_ends_at
        timestamp subscription_starts_at
        timestamp subscription_ends_at
        timestamp next_billing_date
        timestamp suspended_at
        string suspension_reason
        text fbr_secret_key
        string fbr_token_id
        string fbr_ntn_number
        string fbr_id_card
        softDeletes deleted_at
    }

    SUBSCRIPTIONS {
        bigint id PK
        bigint company_id FK
        bigint subscription_plan_id FK
        enum status
        enum billing_cycle
        decimal price
        string currency
        timestamp trial_ends_at
        timestamp starts_at
        timestamp ends_at
        timestamp cancelled_at
        text cancellation_reason
        json metadata
        softDeletes deleted_at
    }

    ROLES {
        bigint id PK
        string name UK
        string slug UK
        text description
        string guard
        boolean is_system
        softDeletes deleted_at
    }

    PERMISSIONS {
        bigint id PK
        string name UK
        string slug UK
        string module
        text description
        string guard
    }

    INVOICES {
        bigint id PK
        string invoice_number UK
        bigint company_id FK
        bigint subscription_plan_id FK
        bigint subscription_id FK
        enum status
        enum billing_period
        decimal subtotal
        decimal tax_rate
        decimal tax_amount
        decimal discount
        decimal total
        string currency
        text notes
        date issue_date
        date due_date
        timestamp paid_at
        date billing_period_start
        date billing_period_end
        boolean is_recurring
        softDeletes deleted_at
    }

    PAYMENTS {
        bigint id PK
        bigint company_id FK
        bigint invoice_id FK
        bigint subscription_plan_id FK
        string reference_number UK
        enum status
        decimal amount
        decimal tax
        string currency
        string payment_gateway
        string transaction_id
        json gateway_response
        timestamp paid_at
        timestamp due_date
        text notes
        softDeletes deleted_at
    }

    CUSTOMERS {
        bigint id PK
        bigint company_id FK
        string business_name
        string contact_person
        string email
        string phone
        string ntn_cnic
        string strn
        string registration_type
        string province
        text address
        enum status
        softDeletes deleted_at
    }

    ITEMS {
        bigint id PK
        bigint company_id FK
        string item_code
        string name
        string item_type
        string hs_code
        string sale_type
        string uom
        decimal rate
        decimal purchase_price
        decimal sale_price
        enum status
        softDeletes deleted_at
    }

    SALES_INVOICES {
        bigint id PK
        bigint company_id FK
        bigint customer_id FK
        string invoice_reference_no
        string fbr_invoice_number
        enum invoice_type
        date invoice_date
        enum status
        text fbr_response
        string buyer_ntn_cnic
        string buyer_business_name
        text buyer_address
        string buyer_registration_type
        string buyer_province
        string buyer_strn
        decimal total_excl_st
        decimal total_sales_tax
        decimal total_further_tax
        decimal total_discount
        decimal total_amount
        string currency
        timestamp submitted_at
        softDeletes deleted_at
    }

    SALES_INVOICE_ITEMS {
        bigint id PK
        bigint sales_invoice_id FK
        bigint item_id FK
        string sale_type
        string hs_code
        string product_description
        decimal rate
        string uom
        decimal price_per_unit
        decimal quantity
        decimal value_sales_excl_st
        decimal sales_tax
        decimal further_tax
        decimal fixed_retail_price
        decimal st_withheld_at_source
        decimal extra_tax
        decimal fed_payable
        decimal discount
        decimal total_sales_value
        string sro_schedule_no
        string sro_item_sr_no
    }

    APP_NOTIFICATIONS {
        bigint id PK
        string notifiable_type
        bigint notifiable_id
        string type
        string title
        text message
        string icon
        string color
        string action_url
        string action_text
        timestamp read_at
    }

    AUDIT_LOGS {
        bigint id PK
        string actor_type
        bigint actor_id
        string actor_name
        string actor_email
        string entity_type
        bigint entity_id
        string action
        json old_values
        json new_values
        text description
        string ip_address
        string user_agent
        string browser
        string device
        string url
        string method
    }

    SETTINGS {
        bigint id PK
        string key UK
        text value
        string type
        string group
        string label
        text description
        boolean is_public
    }

    SUBSCRIPTION_PLANS ||--o{ COMPANIES : "has many"
    SUBSCRIPTION_PLANS ||--o{ SUBSCRIPTIONS : "has many"
    COMPANIES ||--o{ SUBSCRIPTIONS : "has many"
    COMPANIES ||--o{ INVOICES : "has many"
    COMPANIES ||--o{ PAYMENTS : "has many"
    COMPANIES ||--o{ CUSTOMERS : "has many"
    COMPANIES ||--o{ ITEMS : "has many"
    COMPANIES ||--o{ SALES_INVOICES : "has many"
    COMPANIES }o--o{ ROLES : "user_roles pivot"
    ROLES }o--o{ PERMISSIONS : "role_permission pivot"
    INVOICES ||--o| PAYMENTS : "has one"
    INVOICES }o--|| SUBSCRIPTIONS : "belongs to"
    CUSTOMERS ||--o{ SALES_INVOICES : "has many"
    SALES_INVOICES ||--o{ SALES_INVOICE_ITEMS : "has many"
    ITEMS ||--o{ SALES_INVOICE_ITEMS : "referenced by"
```

### 5.3 Table Details — Status Enums

**companies.status:**
```
trial → active → payment_due → grace_period → suspended → expired → cancelled
```

**invoices.status** (platform billing):
```
draft → issued → paid → overdue → cancelled
```

**sales_invoices.status** (FBR):
```
draft → submitted → successful → failed
```

**payments.status:**
```
pending → paid → failed → refunded → overdue
```

**subscriptions.status:**
```
trial → active → cancelled → expired → past_due
```

### 5.4 Seeders

| Seeder | Purpose | Key Data |
|--------|---------|----------|
| `SuperAdminSeeder` | Creates platform operator | `superadmin@system.com` / `password` |
| `SubscriptionPlanSeeder` | Creates 4 plans | Starter ($19/mo), Professional ($49/mo), Enterprise ($149/mo), Custom |
| `RolePermissionSeeder` | Creates RBAC | 15 permission modules, 4 roles (Owner, Manager, Accountant, Staff) |
| `CompanySeeder` | Creates demo tenants | Acme Corp (`company@demo.com`), Globex Industries (`globex@demo.com`) |
| `SettingsSeeder` | Creates system settings | 11 settings across general, billing, notifications groups |

---

## 6. Models & Relationships

### 6.1 Model Relationship Map

```mermaid
graph LR
    subgraph "Auth Models"
        SA[SuperAdmin]
        CO[Company]
        US[User]
    end

    subgraph "SaaS Billing"
        SP[SubscriptionPlan]
        SUB[Subscription]
        INV[Invoice]
        PAY[Payment]
    end

    subgraph "Business Data"
        CU[Customer]
        IT[Item]
        SI[SalesInvoice]
        SII[SalesInvoiceItem]
    end

    subgraph "RBAC"
        RO[Role]
        PE[Permission]
    end

    subgraph "System"
        AN[AppNotification]
        AL[AuditLog]
        SE[Setting]
    end

    CO -->|belongsTo| SP
    CO -->|hasMany| SUB
    CO -->|hasMany| INV
    CO -->|hasMany| PAY
    CO -->|hasMany| CU
    CO -->|hasMany| IT
    CO -->|hasMany| SI
    CO -->|belongsToMany| RO

    SP -->|hasMany| SUB
    SUB -->|belongsTo| CO
    SUB -->|belongsTo| SP

    INV -->|belongsTo| CO
    INV -->|hasOne| PAY
    PAY -->|belongsTo| INV
    PAY -->|belongsTo| CO

    CU -->|hasMany| SI
    SI -->|hasMany| SII
    SII -->|belongsTo| IT

    RO -->|belongsToMany| PE

    SA -->|morphMany| AN
    CO -->|morphMany| AN
    SA -->|morphMany| AL
    CO -->|morphMany| AL
```

### 6.2 Model Details

#### `Company` (198 lines — largest model)

The **Company** model is the most critical in the system. It serves as both an **Authenticatable** (login entity) and a **Tenant** (data scope boundary).

- **Extends**: `Authenticatable`
- **Traits**: `HasFactory`, `Notifiable`, `SoftDeletes`
- **Guard**: `company`
- **Key Fields**: 35+ fillable fields including FBR credentials
- **Casts**: `fbr_secret_key` → `encrypted`, datetime fields, `password` → `hashed`

**Relationships:**
| Relation | Type | Target |
|----------|------|--------|
| `subscriptionPlan()` | belongsTo | SubscriptionPlan |
| `subscriptions()` | hasMany | Subscription |
| `activeSubscription()` | hasOne (latest active) | Subscription |
| `invoices()` | hasMany | Invoice |
| `payments()` | hasMany | Payment |
| `customers()` | hasMany | Customer |
| `items()` | hasMany | Item |
| `salesInvoices()` | hasMany | SalesInvoice |
| `roles()` | belongsToMany (via `user_roles`) | Role |
| `auditLogs()` | morphMany | AuditLog |
| `notifications()` | morphMany | AppNotification |

**Key Methods:**
- `isActive()`, `isSuspended()`, `isOnTrial()`, `isTrialExpired()`, `isPaymentDue()`
- `canAccessOperationalFeatures()` — checks operational status
- `hasPermission($slug)` — checks via assigned roles
- `hasRole($slug)`, `hasAnyRole($slugs[])`
- `getAvatarUrlAttribute()` — returns logo or ui-avatars.com fallback
- `getStatusBadgeAttribute()` — returns HTML badge

**Scopes**: `scopeActive`, `scopeSuspended`, `scopeOnTrial`, `scopeDueForBilling`

#### `SalesInvoice` — FBR Invoice Model

**Key Methods:**
- `isDraft()` — checks if status is draft
- `recalculateTotals()` — sums all line item columns
- `getStatusBadgeAttribute()` — color-coded HTML badge

#### `SalesInvoiceItem` — Line Item Model

**Static Helper:**
- `calculateFromInput($data)` — calculates `value_sales_excl_st`, `sales_tax`, `total_sales_value` from `quantity`, `price_per_unit`, `rate`, `discount`, `further_tax`

#### `Invoice` — Platform Billing Invoice

- `isPaid()`, `isOverdue()`
- `getStatusBadgeAttribute()`
- **Scopes**: `scopePaid`, `scopeOverdue`, `scopePending`

#### `Setting` — Key-Value Store

- `Setting::get($key, $default)` — type-aware retrieval (boolean/integer/json/string)
- `Setting::set($key, $value)` — updateOrCreate wrapper

---

## 7. Controllers & Responsibilities

### 7.1 Company Controllers (14)

| Controller | Responsibility | Key Methods |
|-----------|---------------|-------------|
| `AuthController` | Company login/logout | `showLogin()`, `login()`, `logout()` |
| `DashboardController` | FBR invoice stats dashboard | `index()` — uses SalesInvoiceStatsService |
| `SalesInvoiceController` | FBR sales invoice CRUD | `submitted()`, `drafts()`, `create()`, `store()`, `bulk()`, `bulkProcess()`, `downloadTemplate()`, `show()` |
| `CustomerController` | Customer CRUD | Full CRUD with search, pagination |
| `ItemController` | Item/product CRUD | Full CRUD with search, pagination |
| `AccountController` | Billing overview | `billing()` — loads plan, invoices, payments |
| `BillingController` | Pending invoices | `index()` — shows pending billing invoices |
| `InvoiceController` | Subscription invoice view | `index()`, `show()`, `download()` — PDF generation |
| `PaymentController` | Payment processing | `index()`, `create()`, `store()`, `export()` — CSV export |
| `SubscriptionController` | Plan management | `index()`, `upgrade()` — uses BillingService |
| `ProfileController` | Company profile | `edit()`, `update()` — 17 validated fields |
| `PasswordController` | Password change | `edit()`, `update()` — hash verification |
| `NotificationController` | In-app notifications | `index()`, `markRead()`, `markAllRead()` |
| `ComplianceController` | FBR compliance info | `index()` — static compliance page |

### 7.2 Super Admin Controllers (7)

| Controller | Responsibility | Key Methods |
|-----------|---------------|-------------|
| `AuthController` | Super admin login/logout | `showLogin()`, `login()`, `logout()` |
| `DashboardController` | Platform stats | `index()` — company count, payment stats |
| `CompanyController` | Company management | Full CRUD with BillingService + NotificationService |
| `PaymentController` | Payment management | `index()`, `updateStatus()` — pending/paid/refunded |
| `NotificationSettingsController` | Notification config | `index()`, `update()` — expiry email settings |
| `PasswordController` | Password change | `edit()`, `update()` |
| `AuditLogController` | Audit trail | `index()` — searchable, paginated |

> [!NOTE]
> **No Form Request classes exist.** All validation is done inline in controllers using `$request->validate()`. This is consistent across the entire codebase.

---

## 8. Services, Helpers & Custom Classes

### 8.1 Service Classes

#### `BillingService` — Central Billing Orchestrator

**Dependencies**: `InvoiceService`, `NotificationService` (constructor injection)

| Method | Purpose |
|--------|---------|
| `createSubscription(Company, Plan, cycle)` | Creates subscription, cancels old ones, updates company status |
| `generateInvoice(Company)` | Delegates to InvoiceService |
| `processPayment(Invoice, data)` | Creates payment, marks invoice paid, reactivates if needed |
| `suspendCompany(Company, reason)` | Suspends company, sends notification |
| `reactivateCompany(Company)` | Restores company to active, extends subscription |
| `moveToGracePeriod(Company)` | Transitions to grace_period, sends reminder |

#### `InvoiceService` — Platform Invoice Generation

| Method | Purpose |
|--------|---------|
| `generateInvoiceNumber()` | Format: `INV-{YEAR}-{000001}` |
| `generate(Company)` | Creates billing invoice from subscription plan price |
| `markOverdueInvoices()` | Batch-marks overdue invoices, transitions companies to payment_due |

#### `NotificationService` — Dual Notification System

Creates **both** email notifications AND in-app `AppNotification` records:

| Method | Email Notification | In-App Type |
|--------|--------------------|-------------|
| `notifyWelcome()` | WelcomeNotification | `welcome` |
| `notifyTrialEnding()` | TrialEndingNotification | `trial_ending` |
| `notifyInvoiceGenerated()` | InvoiceGeneratedNotification | `invoice_generated` |
| `notifyPaymentReminder()` | PaymentReminderNotification | `payment_reminder` |
| `notifyPaymentSuccess()` | PaymentSuccessNotification | `payment_success` |
| `notifyCompanySuspended()` | CompanySuspendedNotification | `suspended` |
| `notifyCompanyReactivated()` | CompanyReactivatedNotification | `reactivated` |

#### `AuditLogService` — Activity Tracking

| Method | Purpose |
|--------|---------|
| `log()` | Creates audit log entry with actor, entity, action, IP, user agent, browser, device |
| `logFromRequest()` | Auto-logs from HTTP request with inferred action (POST→create, etc.) |
| `parseUserAgent()` | Extracts browser (Chrome/Firefox/Safari/Edge) and device (Desktop/Mobile/Tablet) |

#### `SalesInvoiceStatsService` — Dashboard Analytics

| Method | Purpose |
|--------|---------|
| `dashboardStats(Company, from, to)` | Returns total/successful/failed counts+amounts, daily breakdowns |

### 8.2 No Helper Files

There is **no `helpers.php`** file and no autoloaded helper functions. The `Setting::get()` static method serves as the primary settings accessor.

---

## 9. Middleware

### 9.1 Middleware Registration (bootstrap/app.php)

```php
$middleware->alias([
    'super_admin' => SuperAdminMiddleware::class,
    'company'     => CompanyMiddleware::class,
    'company.suspended' => CompanySuspendedMiddleware::class,
    'permission'  => CheckPermission::class,
    'role'        => CheckRole::class,
    'audit'       => AuditLoggerMiddleware::class,
]);
```

### 9.2 Middleware Details

| Middleware | Applied To | Purpose |
|-----------|-----------|---------|
| `SuperAdminMiddleware` | Super admin routes | Checks `auth('super_admin')`, also verifies `is_active` flag — logs out deactivated admins |
| `CompanyMiddleware` | Company routes | Checks `auth('company')`, redirects to company login |
| `CompanySuspendedMiddleware` | Company routes (after auth) | If company is suspended, only allows billing/account/payment routes; blocks all operational routes |
| `CheckPermission` | Per-route (unused currently) | Checks `company->hasPermission($slug)`, returns 403 |
| `CheckRole` | Per-route (unused currently) | Checks `company->hasAnyRole($roles)`, returns 403 |
| `AuditLoggerMiddleware` | All authenticated routes | Uses `terminate()` to log POST/PUT/PATCH/DELETE requests after response sent; skips login/logout/password routes |

### 9.3 Suspended Company Allowed Routes

When a company is suspended, only these route patterns are accessible:
```
company.dashboard, company.profile.*, company.account.*,
company.subscription.*, company.payments.*, company.notifications.*,
company.compliance, company.settings.*, company.logout
```

---

## 10. Routes — Web & API

### 10.1 Web Routes Summary

#### Root
| Method | URI | Action |
|--------|-----|--------|
| GET | `/` | Redirect → `/super-admin/login` |

#### Super Admin Routes (`/super-admin/...`)

All protected by `super_admin` + `audit` middleware:

| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | `login` | `super-admin.login` | AuthController@showLogin |
| POST | `login` | — | AuthController@login |
| POST | `logout` | `super-admin.logout` | AuthController@logout |
| GET | `dashboard` | `super-admin.dashboard` | DashboardController@index |
| GET | `companies` | `super-admin.companies.index` | CompanyController@index |
| GET | `companies/create` | `super-admin.companies.create` | CompanyController@create |
| POST | `companies` | `super-admin.companies.store` | CompanyController@store |
| GET | `companies/{company}/edit` | `super-admin.companies.edit` | CompanyController@edit |
| PUT | `companies/{company}` | `super-admin.companies.update` | CompanyController@update |
| DELETE | `companies/{company}` | `super-admin.companies.destroy` | CompanyController@destroy |
| GET | `payments` | `super-admin.payments.index` | PaymentController@index |
| PATCH | `payments/{payment}/status` | `super-admin.payments.update-status` | PaymentController@updateStatus |
| GET | `notifications` | `super-admin.notifications.index` | NotificationSettingsController@index |
| PUT | `notifications` | `super-admin.notifications.update` | NotificationSettingsController@update |
| GET | `settings/password` | `super-admin.settings.password` | PasswordController@edit |
| PUT | `settings/password` | `super-admin.settings.password.update` | PasswordController@update |
| GET | `audit-logs` | `super-admin.audit-logs.index` | AuditLogController@index |

#### Company Routes (`/company/...`)

All protected by `company` + `company.suspended` + `audit` middleware:

| Method | URI | Name | Controller | Feature |
|--------|-----|------|------------|---------|
| GET | `login` | `company.login` | AuthController@showLogin | Auth |
| POST | `login` | — | AuthController@login | Auth |
| POST | `logout` | `company.logout` | AuthController@logout | Auth |
| GET | `dashboard` | `company.dashboard` | DashboardController@index | Dashboard |
| GET | `invoices/submitted` | `company.invoices.submitted` | SalesInvoiceController@submitted | FBR |
| GET | `invoices/drafts` | `company.invoices.drafts` | SalesInvoiceController@drafts | FBR |
| GET | `invoices/create` | `company.invoices.create` | SalesInvoiceController@create | FBR |
| POST | `invoices` | `company.invoices.store` | SalesInvoiceController@store | FBR |
| GET | `invoices/bulk` | `company.invoices.bulk` | SalesInvoiceController@bulk | FBR |
| POST | `invoices/bulk` | `company.invoices.bulk.process` | SalesInvoiceController@bulkProcess | FBR |
| GET | `invoices/template` | `company.invoices.template` | SalesInvoiceController@downloadTemplate | FBR |
| GET | `invoices/{salesInvoice}` | `company.invoices.show` | SalesInvoiceController@show | FBR |
| Resource | `customers` (except show) | `company.customers.*` | CustomerController | Master Data |
| Resource | `items` (except show) | `company.items.*` | ItemController | Master Data |
| GET | `settings/password` | `company.settings.password` | PasswordController@edit | Settings |
| PUT | `settings/password` | `company.settings.password.update` | PasswordController@update | Settings |
| GET | `compliance` | `company.compliance` | ComplianceController@index | Compliance |
| GET | `account/billing` | `company.account.billing` | AccountController@billing | Billing |
| GET/PUT | `profile` | `company.profile.*` | ProfileController | Profile |
| GET | `subscription` | `company.subscription.index` | SubscriptionController@index | Subscription |
| POST | `subscription/upgrade` | `company.subscription.upgrade` | SubscriptionController@upgrade | Subscription |
| GET | `account/invoices` | `company.account.invoices.index` | InvoiceController@index | Billing |
| GET | `account/invoices/{invoice}` | `company.account.invoices.show` | InvoiceController@show | Billing |
| GET | `account/invoices/{invoice}/download` | `company.account.invoices.download` | InvoiceController@download | Billing |
| GET | `payments` | `company.payments.index` | PaymentController@index | Payments |
| GET | `payments/export` | `company.payments.export` | PaymentController@export | Payments |
| GET | `payments/create/{invoice}` | `company.payments.create` | PaymentController@create | Payments |
| POST | `payments/{invoice}` | `company.payments.store` | PaymentController@store | Payments |
| GET | `notifications` | `company.notifications.index` | NotificationController@index | Notifications |
| PATCH | `notifications/{notification}/read` | `company.notifications.read` | NotificationController@markRead | Notifications |
| PATCH | `notifications/read-all` | `company.notifications.read-all` | NotificationController@markAllRead | Notifications |

### 10.2 API Routes

The API routes are **not standard REST endpoints**. They are **FBR IRIS API gateway proxy routes**:

| Method | URI | Purpose |
|--------|-----|---------|
| GET | `/fbr/invoice/post/{scenario?}` | Post a test invoice to FBR sandbox |
| GET | `/fbr/invoice/validate/{scenario?}` | Validate a test invoice against FBR sandbox |
| GET | `/fbr/reference/provinces` | Fetch FBR province reference data |

> [!WARNING]
> These API routes have **hardcoded FBR credentials** in the route file itself (token: `3d5efb11-41cb-3abd-aa91-ee947153720e`). They are **testing/sandbox routes** and are not integrated with the company flow.

---

## 11. Authentication & Authorization Flow

### 11.1 Authentication Guards

```mermaid
graph TD
    subgraph "config/auth.php"
        G1["Guard: web<br/>Provider: users<br/>Model: User"]
        G2["Guard: super_admin<br/>Provider: super_admins<br/>Model: SuperAdmin"]
        G3["Guard: company<br/>Provider: companies<br/>Model: Company"]
    end

    subgraph "Login Pages"
        L1["/super-admin/login"]
        L2["/company/login"]
    end

    L1 -->|"auth('super_admin')"| G2
    L2 -->|"auth('company')"| G3
```

### 11.2 Login Flow

**Super Admin Login:**
1. Visit `/super-admin/login`
2. Submit email + password
3. `auth('super_admin')->attempt($credentials)`
4. Check `is_active` flag — logout if deactivated
5. Redirect to `/super-admin/dashboard`

**Company Login:**
1. Visit `/company/login`
2. Submit email + password
3. `auth('company')->attempt($credentials)`
4. Session regeneration
5. Redirect to `/company/dashboard`
6. Suspended middleware checks company status on every subsequent request

### 11.3 Authorization

| Mechanism | Implementation | Usage |
|-----------|---------------|-------|
| **Manual company_id check** | `$entity->company_id !== auth('company')->id()` → `abort(403)` | All company controllers |
| **Middleware role check** | `CheckRole` middleware (not currently applied to routes) | Available but unused |
| **Middleware permission check** | `CheckPermission` middleware (not currently applied to routes) | Available but unused |
| **SuperAdmin full access** | All policy methods return `true` | CompanyPolicy |
| **Invoice ownership** | `invoice->company_id === company->id` | InvoicePolicy |
| **Payment ownership** | `payment->company_id === company->id` + `!$invoice->isPaid()` | PaymentPolicy |

---

## 12. User Roles & Permissions

### 12.1 Permission Modules (15)

| Module | Permissions (Actions) |
|--------|----------------------|
| dashboard | view |
| invoices | view, create, edit, delete, download |
| payments | view, create, export |
| customers | view, create, edit, delete |
| products | view, create, edit, delete |
| sales | view, create, submit |
| reports | view, export |
| settings | view, update |
| roles | view, create, edit, delete |
| users | view, create, edit, delete |
| billing | view, manage |
| subscription | view, manage |
| audit_logs | view |
| notifications | view, manage |
| compliance | view |

### 12.2 Roles & Permission Matrix

| Role | System | Description | Permissions |
|------|--------|-------------|-------------|
| **Owner** | Yes | Company owner — full access | ALL permissions |
| **Manager** | No | Operations manager | dashboard, invoices, payments, customers, products, sales, reports, notifications |
| **Accountant** | No | Financial operations | dashboard, invoices.download, payments.export, reports, billing, subscription, notifications |
| **Staff** | No | View-only access | dashboard.view, invoices.view, customers.view, products.view, sales.view, notifications.view |

> [!NOTE]
> **The RBAC system is built but not fully wired.** The `permission` and `role` middleware aliases are registered, but no routes currently use them. Authorization is done via manual `company_id` checks. The roles are assigned to companies (not individual users within companies), since the Company model itself is the authenticatable entity.

---

## 13. Complete Business Logic

### 13.1 Subscription Lifecycle

```mermaid
stateDiagram-v2
    [*] --> trial: Company Created
    trial --> active: Trial Ends + Payment
    trial --> payment_due: Trial Expired (no payment)
    active --> payment_due: Invoice Overdue
    payment_due --> grace_period: 1+ day past due
    grace_period --> suspended: 7-day grace expired
    suspended --> active: Payment Received
    active --> active: Renewal Payment
    payment_due --> active: Payment Received
    grace_period --> active: Payment Received
```

**Lifecycle Details:**
1. **Trial**: Company created with X days trial (plan-dependent). No payment required.
2. **Active**: Payment received, full access to all features.
3. **Payment Due**: Invoice overdue. `InvoiceService::markOverdueInvoices()` transitions companies.
4. **Grace Period**: 1+ day past due. `SuspendOverdueCompaniesJob` transitions.
5. **Suspended**: 7-day grace expired. `BillingService::suspendCompany()` locks operational features. Company can only access billing/payment/account routes.
6. **Reactivation**: `BillingService::processPayment()` triggers `reactivateCompany()` which restores active status and extends subscription.

### 13.2 Invoice Generation Flow (Platform Billing)

```mermaid
sequenceDiagram
    participant Scheduler
    participant Job as GenerateMonthlyInvoicesJob
    participant BS as BillingService
    participant IS as InvoiceService
    participant NS as NotificationService
    participant Company

    Scheduler->>Job: Monthly on 1st at 00:00
    Job->>Job: Find active companies where next_billing_date <= now()
    loop Each Company
        Job->>BS: generateInvoice(company)
        BS->>IS: generate(company)
        IS->>IS: generateInvoiceNumber() → INV-2025-000001
        IS->>IS: Calculate: price + tax = total
        IS-->>BS: Invoice created
        Job->>NS: notifyInvoiceGenerated(company, invoice)
        NS->>NS: Send email + Create in-app notification
        Job->>Company: Update next_billing_date
    end
```

### 13.3 Sales Invoice (FBR) Creation Flow

```mermaid
sequenceDiagram
    participant User as Company User
    participant Ctrl as SalesInvoiceController
    participant DB as Database
    participant SII as SalesInvoiceItem

    User->>Ctrl: POST /company/invoices (form data)
    Ctrl->>Ctrl: Validate header + line_items
    Ctrl->>DB: Begin Transaction
    Ctrl->>DB: Create SalesInvoice (draft or submitted)
    loop Each Line Item
        Ctrl->>SII: calculateFromInput(line_data)
        SII->>SII: value = qty × price_per_unit
        SII->>SII: tax = value × (rate/100)
        SII->>SII: total = value + tax - discount + further_tax
        Ctrl->>DB: Create SalesInvoiceItem
    end
    Ctrl->>DB: recalculateTotals() on invoice
    alt action = "submit"
        Ctrl->>DB: Update status → successful
        Ctrl->>DB: Generate FBR invoice number
    end
    Ctrl->>DB: Commit Transaction
    Ctrl-->>User: Redirect with success
```

### 13.4 Payment Processing Flow

```mermaid
sequenceDiagram
    participant Company
    participant PayCtrl as PaymentController
    participant BS as BillingService
    participant NS as NotificationService

    Company->>PayCtrl: POST /company/payments/{invoice}
    PayCtrl->>PayCtrl: Verify invoice ownership + not paid
    PayCtrl->>BS: processPayment(invoice, data)
    BS->>BS: Create Payment record (status: paid)
    BS->>BS: Update Invoice (status: paid, paid_at: now)
    alt Company was suspended/payment_due/grace_period
        BS->>BS: reactivateCompany(company)
        BS->>BS: Restore active status, extend subscription
        BS->>NS: notifyCompanyReactivated(company)
    end
    BS->>NS: notifyPaymentSuccess(company, payment)
    BS-->>PayCtrl: Payment created
    PayCtrl-->>Company: Redirect to payments list
```

---

## 14. Module & Feature Workflows

### 14.1 Customer Management

**CRUD Operations** — Scoped to authenticated company via `auth('company')->user()->customers()`:
- **Create**: Form with fields: Business Name*, Contact Person, Email, Phone, NTN/CNIC, STRN, Registration Type, Province, Address, Status (active/inactive)
- **Edit/Update**: Same form, pre-populated
- **Delete**: Soft delete with SweetAlert2 confirmation
- **List**: Paginated (15/page), searchable by business_name, email, ntn_cnic

### 14.2 Item Management

**CRUD Operations** — Scoped to authenticated company:
- **Create**: Form with fields: Item Code, Name*, Type, HS Code, Sale Type, UoM, Rate %, Purchase Price, Sale Price, Status
- **List**: Paginated, searchable by name and item_code

### 14.3 FBR Sales Invoicing

**Three Submission Modes:**

1. **Single Invoice Creation** (`/company/invoices/create`)
   - Select customer (auto-fills buyer details) or manual entry
   - Add dynamic line items (JS-powered)
   - Calculate totals in real-time
   - Save as Draft or Submit

2. **Bulk Upload** (`/company/invoices/bulk`)
   - Download CSV template
   - Upload .csv/.xls/.xlsx file
   - **Status: STUB** — currently returns "will be available once FBR integration is configured"

3. **Draft Management** (`/company/invoices/drafts`)
   - View/search drafts
   - Submit drafts (transitions to submitted → successful)

### 14.4 Subscription Management

Companies can view and upgrade their subscription plan:
- View current plan details (name, price, trial end, limits)
- Browse available plans (Starter, Professional, Enterprise)
- Select billing cycle (monthly/yearly)
- Upgrade triggers `BillingService::createSubscription()`

### 14.5 Compliance Page

Static information page covering:
- Liability disclaimer for FBR IRIS integration
- Customer responsibilities
- Excel upload guidelines (no formulas, no commas)
- IRIS system limitations
- Legal notice

---

## 15. Frontend Architecture

### 15.1 Technology

| Aspect | Details |
|--------|---------|
| **Rendering** | 100% server-rendered Blade templates |
| **CSS Framework** | Bootstrap 5.3.3 via CDN |
| **Icons** | Bootstrap Icons 1.11.3 via CDN |
| **Charts** | Chart.js 4.4.1 via CDN |
| **Confirmations** | SweetAlert2 via CDN |
| **JavaScript** | Vanilla JS, inline in Blade `@push('scripts')` |
| **SPA/Components** | None — no Vue, React, Livewire, or Inertia |
| **Build** | Vite (only used for welcome page Tailwind) |

### 15.2 Layout Hierarchy

```
layouts/auth.blade.php                    → Login pages (dark gradient)
layouts/app-panel.blade.php               → Base admin panel (sidebar + topbar)
    └── layouts/company.blade.php         → Company portal (green sidebar) [DEPRECATED]
layouts/invoicing-pro.blade.php           → Primary company layout (white sidebar, IP brand)
layouts/super-admin-pro.blade.php         → Super admin layout (IP brand)
    └── layouts/partials/invoicing-pro-styles.blade.php → Shared CSS variables
```

### 15.3 Design System — "Invoicing Pro" (IP)

The application uses a custom design system called "Invoicing Pro" with:

- **CSS Variables**: `--ip-primary: #1e2a4a`, `--ip-accent: #6c63ff`
- **Brand Icon**: 4 colored squares (red, blue, amber, green)
- **White sidebar** with collapsible menu sections
- **Breadcrumb navigation** in topbar
- **Scroll-to-top button**
- **SweetAlert2** for all delete confirmations (`[data-confirm]` attribute)

### 15.4 Blade Components

| Component | Purpose |
|-----------|---------|
| `components/flash.blade.php` | Session flash messages (success/error/warning + validation errors) |
| `components/stat-card.blade.php` | Dashboard stat card with icon, label, value, color |

---

## 16. UI Pages & Navigation Flow

### 16.1 Super Admin Navigation

```
📊 Dashboard
📋 Company Management
    └── List / Create / Edit / Delete
💳 Company Payments
    ├── Pending Payments
    ├── Paid Payments
    └── Refunded Payments
🔔 Notifications (Settings)
⚙️ System Settings
    └── Change Password
📋 Audit Logs
```

### 16.2 Company Navigation

```
📊 Dashboard (FBR Invoice Stats)
📄 Invoice Management
    ├── Submitted Invoices
    ├── Draft Invoices
    ├── Create Single Invoice
    └── Bulk Upload
📦 Master Data
    ├── Customers
    └── Items
⚙️ System Settings
    ├── Change Password
    └── Account & Billing
📋 Compliance Instructions
```

### 16.3 Page Inventory (37 Blade templates)

| Category | Count | Key Pages |
|----------|-------|-----------|
| Auth | 2 | Company login, Super Admin login |
| Components | 2 | Flash messages, Stat card |
| Layouts | 6 | Auth, App-panel, Company, Invoicing-Pro, Super-Admin-Pro, IP-Styles partial |
| Company Views | 21 | Dashboard, 7 invoice views, 2 customer views, 2 item views, 3 billing views, profile, password, notifications, compliance, subscription, payments |
| Super Admin Views | 6 | Dashboard, 2 company views, payments, audit logs, notifications, password |

---

## 17. Forms, Validations & Request Lifecycle

### 17.1 Validation Rules by Controller

#### Customer Form
```php
'business_name' => ['required', 'string', 'max:255'],
'contact_person' => ['nullable', 'string'],
'email' => ['nullable', 'email'],
'phone' => ['nullable', 'string'],
'ntn_cnic' => ['nullable', 'string'],
'strn' => ['nullable', 'string'],
'registration_type' => ['nullable', 'string'],
'province' => ['nullable', 'string'],
'address' => ['nullable', 'string'],
'status' => ['required', 'in:active,inactive'],
```

#### Item Form
```php
'item_code' => ['nullable', 'string'],
'name' => ['required', 'string'],
'item_type' => ['nullable', 'string'],
'hs_code' => ['nullable', 'string'],
'sale_type' => ['nullable', 'string'],
'uom' => ['nullable', 'string'],
'rate' => ['nullable', 'numeric', 'min:0'],
'purchase_price' => ['nullable', 'numeric', 'min:0'],
'sale_price' => ['nullable', 'numeric', 'min:0'],
'status' => ['required', 'in:active,inactive'],
```

#### Sales Invoice Form
```php
// Header
'buyer_ntn_cnic' => ['nullable', 'string'],
'buyer_business_name' => ['required', 'string'],
'buyer_address' => ['nullable', 'string'],
'buyer_registration_type' => ['nullable', 'string'],
'buyer_province' => ['nullable', 'string'],
'buyer_strn' => ['nullable', 'string'],
'invoice_date' => ['required', 'date'],
'invoice_type' => ['required', 'in:sale,debit,credit'],
'invoice_reference_no' => ['nullable', 'string'],
'action' => ['required', 'in:draft,submit'],
// Line Items
'line_items' => ['required', 'array', 'min:1'],
'line_items.*.product_description' => ['required', 'string'],
'line_items.*.quantity' => ['required', 'numeric', 'min:0.01'],
'line_items.*.price_per_unit' => ['required', 'numeric', 'min:0'],
```

#### Company Profile Form
```php
'name' => ['required', 'string', 'max:255'],
'email' => ['required', 'email', 'unique:companies,email,' . $id],
'phone' => ['nullable', 'string'],
'password' => ['nullable', 'min:8', 'confirmed'],
'business_name' => ['nullable', 'string'],
'business_type' => ['nullable', 'string'],
'tax_number' => ['nullable', 'string'],
'address' => ['nullable', 'string'],
// ... 9 more nullable fields
```

#### Password Change Form
```php
'current_password' => ['required'],
'password' => ['required', 'confirmed', Password::min(8)],
```

---

## 18. API Endpoints & FBR Integration

### 18.1 FBR IRIS API Integration

The system integrates with Pakistan's **Federal Board of Revenue (FBR)** IRIS (Integrated Risk Information System) for sales tax invoice submission.

**Configuration** (hardcoded in `routes/api.php`):
```php
$fbrConfig = [
    'env' => 'sandbox',
    'seller' => [
        'ntn' => '4515520',          // 7-digit PRAL NTN
        'business_name' => 'Test Seller Ltd',
        'province' => 'PUNJAB',
        'address' => 'Lahore',
    ],
    'tokens' => [
        'sandbox' => '3d5efb11-41cb-3abd-aa91-ee947153720e',
    ],
    'endpoints' => [
        'sandbox' => 'https://gw.fbr.gov.pk/di_data/v1/di/postinvoicedata_sb',
        'validate_sb' => 'https://gw.fbr.gov.pk/di_data/v1/di/validateinvoicedata_sb',
        'provinces' => 'https://gw.fbr.gov.pk/pdi/v1/provinces',
    ]
];
```

### 18.2 FBR Invoice Payload Structure

```json
{
    "invoiceType": "Sale Invoice",
    "invoiceDate": "2025-01-01",
    "sellerNTNCNIC": "4515520",
    "sellerBusinessName": "Test Seller Ltd",
    "sellerProvince": "PUNJAB",
    "sellerAddress": "Lahore",
    "buyerNTNCNIC": "1000000000000",
    "buyerBusinessName": "Test Buyer",
    "buyerProvince": "SINDH",
    "buyerAddress": "Karachi",
    "buyerRegistrationType": "Unregistered",
    "invoiceRefNo": "",
    "scenarioId": "SN001",
    "items": [{
        "hsCode": "0101.2100",
        "productDescription": "Item Name",
        "rate": "18%",
        "uoM": "Numbers, pieces, units",
        "quantity": 1.0,
        "valueSalesExcludingST": 1000.00,
        "salesTaxApplicable": 180.00,
        "furtherTax": 0.00,
        "totalValues": 1180.00,
        "fixedNotifiedValueOrRetailPrice": 0.00,
        "salesTaxWithheldAtSource": 0.00,
        "extraTax": 0.00,
        "fedPayable": 0.00,
        "discount": 0.00,
        "saleType": "Goods at standard rate (default)"
    }]
}
```

> [!IMPORTANT]
> The FBR API routes in `routes/api.php` are **standalone test routes** that use `Http::withToken()` to call FBR directly. They are NOT connected to the company's sales invoice workflow. The company's `SalesInvoiceController::store()` generates a **mock FBR invoice number** (`FBR-{date}-{id}`) instead of actually calling the FBR API.

---

## 19. Background Jobs, Queues & Scheduled Tasks

### 19.1 Queue Configuration

- **Driver**: `database` (via `QUEUE_CONNECTION=database` in `.env`)
- **Table**: `jobs`
- **Failed Jobs Table**: `failed_jobs`

### 19.2 Scheduled Tasks (routes/console.php)

| Schedule | Job | Purpose |
|----------|-----|---------|
| Monthly on 1st at 00:00 | `GenerateMonthlyInvoicesJob` | Generate billing invoices for active companies |
| Daily | `SendTrialEndingReminderJob` | Send reminders at 7, 3, 1 days before trial ends |
| Daily at 01:00 | `SuspendOverdueCompaniesJob` | Suspend grace_period companies, move payment_due → grace_period |
| Daily at 09:00 | `SendPaymentReminderJob` | Send payment reminders to payment_due/grace_period companies |
| Weekly | `CleanupLogsJob` | Delete audit logs > 90 days, read notifications > 30 days |
| Daily | `markOverdueInvoices` (closure) | Mark issued invoices past due_date as overdue |

### 19.3 Job Details

| Job | Tries | Key Logic |
|-----|-------|-----------|
| `GenerateMonthlyInvoicesJob` | 3 | Finds active companies where `next_billing_date <= now()`, generates invoices, sends notifications, updates billing dates |
| `SendTrialEndingReminderJob` | 3 | Sends reminders at 7, 3, 1 days before `trial_ends_at` |
| `SuspendOverdueCompaniesJob` | 3 | Suspends `grace_period` companies past 7 days; moves `payment_due` (1+ day past) → `grace_period` |
| `SendPaymentReminderJob` | 1 | Sends payment reminders to `payment_due`/`grace_period` companies |
| `CleanupLogsJob` | 1 | Deletes old audit logs (90 days) and read notifications (30 days) |

---

## 20. Notifications System

### 20.1 Dual Notification Architecture

Every notification creates **two records**:

1. **Email Notification** — Laravel `Notification` class sent via `mail` channel
2. **In-App Notification** — `AppNotification` model record (polymorphic)

### 20.2 Notification Types

| Type | Email Subject | In-App Icon | Color | Trigger |
|------|--------------|-------------|-------|---------|
| Welcome | "Welcome to {app}!" | bi-stars | success | Company creation |
| Trial Ending | "⏰ Your Trial Ends in {N} Days" | bi-clock-history | warning | Scheduled job |
| Invoice Generated | "Invoice {number} Generated" | bi-receipt | primary | Monthly billing |
| Payment Reminder | "⚠️ Payment Reminder" | bi-exclamation-triangle | danger | Daily job |
| Payment Success | "✅ Payment Confirmed" | bi-check-circle | success | Payment processing |
| Account Suspended | "🚫 Account Suspended" | bi-shield-x | danger | Suspension job |
| Account Reactivated | "🎉 Account Reactivated" | bi-shield-check | success | Payment → reactivation |

---

## 21. Storage, File Uploads & Media

### 21.1 File Storage

| Disk | Driver | Root | Usage |
|------|--------|------|-------|
| `local` | local | `storage/app/private` | Default (not actively used) |
| `public` | local | `storage/app/public` | Publicly accessible files (not actively used) |

### 21.2 PDF Generation

- **Library**: barryvdh/laravel-dompdf
- **Templates**: `company/account/invoices/pdf.blade.php` (standalone HTML)
- **Font**: DejaVu Sans
- **Generated On-Demand**: PDF is generated per download request, not stored

### 21.3 CSV Exports

| Export | Controller Method | Data |
|--------|------------------|------|
| Payment Export | `PaymentController@export` | Reference, Invoice, Amount, Status, Paid At |
| Bulk Invoice Template | `SalesInvoiceController@downloadTemplate` | 13-column CSV header |

> [!NOTE]
> **No file uploads are stored.** The bulk invoice upload endpoint (`bulkProcess`) accepts a file but returns a stub message. Profile images and logos referenced in models use external URLs (ui-avatars.com) as fallbacks — no actual upload mechanism exists.

---

## 22. Environment Variables

| Variable | Value (Dev) | Purpose |
|----------|-------------|---------|
| `APP_NAME` | "Invoice ERP" | Application display name |
| `APP_ENV` | local | Environment |
| `APP_DEBUG` | true | Debug mode |
| `APP_URL` | http://invoice-v1.test | Base URL |
| `DB_CONNECTION` | mysql | Database driver |
| `DB_DATABASE` | invoicingpro | Database name |
| `DB_USERNAME` | root | DB user |
| `DB_PASSWORD` | (empty) | DB password |
| `SESSION_DRIVER` | file | Session storage |
| `QUEUE_CONNECTION` | database | Queue driver |
| `CACHE_STORE` | file | Cache driver |
| `MAIL_MAILER` | log | Email driver (logs only) |
| `MAIL_FROM_ADDRESS` | noreply@invoice-erp.com | Sender email |
| `BCRYPT_ROUNDS` | 12 | Password hashing rounds |

---

## 23. Error Handling & Logging

### 23.1 Error Handling

- **No custom exception handler** — uses Laravel's default via `bootstrap/app.php` (empty `withExceptions` callback)
- **No custom exception classes**
- **Validation errors** displayed inline in forms via `@error` Blade directive and `components/flash.blade.php`
- **Authorization failures** use `abort(403)` consistently

### 23.2 Logging

| Channel | Driver | Path | Level |
|---------|--------|------|-------|
| `stack` (default) | stack → single | `storage/logs/laravel.log` | debug |

### 23.3 Audit Logging

All POST/PUT/PATCH/DELETE requests are logged via `AuditLoggerMiddleware::terminate()`:
- Actor (SuperAdmin or Company)
- Action (inferred from HTTP method)
- IP address, user agent, browser, device
- Full URL and HTTP method
- Auto-cleanup: records older than 90 days deleted by `CleanupLogsJob`

---

## 24. Security Mechanisms

| Mechanism | Implementation |
|-----------|---------------|
| **Password Hashing** | Bcrypt with 12 rounds |
| **CSRF Protection** | Laravel default (all forms include `@csrf`) |
| **Session Security** | Session regeneration on login, invalidation on logout |
| **Auth Guard Separation** | Three separate guards prevent cross-guard access |
| **Suspended Access Control** | `CompanySuspendedMiddleware` restricts operational features |
| **Deactivation Check** | `SuperAdminMiddleware` logs out deactivated admins |
| **Input Validation** | Inline validation on all forms |
| **SQL Injection Prevention** | Eloquent ORM parameterized queries |
| **XSS Prevention** | Blade `{{ }}` auto-escaping |
| **FBR Secret Encryption** | `fbr_secret_key` cast as `encrypted` in Company model |
| **Ownership Checks** | Manual `company_id` verification in all controllers |
| **SweetAlert Confirmations** | Delete actions require SweetAlert2 confirmation |

> [!WARNING]
> **Security Gaps Identified:**
> - FBR API tokens are **hardcoded in `routes/api.php`** instead of `.env`
> - No rate limiting on login endpoints
> - No CAPTCHA on login forms
> - No password complexity rules beyond `min:8`
> - No two-factor authentication
> - API routes have no authentication middleware

---

## 25. Coding Patterns & Architectural Decisions

### 25.1 Patterns Used

| Pattern | Where | Notes |
|---------|-------|-------|
| **Service Layer** | 5 service classes | Business logic extracted from controllers |
| **Constructor DI** | BillingService, DashboardController | Laravel auto-resolution |
| **Polymorphic Relations** | AppNotification, AuditLog | `morphTo`/`morphMany` for multi-model support |
| **Static Factory Methods** | `SalesInvoiceItem::calculateFromInput()` | Calculation logic centralized |
| **Static Helpers** | `Setting::get()`, `Setting::set()` | Key-value store accessors |
| **Model Boot Events** | InvoiceItem, QuotationItem, Payment | Auto-calculations on save |
| **Terminable Middleware** | AuditLoggerMiddleware | Post-response logging |
| **Inline Validation** | All controllers | No Form Request classes |
| **Scopes** | Most models | `scopeActive`, `scopePaid`, `scopeOverdue`, etc. |
| **Accessors** | Company, Invoice, Payment, etc. | `getStatusBadgeAttribute()` returns HTML |

### 25.2 Key Design Decisions

1. **Company as Authenticatable**: The Company model serves dual purpose (auth + tenant), meaning individual users within a company cannot have separate logins
2. **No Admin Layer**: An admin layer was initially created (migration 000002) but later completely removed (migration 000012), suggesting an architectural pivot
3. **Custom RBAC over Spatie**: Built own role/permission system despite Spatie being the Laravel standard
4. **CDN-Only Frontend**: Bootstrap, Chart.js, SweetAlert2 all loaded via CDN rather than npm/Vite bundle
5. **No API Authentication**: API routes (FBR) are public GET routes with no auth middleware
6. **Mock FBR Integration**: Sales invoice submission generates fake FBR numbers instead of calling the real API

---

## 26. Technical Debt, TODOs & Incomplete Features

### 26.1 Incomplete Features

| Feature | Status | Evidence |
|---------|--------|----------|
| **Bulk Invoice Upload** | Stub | `bulkProcess()` returns "will be available once FBR integration is configured" |
| **FBR API Integration** | Not connected | API routes exist independently; `SalesInvoiceController` generates mock FBR numbers |
| **Individual User Accounts** | Not implemented | Company authenticates as single entity; RBAC roles exist but apply to company, not users |
| **Subscription Plan CRUD** | Empty | `super-admin/plans/create.blade.php` is 0 bytes |
| **Admin Management** | Removed | `super-admin/admins/` directory is empty; admin model/migration removed |
| **Role Management UI** | Not built | `super-admin/roles/` directory is empty |
| **Permission Management UI** | Not built | `super-admin/permissions/` directory is empty |
| **Payment Gateway Integration** | Not implemented | Payment form has gateway selector (Stripe/PayPal/Bank Transfer) but no actual gateway processing |
| **Profile Image Upload** | Not implemented | Model has `profile_image`/`logo` fields but no upload mechanism |
| **Password Reset** | Not implemented for company/super_admin | Password reset token tables exist but no controllers or views |

### 26.2 Dead Code

| Item | Location | Notes |
|------|----------|-------|
| `User` model | `app/Models/User.php` | Exists with minimal fields; not used anywhere |
| `UserFactory` | `database/factories/UserFactory.php` | Exists but User model is unused |
| `layouts/company.blade.php` | Old company layout | Superseded by `invoicing-pro.blade.php` |
| `company/billing/index.blade.php` | Uses old `layouts.company` | Superseded by account billing |
| `company/invoices/index.blade.php` | Uses old `layouts.company` | Different from listing.blade.php |
| `company/invoices/show.blade.php` | Uses old `layouts.company` | Different from show-fbr.blade.php |
| `welcome.blade.php` | Default Laravel 12 welcome | Not accessible (root redirects to login) |

---

## 27. Potential Bugs & Inconsistencies

### 27.1 Confirmed Issues

| # | Issue | Severity | Location |
|---|-------|----------|----------|
| 1 | **Hardcoded FBR API credentials** in route file | 🔴 High | `routes/api.php` — token in plain text |
| 2 | **API routes have no authentication** | 🔴 High | `routes/api.php` — all routes are public GET |
| 3 | **Mock FBR numbers generated instead of real API call** | 🟡 Medium | `SalesInvoiceController::store()` |
| 4 | **Two conflicting `.env` configurations** observed from research | 🟡 Medium | Suggests multiple dev environments may have diverged |
| 5 | **`permission` and `role` middleware registered but never applied to any route** | 🟡 Medium | `bootstrap/app.php` defines aliases, no route uses them |
| 6 | **Invoice number generation race condition** | 🟡 Medium | `InvoiceService::generateInvoiceNumber()` not wrapped in DB lock |
| 7 | **Subscription plan CRUD view is empty file** | 🟢 Low | `super-admin/plans/create.blade.php` is 0 bytes |
| 8 | **Dead layouts**: Two company layouts exist | 🟢 Low | `layouts/company.blade.php` vs `layouts/invoicing-pro.blade.php` |

### 27.2 Inconsistencies

| # | Inconsistency | Details |
|---|--------------|---------|
| 1 | **Mixed layout usage** | Some company views extend `layouts.company`, others extend `layouts.invoicing-pro` |
| 2 | **README.md is default Laravel** | Does not document the actual project |
| 3 | **composer.json differs between research reports** | Suggests possible local modifications during development |
| 4 | **Company default country** | `CompanyController` defaults to `'PK'` but migration defaults to `'US'` |
| 5 | **Currency inconsistency** | Platform billing uses `'USD'`, sales invoices default to `'PKR'` |

---

## 28. Suggestions for Improvements

### 28.1 High Priority

| # | Suggestion | Rationale |
|---|-----------|-----------|
| 1 | **Move FBR credentials to `.env`** | Security — credentials should never be in code |
| 2 | **Add authentication to API routes** | Security — currently publicly accessible |
| 3 | **Implement actual FBR API integration** in SalesInvoiceController | Core business value |
| 4 | **Add individual user accounts within companies** | Multi-user support is expected for a SaaS platform |
| 5 | **Implement real payment gateway** (Stripe/JazzCash/Easypaisa) | Currently no actual payment processing |

### 28.2 Medium Priority

| # | Suggestion | Rationale |
|---|-----------|-----------|
| 6 | **Create Form Request classes** | Better separation of validation logic |
| 7 | **Add rate limiting** to login endpoints | Prevent brute-force attacks |
| 8 | **Implement password reset** for Company and SuperAdmin | Users can't recover lost passwords |
| 9 | **Wire up RBAC middleware** to routes | Permission system exists but isn't enforced |
| 10 | **Add database transactions** where missing | Ensure data consistency |
| 11 | **Consolidate layouts** — remove deprecated `layouts/company.blade.php` | Clean up dead code |
| 12 | **Add database locks** to number generation methods | Prevent race conditions |

### 28.3 Low Priority

| # | Suggestion | Rationale |
|---|-----------|-----------|
| 13 | **Bundle frontend assets** via Vite instead of CDNs | Better performance and offline capability |
| 14 | **Add comprehensive tests** | Only default test setup exists |
| 15 | **Create proper README.md** | Current README is default Laravel |
| 16 | **Implement bulk invoice processing** | Feature is stubbed out |
| 17 | **Add subscription plan management UI** | SuperAdmin can't create/edit plans via UI |
| 18 | **Add file upload for logos/profile images** | Fields exist but no upload mechanism |

---

## 29. Deployment Requirements

### 29.1 Server Requirements

| Requirement | Minimum |
|-------------|---------|
| PHP | 8.2+ |
| MySQL | 5.7+ / 8.0+ |
| Composer | 2.x |
| Node.js | 18+ (for Vite build) |
| Web Server | Apache/Nginx |

### 29.2 PHP Extensions Required

- `pdo_mysql`
- `mbstring`
- `openssl`
- `tokenizer`
- `xml`
- `ctype`
- `json`
- `bcmath`
- `gd` or `imagick` (for DomPDF)

### 29.3 Cron Job

Required for scheduled tasks:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

### 29.4 Queue Worker

Required for background job processing:
```bash
php artisan queue:work --tries=3
```

Or use the composer `dev` script which runs all services:
```bash
composer dev
# Runs: php artisan serve, queue:listen, pail, npm run dev
```

---

## 30. Installation & Setup Guide

### Step-by-Step Setup

```bash
# 1. Clone the repository
git clone <repository-url> invoicingpro
cd invoicingpro

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Configure .env
# Set DB_DATABASE, DB_USERNAME, DB_PASSWORD
# Set APP_URL to your local domain

# 7. Create the database
mysql -u root -e "CREATE DATABASE invoicingpro"

# 8. Run migrations
php artisan migrate

# 9. Seed the database
php artisan db:seed

# 10. Create storage symlink (if needed)
php artisan storage:link

# 11. Build frontend assets
npm run build

# 12. Start development server
php artisan serve
# OR use the full dev stack:
composer dev
```

### Default Login Credentials

| Role | URL | Email | Password |
|------|-----|-------|----------|
| **Super Admin** | `/super-admin/login` | `superadmin@system.com` | `password` |
| **Company (Acme)** | `/company/login` | `company@demo.com` | `password` |
| **Company (Globex)** | `/company/login` | `globex@demo.com` | `password` |

---

## 31. Application Workflow Walkthrough

### 31.1 Super Admin Workflow

```mermaid
graph TD
    A[Login at /super-admin/login] --> B[Dashboard]
    B --> C{What to do?}
    C --> D[Manage Companies]
    C --> E[Manage Payments]
    C --> F[View Audit Logs]
    C --> G[Configure Notifications]
    C --> H[Change Password]

    D --> D1[Create Company]
    D1 --> D2[Auto: Subscription created]
    D2 --> D3[Auto: Welcome notification sent]
    D --> D4[Edit Company]
    D --> D5[Delete Company]

    E --> E1[View Pending Payments]
    E --> E2[Mark as Paid/Refunded]
    E2 --> E3[Auto: Company reactivated if suspended]
```

### 31.2 Company Workflow

```mermaid
graph TD
    A[Login at /company/login] --> B{Account Status?}
    B -->|Active/Trial| C[Dashboard - FBR Stats]
    B -->|Suspended| S[Redirect to Billing]

    C --> D{Main Activities}

    D --> INV[Invoice Management]
    INV --> INV1[Create Single Invoice]
    INV1 --> INV2[Select/Enter Buyer Details]
    INV2 --> INV3[Add Line Items]
    INV3 --> INV4{Action?}
    INV4 -->|Save Draft| INV5[Draft Invoices List]
    INV4 -->|Submit| INV6[Submitted Invoices List]

    D --> MD[Master Data]
    MD --> MD1[Manage Customers]
    MD --> MD2[Manage Items]

    D --> ACC[Account & Billing]
    ACC --> ACC1[View Subscription Plan]
    ACC --> ACC2[Upgrade Plan]
    ACC --> ACC3[View Billing Invoices]
    ACC --> ACC4[Make Payment]
    ACC --> ACC5[Export Payments CSV]

    D --> SET[Settings]
    SET --> SET1[Edit Profile]
    SET --> SET2[Change Password]
    SET --> SET3[View Compliance Info]

    S --> S1[View Outstanding Invoices]
    S1 --> S2[Make Payment]
    S2 --> S3[Account Reactivated]
    S3 --> C
```

### 31.3 End-to-End: Company Creates and Submits an FBR Invoice

1. **Login** → `/company/login` with credentials
2. **Navigate** → Invoice Management → Create Single Invoice
3. **Select Customer** → Dropdown auto-fills buyer NTN/CNIC, business name, address, province, STRN
4. **Set Invoice Details** → Date, Type (sale/debit/credit), Reference No
5. **Add Line Items** → Click "Add Item", fill: Description, HS Code, Rate %, UoM, Price/Unit, Quantity
6. **Review Calculations** → JavaScript calculates Excl. ST, Tax, Total per line
7. **Submit** → Click "Submit Invoice"
8. **Backend Processing**:
   - DB transaction begins
   - SalesInvoice created with status `submitted`
   - Line items created with `SalesInvoiceItem::calculateFromInput()`
   - Invoice totals recalculated via `recalculateTotals()`
   - Status updated to `successful`
   - Mock FBR number generated: `FBR-{YYYYMMDD}-{000001}`
   - Transaction committed
9. **Result** → Redirect to Submitted Invoices list with success message
10. **View** → Click invoice to see FBR detail view with all line items and PKR totals

---

> [!TIP]
> This documentation was generated by analyzing every file in the codebase. For the most up-to-date information, always cross-reference with the source code. Use this document as a guide for understanding the architecture, business logic, and development patterns of InvoicingPro.
