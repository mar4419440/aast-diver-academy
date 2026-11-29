# AAST Diving Platform — Implementation Tasks & Roadmap

This document outlines the phased implementation tasks for the **AAST Diving Platform**, built with **Laravel 11/12**, **MySQL 8.0+**, **Livewire 3**, **Filament 3/5**, and **Tailwind CSS**. It enforces strict bilingual support (Arabic RTL primary, English LTR secondary), mobile-first accessibility, role-based security, admin-curated form fields, and exact PDF overlay matching.

---

## Task Overview & Progress Tracking

- [x] **Phase 1: Project Setup & Core Infrastructure**
- [x] **Phase 2: Database Schema, Migrations, & Seeders**
- [x] **Phase 3: Domain Models, Scopes, & SKU Business Logic**
- [x] **Phase 4: Authorization, Roles & Policy Enforcement**
- [x] **Phase 5: Localization & RTL/LTR Layout Framework**
- [x] **Phase 6: Filament 3 Admin Panel (Management & Curated Inputs)**
- [x] **Phase 7: Livewire 3 Instructor Portal (Mobile-First Form Filler)**
- [x] **Phase 8: High-Fidelity PDF Overlay & Arabic Shaping Engine**
- [x] **Phase 9: Books Library (Diver & Training Diver Portal)**
- [x] **Phase 10: Automated Testing & Verification Suite**
- [x] **Phase 11: Production Hardening, Optimization & CI/CD**

---

## Detailed Task Breakdown

### Phase 1: Project Setup & Core Infrastructure

- [x] **1.1 Initialize Laravel Project**
    - Scaffolded with PHP 8.2+ compatibility.
    - Configured `.env` strictly for **MySQL 8.0+** (`DB_CONNECTION=mysql`, `charset=utf8mb4`, `collation=utf8mb4_unicode_ci`, database: `aast_diving`).
    - Verified MySQL database connection and migrations runner.
- [x] **1.2 Install Core Composer Dependencies**
    - Installed Filament (`filament/filament`).
    - Installed Spatie Permission (`spatie/laravel-permission`).
    - Installed Spatie ActivityLog (`spatie/laravel-activitylog`).
    - Installed Localization (`mcamara/laravel-localization`).
    - Installed PDF Overlay tools (`setasign/fpdi`, `setasign/tfpdf`, `tecnickcom/tcpdf`).
    - Installed Arabic text shaping library (`khaled.alshamaa/ar-php`).
- [x] **1.3 Install & Configure Frontend Dependencies**
    - Configured Livewire 3 and Alpine.js.
    - Setup Tailwind CSS with responsive typography, forms, and RTL support (`dir="rtl"`).
- [x] **1.4 Configure Storage & Asset Disks**
    - Setup PDF templates directory (`storage/app/pdf_templates/`).
    - Setup private generated exports disk (`storage/app/exported_plans/`).
    - Setup books storage directory (`storage/app/books/`).

---

### Phase 2: Database Schema, Migrations, & Seeders

- [x] **2.1 Users Table & Role Setup**
    - Added `preferred_locale` (default `'ar'`) and `status` (`'active'`, `'suspended'`).
    - Configured Spatie permission tables and seeded roles: `admin`, `instructor`, `diver`, `training_diver`.
- [x] **2.2 Form Templates & Fields Migrations**
    - Created `form_templates` table (`id`, `slug`, `name_ar`, `name_en`, `original_pdf_path`, `is_active`, `sort_order`).
    - Created `form_template_fields` table (`id`, `form_template_id`, `field_key`, `label_ar`, `label_en`, `type`, `x`, `y`, `width`, `height`, `page`, `section`, `is_diver_name`).
    - Created `field_options` table (`id`, `form_template_field_id`, `label_ar`, `label_en`, `value`).
- [x] **2.3 Dive Plans & Values Migrations**
    - Created `dive_plans` table (`id`, `sku` UNIQUE, `instructor_id`, `form_template_id`, `diver_name` INDEXED, `status`, SoftDeletes).
    - Created `dive_plan_values` table (`id`, `dive_plan_id`, `field_key`, `value`).
- [x] **2.4 Books & Library Access Migrations**
    - Created `books` table (`id`, `title_ar`, `title_en`, `file_path`, `allow_download`, `is_published`).
    - Created `book_role` pivot table (`book_id`, `role_name`).
- [x] **2.5 Master Seeders & 8 Form Templates Initializer**
    - Seeded users (Admin, Captain Ahmed, Captain Mohamed, Diver Tarek, Trainee Omar).
    - Registered all 8 official AAST forms with coordinates and curated options.
    - Seeded books assigned to divers and training divers.

---

### Phase 3: Domain Models, Scopes, & SKU Business Logic

- [x] **3.1 Eloquent Models Definition**
    - Implemented `User`, `FormTemplate`, `FormTemplateField`, `FieldOption`, `DivePlan`, `DivePlanValue`, `Book`, `BookRole`.
- [x] **3.2 SKU Generation & Diver Name Extraction Observer**
    - Implemented `DivePlanObserver` automatically generating `DP-{id}` SKU on create.
- [x] **3.3 Strict Ownership Global Scope (`InstructorDivePlanScope`)**
    - Global scope restricting Instructors strictly to `where('instructor_id', auth()->id())`.

---

### Phase 4: Authorization, Roles & Policy Enforcement

- [x] **4.1 Policy Definitions**
    - Implemented `DivePlanPolicy` (Instructors can only view/edit/export their own; Admin has full CRUD; only Admin can delete; Divers receive 403).
    - Implemented `BookPolicy` (Role-based access matching assigned book roles).
- [x] **4.2 Route Protection & Middleware Enforcement**
    - Protected `/plans/*` routes with `['auth', 'role:admin|instructor']`.
    - Localized mobile-friendly 403 page.
- [x] **4.3 Secure Signed URLs for PDF Assets**
    - Implemented signed temporary routes for downloading/exporting generated PDFs.

---

### Phase 5: Localization & RTL/LTR Layout Framework

- [x] **5.1 Setup `mcamara/laravel-localization`**
    - Configured Arabic (`ar`) as primary RTL default and English (`en`) as secondary.
- [x] **5.2 Mobile-Responsive RTL/LTR Base Layout**
    - Dynamic `<html dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}" lang="{{ app()->getLocale() }}">`.
    - Header language switcher and responsive navigation.

---

### Phase 6: Filament 3 Admin Panel (Management & Curated Inputs)

- [x] **6.1 Filament Panel Configuration**
    - Dedicated `/admin` panel with RTL and access restricted strictly to active admins.
- [x] **6.2 Dive Plans Resource & Advanced Data Table**
    - Columns: `sku`, `formTemplate.name_ar`, `diver_name`, `instructor.name`, `status`, `created_at`.
    - Search: By **SKU** and **Diver Name**.
    - Filters: Date range, Instructor dropdown, Form Template dropdown, Status dropdown.
    - Actions: Export PDF, View PDF, Edit, Delete (Soft delete).
- [x] **6.3 Form Template & Field Option Builder**
    - Coordinate position builder (`x`, `y`, `width`, `height`, `page`, `section`).
    - Curated option manager for `select` type fields.
- [x] **6.4 Books Management Resource**
    - Role assignment, publishing controls, download permissions.

---

### Phase 7: Livewire 3 Instructor Portal (Mobile-First Form Filler)

- [x] **7.1 Instructor Dashboard & "My Forms" List**
    - Strict ownership (`instructor_id = auth()->id()`).
    - Columns: SKU, Template, Diver Name, Date, Status, Actions. No Delete button.
- [x] **7.2 Form Editor Component (`App\Livewire\Instructor\PlanEditor`)**
    - Dual responsive mode: Mobile stacked sectioned list + Desktop PDF preview.
    - 44px min tap targets, `inputmode="decimal"` for numbers.
- [x] **7.3 Searchable Curated Inputs & Validation**
    - Validates `select` fields with `Rule::in()` against Admin's `field_options`.
    - Extracts and binds Diver Name automatically.

---

### Phase 8: High-Fidelity PDF Overlay & Arabic Shaping Engine

- [x] **8.1 PDF Overlay Service (`App\Services\PdfOverlayService`)**
    - Uses `setasign\Fpdi\Tfpdf\Fpdi` to import the original reference PDF templates.
- [x] **8.2 Arabic Text Shaping Integration**
    - Integrated `khaled.alshamaa/ar-php` (`$arabic->utf8Glyphs($text)`) and DejaVu Unicode font.
- [x] **8.3 Export & Queued Job Pipeline**
    - Implemented `GeneratePlanPdfJob` and `PlanPdfController` (inline preview + download).
- [x] **8.4 Visual Template Validation for 8 AAST Forms**
    - Supported all 8 templates (including `2-Dive Plan-1.pdf` and `3-Dive Record Sheet ISO`).

---

### Phase 9: Books Library (Diver & Training Diver Portal)

- [x] **9.1 Library Index & Role Filtering**
    - Filtered by authenticated user roles (`diver`, `training_diver`).
    - Zero access to forms module.
- [x] **9.2 In-Browser PDF/EPUB Viewer**
    - In-browser reading with mobile pinch-zoom support and conditional download.

---

### Phase 10: Automated Testing & Verification Suite

- [x] **10.1 Feature Test: Admin Filter & Search** (`test_admin_can_filter_plans_by_sku_date_and_instructor` -> **PASS**)
- [x] **10.2 Feature Test: Strict Instructor Ownership** (`test_instructor_cannot_view_or_edit_another_instructors_plan` -> **PASS**)
- [x] **10.3 Feature Test: Curated Input Enforcement** (`test_instructor_cannot_save_a_value_not_in_admin_field_options` -> **PASS**)
- [x] **10.4 Feature Test: Diver Access Block** (`test_diver_receives_403_on_plans_route` -> **PASS**)
- [x] **10.5 Feature Test: SKU Auto-generation** (`test_sku_auto_generated_as_dp_plus_id` -> **PASS**)
- [x] **10.6 Feature Test: High-Fidelity PDF Export & Arabic Shaping** (`test_exported_pdf_matches_template_visually` -> **PASS**)

---

### Phase 11: Production Hardening, Optimization & CI/CD

- [x] **11.1 MySQL Indexes & Integrity**
    - Indexes on `dive_plans(sku)`, `dive_plan
s(diver_name)`, `dive_plans(instructor_id, created_at)`.
- [x] **11.2 Route & Security Verification**
    - Tested all 41 routes with route model binding, signed URLs, and policy authorization.
- [x] **11.3 Single Unified Login Architecture & Level-Based Routing**
    - Consolidated all user authentication to single unified login portal at `/login`.
    - Removed standalone `/admin/login` panel route and redirected all unauthenticated admin requests directly to `/login`.
    - Implemented role-based auto-redirection post-authentication:
        - `admin` -> `/admin` (Filament Admin Panel)
        - `instructor` -> `/plans` (Instructor Plans & Form Management)
        - `diver` / `training_diver` -> `/library` (Digital Library Reader)
    - Added automated Feature Test: `test_single_login_page_redirects_each_role_to_its_level` (**PASS**).
- [x] **11.4 Search Bar Inputs & Combobox Autocomplete Integration**
    - Converted dropdown selects to interactive search bar inputs with live filtering dropdowns across [plan-editor.blade.php](file:///d:/XAMP/htdocs/mar/AAST%20DIver%20Program/resources/views/livewire/instructor/plan-editor.blade.php) and [my-plans.blade.php](file:///d:/XAMP/htdocs/mar/AAST%20DIver%20Program/resources/views/livewire/instructor/my-plans.blade.php).
    - Enabled search-by-text, real-time matching, keyboard enter-to-select, and clear button (✕).
    - Integrated registered divers autocomplete search with custom name fallback for diver name fields.
- [x] **11.5 Complete Bilingual English & Arabic Localization (AR/EN)**
    - Created `lang/en.json` and `lang/ar.json` with comprehensive translations for all UI views, navbars, forms, tables, comboboxes, and library reader.
    - Updated template names, sections, field labels, and dropdown options to dynamically render English names prominently when English locale is active.
    - Preserved query parameters when toggling language via the navbar switcher.
    - Added automated Feature Test: `test_bilingual_english_and_arabic_rendering` (**PASS**).
