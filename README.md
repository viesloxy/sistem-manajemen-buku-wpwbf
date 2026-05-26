<a id="readme-top"></a>

<div align="center">

# Kantin Buku Digital

**One Laravel 12 codebase, eleven Web Framework assignments, and a single PostgreSQL database.**
A workshop laboratory that grows from a simple login page into a bookstore / canteen platform with
online payments, barcode printing, camera scanning, geolocation, real-time queues, and Web NFC attendance.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-15%2B-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![Vite](https://img.shields.io/badge/Vite-7-646CFF?style=for-the-badge&logo=vite&logoColor=white)](https://vitejs.dev)

[![Midtrans](https://img.shields.io/badge/Midtrans-Snap%20Sandbox-0A2540?style=for-the-badge&logo=midtrans&logoColor=white)](https://midtrans.com)
[![Web NFC](https://img.shields.io/badge/Web%20NFC-NDEFReader-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://developer.chrome.com/docs/capabilities/web-apis/nfc)
[![SSE](https://img.shields.io/badge/Server--Sent%20Events-Real--Time-22D3EE?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/en-US/docs/Web/API/Server-sent_events)

[Overview](#about-the-project) &middot; [Modules](#module-documentation) &middot; [Diagrams](#system-diagrams) &middot; [Database](#database-design) &middot; [Setup](#getting-started) &middot; [Routes](#routes-and-api-reference)

</div>

![Kantin Buku admin dashboard](docs/screenshots/00-hero-dashboard-admin.png)

## Table of Contents

<details>
<summary>Open the table of contents</summary>

<ol>
  <li><a href="#about-the-project">About the Project</a>
    <ul>
      <li><a href="#the-story-behind-the-repository">The story behind the repository</a></li>
      <li><a href="#three-business-domains-one-application">Three business domains, one application</a></li>
      <li><a href="#feature-highlights">Feature highlights</a></li>
    </ul>
  </li>
  <li><a href="#tech-stack">Tech Stack</a></li>
  <li><a href="#system-architecture">System Architecture</a>
    <ul><li><a href="#roles-and-access-matrix">Roles and access matrix</a></li></ul>
  </li>
  <li><a href="#system-diagrams">System Diagrams</a>
    <ul>
      <li><a href="#use-case-diagram">Use case diagram</a></li>
      <li><a href="#module-progression-map">Module progression map</a></li>
      <li><a href="#end-to-end-order-and-pickup-flow">End-to-end order and pickup flow</a></li>
      <li><a href="#role-based-user-flows">Role-based user flows</a></li>
      <li><a href="#payment-gateway-sequence">Payment gateway sequence</a></li>
      <li><a href="#real-time-queue-sequence-sse">Real-time queue sequence (SSE)</a></li>
      <li><a href="#nfc-attendance-sequence">NFC attendance sequence</a></li>
      <li><a href="#geolocation-check-in-flow">Geolocation check-in flow</a></li>
      <li><a href="#entity-relationship-diagram">Entity relationship diagram</a></li>
    </ul>
  </li>
  <li><a href="#module-documentation">Module Documentation (01–11)</a></li>
  <li><a href="#database-design">Database Design</a></li>
  <li><a href="#routes-and-api-reference">Routes and API Reference</a></li>
  <li><a href="#getting-started">Getting Started</a></li>
  <li><a href="#demo-accounts-and-seed-data">Demo Accounts and Seed Data</a></li>
  <li><a href="#testing-checklist">Testing Checklist</a></li>
  <li><a href="#project-structure">Project Structure</a></li>
  <li><a href="#known-limitations-and-technical-debt">Known Limitations and Technical Debt</a></li>
  <li><a href="#roadmap">Roadmap</a></li>
  <li><a href="#acknowledgements">Acknowledgements</a></li>
  <li><a href="#author">Author</a></li>
  <li><a href="#license">License</a></li>
</ol>

</details>

## About the Project

**Kantin Buku Digital** is the final state of a semester-long *Workshop Pengembangan Perangkat Lunak WEB (Framework)*
practicum (course **SIR311**, class **D4 Teknik Informatika – TI-B8**, 2026 Genap). The course is delivered as a
chain of assignments: every module introduces a new browser or Laravel capability, and the student must graft it onto
the same application. This repository is the result of that accumulation.

The project is intentionally **not** a single, perfectly scoped product. It is a *living laboratory*: early modules
build a book-management back office, middle modules introduce a canteen ordering and payment flow, and the final
modules add spatial, real-time, and device APIs. The README documents the repository **as it actually exists**, module
by module, including the seams between modules and the technical debt they left behind.

> **Scope note for readers and reviewers**
> Several features reuse the same layout and authentication layer but serve different business concepts.
> For example, `buku` (book catalogue) and `menus`/`pesanans` (canteen commerce) are two separate domains that coexist
> in one database. Some screens (`/simulasi-*`) are deliberately client-side exercises, not production features.
> This is expected for a module-driven workshop project and is explained in
> [Three business domains, one application](#three-business-domains-one-application).

### The Story Behind the Repository

| Phase | Modules | What was being learned | What it became |
|-------|---------|------------------------|----------------|
| Foundation | 01 – 02 | Blade layouting, Laravel auth scaffolding, Google OAuth, DomPDF | A role-aware admin shell and printable reports |
| Catalogue & print | 03 | PostgreSQL-generated IDs, Code 128 barcodes, custom paper sizes | Price-tag printing on TnJ108 label paper |
| Browser fundamentals | 04 – 05 | DOM manipulation with jQuery, AJAX with jQuery and Axios | Interactive simulations and cascading region data |
| Commerce | 06 – 08 | Midtrans Snap, QR codes, camera access, barcode readers | Guest checkout, order QR verification, camera scanners |
| Spatial & real-time | 09 – 10 | Geolocation API, Leaflet, Haversine, Server-Sent Events | Vendor visit validation and a live queue board |
| Device APIs | 11 | Web NFC (`NDEFReader`) | Vendor staff attendance with NFC cards |

The git history mirrors the same order: `feat(NFC)` is the newest work, while the first commits built the book
catalogue and authentication screens.

### Three Business Domains, One Application

```mermaid
flowchart LR
    subgraph A["A · Book back office"]
        A1["kategori / buku"]
        A2["Laporan PDF"]
        A3["Tag harga & kasir"]
        A1 --> A2
        A1 --> A3
    end
    subgraph B["B · Canteen commerce"]
        B1["vendors / menus"]
        B2["Guest checkout<br/>Midtrans"]
        B3["QR pickup<br/>vendor scan"]
        B1 --> B2 --> B3
    end
    subgraph C["C · Spatial, real-time & devices"]
        C1["Geolocation<br/>Leaflet + Haversine"]
        C2["Live queue<br/>SSE"]
        C3["Attendance<br/>Web NFC"]
    end
    A -. shared auth, layout, PostgreSQL .- B
    B -. shared users & vendors .- C
```

1. **Book back office (Modules 01–03)** – `kategori`, `buku`, catalogue/stock PDFs, and a UMKM price-tag workflow
   built on `barang`, `penjualan`, and `penjualan_detail`.
2. **Canteen commerce (Modules 05–08)** – `vendors`, `menus`, `pesanans`, `detail_pesanans`, Midtrans payment, and
   QR-based order pickup. The public landing page (`/`) belongs to this domain.
3. **Spatial, real-time, and device features (Modules 09–11)** – geolocation logs and store barcodes, a three-role
   queue system powered by SSE, and NFC attendance logs for vendor staff.

Modules **04** (`/simulasi-produk`, `/simulasi-datatables`) and parts of **05** (`/simulasi-wilayah`) are standalone
browser exercises. They share the layout but intentionally keep their data in the DOM instead of the database.

### Feature Highlights

| Area | Capability | Who uses it |
|------|------------|-------------|
| Authentication | Manual login for queue operators; Google OAuth + email OTP for admin and vendor | Admin, Vendor, Queue Admin |
| Reporting | A4 landscape catalogue PDF and A4 portrait stock report, both generated with DomPDF | Admin |
| Price tags | 5 × 8 label sheet (40 slots) on TnJ108 paper with Code 128 barcodes | Admin |
| Point of sale | Barcode-driven cashier with cart, subtotal, and PostgreSQL sales tables | Admin |
| Browser exercises | jQuery DOM CRUD, DataTables, cascading Indonesian regions with jQuery + Axios | Admin |
| Payments | Guest checkout, Midtrans Snap sandbox, signed webhook, order QR code | Guest |
| Camera | Customer registration with webcam capture, stored as Base64 blob or uploaded file | Admin |
| Scanning | Html5-qrcode scanner for product labels and for vendor order pickup | Admin, Vendor |
| Geolocation | Leaflet map, visit validation with the Haversine formula, printable store barcodes | Admin, Vendor |
| Live queue | Guest registration, operator dashboard, public board with audio, SSE updates | Guest, Queue Admin, Display |
| NFC | Tag registry, masked-scan attendance, CSV export, vendor-scoped logs | Admin, Vendor |

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Tech Stack

### Backend

| Technology | Version | Used for |
|------------|---------|----------|
| [Laravel](https://laravel.com) | 12.x | Routing, controllers, Eloquent, validation, cache, file storage |
| PHP | 8.2+ (tested on 8.5 CLI) | Runtime; typed properties, enums, constructor promotion |
| PostgreSQL | 15+ | Primary database, including a PL/pgSQL trigger that generates `barang` IDs |
| Laravel UI | 4.6 | Classic auth scaffolding (`Auth::routes()`, Blade auth views) |
| Laravel Socialite | 5.24 | Google OAuth 2.0 login |
| barryvdh/laravel-dompdf | 3.1 | Catalogue, stock, label, and queue-ticket PDFs |
| picqer/php-barcode-generator | 3.2 | Code 128 barcode PNGs for price tags |
| endroid/qr-code | 6.1 | Order QR codes (PNG response) |
| midtrans/midtrans-php | 2.6 | Snap token creation and transaction handling |

### Frontend

| Technology | Version | Used for |
|------------|---------|----------|
| Blade | Laravel 12 | Server-rendered views and layout inheritance |
| Bootstrap | 5.2 (Purple Admin theme) | Dashboard, forms, tables, modals, badges |
| Material Design Icons | Bundled with theme | Navigation and status icons |
| jQuery | 3.7 (CDN) | DOM exercises, DataTables, cascading dropdowns, scanner glue |
| Axios | 1.11 (CDN) | JSON requests for checkout, cashier, regions, menu loading |
| DataTables | 1.13.6 | Client-side table simulation |
| Select2 | 4.1.0 | Searchable region dropdown |
| Chart.js | Bundled with theme | Dashboard demo widgets |
| SweetAlert2 | 11 (CDN) | Checkout / cashier feedback |
| html5-qrcode | 2.3.8 | Camera-based barcode and QR scanning |
| Leaflet + OpenStreetMap | 1.9.4 | Geolocation map and markers |
| Vite | 7 | Asset pipeline (configured; the legacy theme assets are served from `public/assets`) |

### External Services and Browser APIs

| Service / API | Purpose | Required for |
|---------------|---------|--------------|
| Google Identity / OAuth 2.0 | Admin and vendor sign-in | Modules 01–02 |
| Gmail SMTP | Delivering the six-digit OTP | Module 02 |
| Midtrans Snap (sandbox) | Payment popup and webhook | Module 06 |
| emsifa.com region API | Province → regency → district → village data | Module 05 |
| OpenStreetMap tiles | Map background | Module 09 |
| Geolocation API | `navigator.geolocation` coordinates and accuracy | Module 09 |
| Server-Sent Events | `EventSource` stream for queue updates | Module 10 |
| Web NFC | `NDEFReader` for reading tag serial numbers | Module 11 |
| MediaDevices / Canvas | `getUserMedia` webcam capture and Base64 conversion | Modules 07–08 |

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## System Architecture

```mermaid
flowchart TB
    subgraph CL["Client layer"]
        G["Guest / customer<br/>public pages"]
        AV["Admin & vendor<br/>dashboard"]
        QA["Queue operator<br/>dashboard"]
        TV["Queue display<br/>waiting-room screen"]
        PH["Android phone<br/>Chrome + NFC"]
    end

    subgraph APP["Laravel 12 application"]
        RT["routes/web.php<br/>auth + role middleware"]
        AUTH["Authentication<br/>Laravel UI · Socialite · OTP"]
        CTRL["Controllers<br/>one per module"]
        MDL["Eloquent models<br/>relationships + scopes"]
        CACHE[("Cache<br/>antrian_data")]
        SSE["SSE stream<br/>text/event-stream"]
        VIEW["Blade views<br/>Purple Admin theme"]
    end

    DB[("PostgreSQL<br/>koleksi_buku")]
    MT["Midtrans Snap<br/>sandbox + webhook"]
    GG["Google OAuth<br/>Gmail SMTP"]
    EMS["emsifa region API"]
    OSM["OpenStreetMap tiles"]

    G --> RT
    AV --> RT
    QA --> RT
    TV -->|EventSource| SSE
    PH -->|NDEFReader| RT
    RT --> AUTH
    RT --> CTRL
    CTRL --> MDL --> DB
    CTRL --> CACHE
    CACHE --> SSE
    CTRL --> VIEW
    CTRL -->|Snap token| MT
    MT -->|signed callback| CTRL
    AUTH --> GG
    CTRL -->|HTTP client| EMS
    VIEW -->|tiles| OSM
```

**Request lifecycle.** Every browser request enters `routes/web.php`. Public routes (catalogue landing, queue guest,
queue board, QR verification, Midtrans callback) bypass authentication; everything else passes `auth` and, where
needed, `role:...` or `hasRole:...`. Controllers return Blade views or JSON. The layout injects the authenticated
user into a role-aware sidebar. The SSE endpoint deliberately removes session middleware to avoid session locking.

### Roles and Access Matrix

| Capability | Guest / Customer | Admin | Vendor | Queue Admin |
|------------|:----------------:|:-----:|:------:|:-----------:|
| Browse canteen landing page and menus | ✅ | ✅ | ✅ | ✅ |
| Checkout and pay with Midtrans | ✅ | – | – | – |
| View order QR / verification page | ✅ | ✅ | ✅ | ✅ |
| Manage categories, books, reports | – | ✅ | – | – |
| Price tags, barang, cashier | – | ✅ | – | – |
| Manage users and roles | – | ✅ | – | – |
| Customer camera records | – | ✅ | – | – |
| Product barcode scanner | – | ✅ | – | – |
| Geolocation map, list, store barcodes | – | ✅ | – | – |
| Vendor menu and incoming orders | – | – | ✅ | – |
| Vendor geolocation check-in | – | – | ✅ | – |
| Vendor QR order scanner | – | – | ✅ | – |
| NFC scan and vendor-scoped logs | – | ✅ | ✅ | – |
| NFC tag registry (all vendors) | – | ✅ | – | – |
| Queue registration and ticket PDF | ✅ | – | – | – |
| Queue operator dashboard | – | – | – | ✅ |
| Public queue display | ✅ | ✅ | ✅ | ✅ |

> `admin` and `vendor` accounts cannot sign in with a password. `LoginController::credentials()` deliberately appends
> an impossible `id_google = 'required'` condition for those roles, forcing the Google OAuth + OTP path. Queue
> operators (`role = antrian_admin`, `is_antrian_admin = true`) are the only accounts allowed to use manual login.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## System Diagrams

### Use Case Diagram

```mermaid
flowchart LR
    Guest(("Guest /<br/>Customer"))
    Admin(("Admin"))
    Vendor(("Vendor"))
    QAdmin(("Queue<br/>Admin"))
    Screen(("Queue<br/>Display"))

    subgraph SYS["Kantin Buku Digital"]
        UC1(["Browse menu and place order"])
        UC2(["Pay with Midtrans"])
        UC3(["Show order QR code"])
        UC4(["Manage books and categories"])
        UC5(["Generate PDF reports"])
        UC6(["Print price tags"])
        UC7(["Run cashier and scanner"])
        UC8(["Manage customer camera records"])
        UC9(["Monitor geolocation"])
        UC10(["Manage NFC tags and logs"])
        UC11(["Check in at a store"])
        UC12(["Scan order QR"])
        UC13(["Manage menu and orders"])
        UC14(["Register queue number"])
        UC15(["Call and finish queue numbers"])
        UC16(["Display live queue"])
    end

    Guest --> UC1 --> UC2 --> UC3
    Guest --> UC14
    Admin --> UC4
    Admin --> UC5
    Admin --> UC6
    Admin --> UC7
    Admin --> UC8
    Admin --> UC9
    Admin --> UC10
    Vendor --> UC13
    Vendor --> UC11
    Vendor --> UC12
    Vendor --> UC10
    QAdmin --> UC15
    Screen --> UC16
    UC2 -.->|"webhook"| UC15
```

### Module Progression Map

```mermaid
flowchart TB
    subgraph F["Foundation"]
        M01["01 · Layout & Laravel login"] --> M02["02 · Google login & PDF"]
    end
    subgraph BD["Book domain"]
        M03["03 · Price tags on TnJ paper"]
    end
    subgraph BE["Browser essentials"]
        M04["04 · JavaScript & jQuery DOM"] --> M05["05 · AJAX, jQuery & Axios"]
    end
    subgraph CD["Canteen domain"]
        M06["06 · Payment gateway"] --> M07["07 · Barcode, QR & camera"] --> M08["08 · Barcode & QR reader"]
    end
    subgraph RD["Spatial, real-time & devices"]
        M09["09 · Geolocation"] --> M10["10 · SSE live queue"] --> M11["11 · Web NFC"]
    end
    M02 --> M03
    M05 --> M06
    M08 --> M09
    M03 -. "shared layout / auth / DB" .- M06
```

### End-to-End Order and Pickup Flow

```mermaid
flowchart TD
    A["Guest opens /"] --> B["Select vendor"]
    B --> C["Select menu and quantity"]
    C --> D["Cart and total"]
    D --> E["Checkout via Axios"]
    E --> F["Create Guest_xxxxxxx user,<br/>pesanan and detail_pesanans"]
    F --> G["Request Midtrans Snap token"]
    G --> H{"Payment result"}
    H -->|"settlement / capture"| I["Signed webhook<br/>SHA-512 verification"]
    I --> J["status_bayar = Lunas<br/>metode_bayar saved"]
    H -->|"pending"| K["Order stays Pending"]
    J --> L["QR code page /qrcode/{id}/page"]
    L --> M["Guest shows QR at the counter"]
    M --> N["Vendor scans QR at /vendor/scan-qr"]
    N --> O["Order details and payment status"]
    O --> P["Guest registers at /antrian/guest"]
    P --> Q["Queue admin calls the number"]
    Q --> R["SSE updates board and admin table"]
    R --> S["Guest collects the order"]
```

### Role-Based User Flows

**Admin – book back office**

```mermaid
flowchart LR
    L["Login with Google"] --> O["OTP email"] --> D["Dashboard"]
    D --> C["Manage categories & books"]
    D --> P["Generate catalogue / stock PDF"]
    D --> T["Manage barang"]
    T --> LBL["Select items + start cell<br/>print TnJ label PDF"]
    D --> K["Cashier: scan barcode,<br/>cart, save sale"]
    D --> U["Change user roles"]
    D --> CAM["Camera customer records"]
```

**Vendor – canteen operations**

```mermaid
flowchart LR
    L["Login with Google"] --> O["OTP email"] --> D["Vendor dashboard"]
    D --> M["Create menu items<br/>with photo upload"]
    D --> P["View incoming orders<br/>filter status & date"]
    D --> S["Scan order QR"]
    D --> G["Geolocation: set start point"]
    G --> V["Scan store barcode<br/>validate visit distance"]
    D --> N["NFC: scan staff card<br/>or register a tag"]
```

**Guest / queue operator – pickup journey**

```mermaid
flowchart LR
    G["Guest orders and pays"] --> Q["Open /antrian/guest"]
    Q --> F["Enter name + choose vendor"]
    F --> N["Receive 3-digit number"]
    N --> T["Download A5 ticket PDF"]
    N --> B["Watch /antrian/papan"]
    A["Queue admin dashboard"] --> C["Call next number"]
    C --> E["SSE event queue-update"]
    E --> B
    B --> P["Audio announcement<br/>and highlighted number"]
```

> The queue flow is intentionally decoupled from payment records: the queue stores a free-text name and a vendor,
> not a `pesanan_id`. That keeps the SSE exercise self-contained.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Payment Gateway Sequence

```mermaid
sequenceDiagram
    autonumber
    participant U as Guest
    participant P as POS page (Axios)
    participant C as CustomerController
    participant DB as PostgreSQL
    participant M as Midtrans Snap
    participant W as /midtrans/callback

    U->>P: Select menus and checkout
    P->>C: POST /customer/api/checkout
    C->>DB: Create guest user + pesanan + details
    C->>M: Snap::getSnapToken(order_id, gross_amount)
    M-->>C: snap_token
    C->>DB: Save snap_token
    C-->>P: {snap_token, pesanan_id}
    P->>M: snap.pay(token)
    U->>M: Complete payment
    M-->>W: POST signed notification
    W->>W: SHA-512(order_id + status_code + gross_amount + serverKey)
    alt signature valid and settlement/capture
        W->>DB: status_bayar = Lunas, metode_bayar = payment_type
    else pending or invalid
        W->>W: No status change
    end
    P-->>U: QR code page /qrcode/{id}/page
```

The webhook route is excluded from CSRF in `bootstrap/app.php`; otherwise Midtrans could never post to it.

### Real-Time Queue Sequence (SSE)

```mermaid
sequenceDiagram
    autonumber
    participant G as Guest
    participant A as Queue admin
    participant C as Cache (antrian_data)
    participant S as /antrian/sse
    participant B as Queue board

    G->>A: Register queue number
    A->>C: Rebuild queue snapshot
    A->>A: Panggil nomor berikutnya
    A->>C: Rebuild snapshot after status change
    B->>S: EventSource connection
    S->>C: Read cached snapshot
    S-->>B: event: queue-update + JSON
    S-->>B: close connection
    Note over B: EventSource reconnects automatically
    B->>B: Update number, stats, table and play ding-dong
```

The endpoint sends **one** event and closes. The browser's `EventSource` reconnects, producing a lightweight
long-polling behaviour without holding PHP workers open. The cache is rebuilt by both the guest and admin
controllers after every mutation.

### NFC Attendance Sequence

```mermaid
sequenceDiagram
    autonumber
    participant P as Vendor / Admin phone
    participant N as NDEFReader
    participant C as NfcController
    participant DB as nfc_tags / absensi_nfc_logs

    P->>N: ndef.scan()
    P->>N: Tap NFC card
    N-->>P: serialNumber
    P->>C: POST /nfc/scan/proses (serial, tipe_log)
    C->>DB: Find tag by serial_number
    alt tag missing
        C-->>P: 404 Kartu NFC tidak terdaftar
    else tag inactive
        C-->>P: 400 Kartu NFC tidak aktif
    else vendor mismatch
        C-->>P: 403 Kartu bukan milik vendor Anda
    else valid
        C->>DB: Insert absensi log (masuk / keluar)
        C-->>P: 200 nama, tipe, waktu
    end
    P->>P: Show result card and play feedback
```

### Geolocation Check-In Flow

```mermaid
flowchart TD
    V["Vendor opens<br/>Titik Kunjungan"] --> CAM["Scan store barcode<br/>html5-qrcode / manual"]
    CAM --> API["GET /api/barcodes/{code}"]
    API --> FOUND{"Store found?"}
    FOUND -->|"no"| ERR["Show error"]
    FOUND -->|"yes"| GPS["navigator.geolocation<br/>latitude, longitude, accuracy"]
    GPS --> POST["POST /vendor/geolocation/store"]
    POST --> HAV["Haversine distance<br/>vendor ↔ store"]
    HAV --> CHECK{"distance ≤ store accuracy?"}
    CHECK -->|"yes"| OK["status = diterima"]
    CHECK -->|"no"| NO["status = ditolak"]
    OK --> SAVE[("geolocations")]
    NO --> SAVE
    SAVE --> MAP["Admin Leaflet map<br/>blue = start, green/red = visit"]
```

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ VENDORS : owns
    USERS ||--o{ ANTRIANS : calls
    USERS ||--o{ NFC_TAGS : holds
    USERS ||--o{ ABSENSI_NFC_LOGS : operates
    USERS ||--o{ GEOLOCATIONS : records
    VENDORS ||--o{ MENUS : offers
    VENDORS ||--o{ ANTRIANS : serves
    VENDORS ||--o{ NFC_TAGS : assigns
    PESANANS ||--o{ DETAIL_PESANANS : contains
    MENUS ||--o{ DETAIL_PESANANS : ordered_as
    NFC_TAGS ||--o{ ABSENSI_NFC_LOGS : produces
    KATEGORI ||--o{ BUKU : classifies
    BARANG ||--o{ PENJUALAN_DETAIL : sold_in
    PENJUALAN ||--o{ PENJUALAN_DETAIL : contains

    USERS {
        bigint id PK
        string name
        string email
        string id_google
        string otp
        string role
        boolean is_antrian_admin
        bigint vendor_id FK
    }
    VENDORS {
        bigint id PK
        bigint user_id FK
        string nama_vendor
    }
    MENUS {
        bigint id PK
        bigint vendor_id FK
        string nama_menu
        int harga
        string path_gambar
    }
    PESANANS {
        bigint id PK
        string nama
        int total
        string metode_bayar
        string status_bayar
        string snap_token
    }
    DETAIL_PESANANS {
        bigint id PK
        bigint pesanan_id FK
        bigint menu_id FK
        int jumlah
        int harga
        int subtotal
    }
    ANTRIANS {
        bigint id PK
        string nomor
        string nama
        bigint vendor_id FK
        bigint user_id FK
        string status
        timestamp dipanggil_pada
        timestamp keterlambatan_pada
    }
    NFC_TAGS {
        bigint id PK
        string serial_number
        bigint user_id FK
        bigint vendor_id FK
        string nama_pemilik
        string tipe
        string status
    }
    ABSENSI_NFC_LOGS {
        bigint id PK
        bigint nfc_tag_id FK
        bigint user_id FK
        bigint vendor_id FK
        string tipe_log
        timestamp scanned_at
    }
    GEOLOCATIONS {
        bigint id PK
        decimal latitude
        decimal longitude
        decimal accuracy
        string type
        string barcode
        string status
        bigint user_id FK
    }
    BARCODES {
        bigint id PK
        string barcode
        string nama_toko
        decimal latitude
        decimal longitude
        decimal accuracy
    }
```

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Module Documentation

Each section follows the same pattern: the original course assignment, what was actually implemented, how it works,
where the code lives, and the screenshots captured from the running application.

The screenshots were taken from the seeded PostgreSQL database at a 1440 × 900 viewport. Full-page captures include the
role-aware sidebar, so the active menu is part of the evidence.

### Module 01 — Layouting and Laravel Login

**Course assignment:** build the application shell and a working Laravel authentication flow.

**Implemented**

* A Blade layout (`layouts/app.blade.php`) composed of `header`, `navbar`, `sidebar`, `footer`, `style-global`, and
  `javascript-global` partials, wrapping all authenticated pages with the Purple Admin / Bootstrap 5 theme.
* Laravel UI authentication scaffolding: login, registration, password reset, password confirmation, and email
  verification routes generated by `Auth::routes()`.
* A **role-aware sidebar**. Admin, vendor, and queue-operator menus are rendered from `Auth::user()->role`, so one
  layout serves three different consoles.
* Custom `EnsureUserHasRole` middleware, aliased as both `role` and `hasRole`, plus `EnsureUserIsAntrianAdmin`.
* A role-aware login controller: queue operators may use email + password; admin and vendor accounts are forced
  through Google OAuth.

**How it works**

1. `routes/web.php` wraps the dashboard and module routes in `auth` (and where required `role`/`hasRole`).
2. `layouts/sidebar.blade.php` checks the authenticated role and renders only the permitted menu groups.
3. Manual login calls `LoginController::credentials()`. For `admin` and `vendor` roles the method injects a
   deliberately unsatisfiable `id_google = 'required'` condition, which blocks password login.
4. Successful queue-operator login redirects to `antrian.admin`; all other users go to `/dashboard`.

| Login | Admin dashboard |
|---|---|
| ![Login page](docs/screenshots/01-login.png) | ![Admin dashboard](docs/screenshots/02-dashboard-admin.png) |

| Vendor dashboard | Queue operator dashboard |
|---|---|
| ![Vendor dashboard](docs/screenshots/28-dashboard-vendor.png) | ![Queue admin dashboard](docs/screenshots/36-antrian-admin.png) |

**Key files:** `resources/views/layouts/*`, `resources/views/auth/*`, `app/Http/Controllers/Auth/LoginController.php`,
`app/Http/Middleware/EnsureUserHasRole.php`, `app/Http/Middleware/EnsureUserIsAntrianAdmin.php`.

> The dashboard widgets (`Weekly Sales`, `Traffic Sources`, `Recent Tickets`) are still theme demo data. They are not
> connected to the database yet and are listed in [technical debt](#known-limitations-and-technical-debt).

### Module 02 — Google Login and PDF Generator

**Course assignment:** add Google sign-in with a second verification factor, and generate PDF documents.

**Implemented**

* Google OAuth via Laravel Socialite (`/auth/google` → `/auth/google/callback`).
* Automatic user provisioning: an unknown Google account is stored with `id_google`, `avatar`, and a null password.
* A six-digit OTP (`rand(100000, 999999)`) stored on the user, emailed through `OTPMail`, and verified on
  `/auth/otp`. Only then is `Auth::login()` called.
* Two DomPDF reports: an A4 **landscape catalogue** and an A4 **portrait stock report**, both with a university
  letterhead.
* A third PDF consumer appears in Module 10: the A5 queue ticket.

**How it works**

1. `GoogleController@redirectToGoogle` hands control to Google.
2. The callback finds or creates the user, writes a fresh OTP, and sends the email.
3. The OTP form compares the submitted code with `users.otp`; a match clears the code and starts the session.
4. `LaporanController` loads `Buku::with('kategori')` and streams the PDF with `Pdf::loadView(...)`.

![PDF report selection](docs/screenshots/04-laporan-pdf.png)

**Key files:** `app/Http/Controllers/Auth/GoogleController.php`, `app/Mail/OTPMail.php`,
`resources/views/emails/otp.blade.php`, `resources/views/auth/otp.blade.php`,
`app/Http/Controllers/LaporanController.php`, `resources/views/laporan/pdf_*.blade.php`.

> This module depends on live Google credentials and Gmail SMTP. Without them the button still renders, but the
> callback cannot complete. Configure `GOOGLE_*` and `MAIL_*` before testing.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Module 03 — Price Tags on TnJ Paper

**Course assignment:** print UMKM price tags on pre-cut TnJ108 label paper using barcodes.

**Implemented**

* CRUD for `barang` (item name and price) with PostgreSQL generating the primary key through a PL/pgSQL trigger:
  `YYMMDD` + a two-digit daily sequence (for example `26030101`).
* A label composer: the operator selects items plus a **starting cell** (`start_x` 1–5, `start_y` 1–8) so labels
  can continue on a partially used sheet.
* Code 128 barcodes generated as PNG with `picqer/php-barcode-generator` and embedded as Base64 in the PDF.
* A custom DomPDF page of **595.28 × 481.89 pt** holding a **5 column × 8 row** grid = 40 labels.
* A companion cashier page that looks up a barcode and stores the sale in `penjualan` and `penjualan_detail`.

**How it works**

1. The migration creates the table, the `func_generate_id_barang()` function, and the `trigger_id_barang` trigger.
2. `BarangController@cetakLabel` maps the chosen start cell to a linear index in a 40-slot array.
3. Each selected item receives `barcode_base64`; empty slots stay `null` so the printed sheet preserves alignment.
4. The PDF is streamed as `Label_TnJ108.pdf`.

| Barang management | Barcode label preview |
|---|---|
| ![Barang list](docs/screenshots/05-tag-harga-barang.png) | ![Barcode print page](docs/screenshots/37-barcode-print.png) |

![Cashier using barcode lookup](docs/screenshots/10-kasir-pos.png)

**Key files:** `database/migrations/2026_03_01_050242_create_barang_table.php`,
`app/Http/Controllers/BarangController.php`, `resources/views/barang/*`,
`resources/views/barang/pdf_label.blade.php`, `app/Http/Controllers/KasirController.php`.

> PostgreSQL is required for this module: the ID generator is a database trigger, not Eloquent logic. A MySQL-only
> installation will not have `id_barang` populated.

### Module 04 — JavaScript and jQuery HTML DOM

**Course assignment:** manipulate the DOM with vanilla JavaScript and jQuery.

**Implemented**

* `/simulasi-produk` — a fully client-side product table. Submit adds a row, clicking a row opens an edit/delete
  modal, and all changes stay in the DOM (no network request, no database).
* `/simulasi-datatables` — the same idea rendered with DataTables for searching, sorting, and pagination.

**How it works**

1. `#btnSubmit` reads the two inputs, validates them, and appends a `<tr>` with a generated counter ID.
2. Clicking a row copies its cells into the modal inputs and stores the row reference in `selectedRow`.
3. `#btnUbah` writes the modal values back; `#btnHapus` removes the row and restores the empty-state row when needed.

| jQuery DOM table | DataTables variant |
|---|---|
| ![jQuery DOM simulation](docs/screenshots/07-simulasi-jquery-dom.png) | ![DataTables simulation](docs/screenshots/08-simulasi-datatables.png) |

**Key files:** `resources/views/simulasi/simulasi-index.blade.php`,
`resources/views/simulasi/simulasi-datatables.blade.php`.

### Module 05 — AJAX with jQuery and Axios

**Course assignment:** fetch data asynchronously with both jQuery AJAX and Axios.

**Implemented**

* A four-level Indonesian region selector: province → regency → district → village.
* **jQuery `$.get`** loads the provinces; **Axios** loads regencies, districts, and villages.
* `WilayahController` proxies the public `emsifa.com/api-wilayah-indonesia` endpoints through Laravel's HTTP client,
  avoiding browser CORS issues.
* A Select2 variant at `/simulasi-wilayah` for searchable dropdowns.
* A cashier flow that uses Axios for both barcode lookup and saving a sale.

**How it works**

1. On page load, jQuery requests `/api-wilayah/provinsi` and fills the first `<select>`.
2. A change handler enables the next select, calls the Axios endpoint, and clears downstream selections.
3. The cashier calls `/api-kasir/barang/{kode}`, appends a cart row, then posts the cart to `/api-kasir/simpan`.

| Cascading regions | Cashier (Axios) |
|---|---|
| ![Region selector](docs/screenshots/09-wilayah-ajax.png) | ![Cashier](docs/screenshots/10-kasir-pos.png) |

**Key files:** `resources/views/wilayah/index.blade.php`, `resources/views/simulasi/simulasi-wilayah.blade.php`,
`app/Http/Controllers/WilayahController.php`, `app/Http/Controllers/KasirController.php`,
`resources/views/kasir/index.blade.php`.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Module 06 — Payment Gateway

**Course assignment:** integrate an online payment gateway and hand the customer a verifiable receipt.

**Implemented**

* A public canteen landing page (`/`) with vendor → menu → detail selection and a cart.
* Guest accounts generated on the fly: `Guest_0000001`, `Guest_0000002`, … with a dummy email and random password.
* `Pesanan` and `DetailPesanan` persistence inside a database transaction.
* Midtrans Snap token creation through `midtrans/midtrans-php`, returned to Snap.js in the browser.
* A CSRF-exempt webhook (`POST /midtrans/callback`) that verifies the SHA-512 signature and marks the order
  `Lunas` with the actual `payment_type`.
* An order QR code (Endroid) pointing to `/pesanan/{id}/verifikasi`, plus a formatted QR page for the customer.

**How it works**

1. `CustomerController@checkout` validates `total` and `items`, creates the guest user and order, then asks Midtrans
   for a Snap token.
2. Snap.js opens the sandbox payment popup. Payment happens on Midtrans, not in this application.
3. Midtrans posts a notification. The controller recomputes
   `hash('sha512', order_id . status_code . gross_amount . serverKey)` and compares it with `signature_key`.
4. On `capture` or `settlement`, the order is marked paid. The order ID is parsed from `ORD-{id}-{timestamp}`.
5. The customer receives `/qrcode/{id}/page`; `/pesanan/{id}/verifikasi` is the public verification target.

| Canteen landing page | Order QR page |
|---|---|
| ![Canteen landing](docs/screenshots/22-customer-pos-landing.png) | ![Order QR](docs/screenshots/26-qr-pesanan.png) |

![Order verification via QR](docs/screenshots/27-verifikasi-pesanan.png)

**Key files:** `app/Http/Controllers/CustomerController.php`, `resources/views/customer/pos.blade.php`,
`resources/views/customer/show-qr.blade.php`, `resources/views/customer/verify.blade.php`,
`resources/views/layouts/...`, `bootstrap/app.php` (CSRF exception).

> Midtrans is configured for **sandbox**. The webhook needs a public URL (ngrok, Cloudflare Tunnel, or a deployed
> host); `localhost` cannot receive Midtrans notifications.

### Module 07 — Barcode, QR Code, and Camera Access

**Course assignment:** use the device camera to capture customer photos and store them in two different ways.

**Implemented**

* `/customer-data` — customer list with photo thumbnails, detail page, and delete.
* **Variant 1 (blob):** `getUserMedia` → `<video>` → `<canvas>` → `toDataURL('image/jpeg')` → Base64 stored in
  `customers.foto_blob` (a `longText` column).
* **Variant 2 (file):** the same capture is converted to a `File` with `FormData`, uploaded to
  `storage/app/public/uploads/customers`, and the public path is stored in `customers.foto_path`.
* Camera stream cleanup on cancel, capture, and page unload.

**How it works**

1. The operator clicks “Start camera”; the browser asks for permission and streams into a video element.
2. Capture draws the current frame to a canvas. Variant 1 keeps the data URL; Variant 2 converts it to a Blob/File.
3. `CustomerAccessController@storeBlob` / `storeFile` validates and persists the record.
4. The `foto_url` accessor prefers the blob, then falls back to the uploaded file path.

| Customer list | Camera capture (blob) |
|---|---|
| ![Customer list](docs/screenshots/12-data-customer.png) | ![Blob capture](docs/screenshots/13-customer-kamera-blob.png) |

| Camera capture (file upload) | Vendor menu with photo upload |
|---|---|
| ![File capture](docs/screenshots/14-customer-kamera-file.png) | ![Vendor menu](docs/screenshots/29-vendor-menu.png) |

**Key files:** `app/Http/Controllers/CustomerAccessController.php`,
`resources/views/customer-data/*`, `app/Models/Customer.php`.

> `getUserMedia` requires a secure context. `http://localhost` works; a LAN IP such as `http://192.168.x.x` does
> not, unless served over HTTPS or tunnelled.

### Module 08 — Barcode and QR Code Reader

**Course assignment:** read product barcodes and order QR codes with the camera.

**Implemented**

* **Admin product scanner** (`/scanner`): html5-qrcode preview, automatic detection, a beep from
  `public/sounds/notification.mp3`, auto-stop after a successful read, manual barcode input as fallback, and a
  result card showing ID, name, and price from `barang`.
* **Vendor order scanner** (`/vendor/scan-qr`): scans the QR that Module 06 generated. The QR contains the
  verification URL; the page extracts the order ID, calls `/vendor/scan/order/{id}`, and renders items, quantities,
  subtotals, vendor names, and payment status.

**How it works**

1. `Html5Qrcode` starts the rear camera and calls `cekBarang` with the decoded text.
2. The controller looks up `barang.id_barang`, returning `{id_barang, nama, harga}` or a 404 JSON message.
3. For order pickup, the scanned URL is parsed with a regular expression; the ID is fetched and displayed in a modal.
4. Both screens keep a manual input path so the feature can be demonstrated on a laptop without a camera.

| Admin barcode scanner | Vendor order scanner |
|---|---|
| ![Barcode scanner](docs/screenshots/15-scanner-barcode.png) | ![Vendor QR scanner](docs/screenshots/31-vendor-scan-qr.png) |

**Key files:** `app/Http/Controllers/ScannerBarangController.php`, `app/Http/Controllers/VendorScanController.php`,
`resources/views/scanner/index.blade.php`, `resources/views/vendor/scan/index.blade.php`.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Module 09 — Geolocation

**Course assignment:** use the browser Geolocation API, map the results, and validate a vendor visit against a
store location.

**Implemented**

* `geolocations` (visit logs) and `barcodes` (master store locations with an allowed radius).
* **Admin:** Leaflet + OpenStreetMap map, filterable location list, manual location entry, delete, and a printable
  barcode label for each store.
* **Vendor:** “Titik Awal” records the vendor's starting position. “Titik Kunjungan” scans a store barcode (or
  accepts manual input), reads the current position, and posts the visit.
* Distance validation with the **Haversine formula** (Earth radius 6,371,000 m). A visit is `diterima` when the
  measured distance is less than or equal to the store's `accuracy` radius; otherwise it is `ditolak`.
* JSON APIs for the map and for vendor-scoped data.

**How it works**

1. Vendor opens `/vendor/geolocation/titik-kunjungan` and scans a store barcode.
2. `GET /api/barcodes/{barcode}` returns the store's latitude, longitude, and accuracy.
3. The page calls `navigator.geolocation.getCurrentPosition` and posts latitude, longitude, accuracy, and the
   barcode record to `/vendor/geolocation/store`.
4. `GeolocationController@vendorStore` computes the Haversine distance and stores `status` as `diterima` or
   `ditolak`.
5. Admin map colours markers: blue for start points, green for accepted visits, red for rejected visits.

| Admin map | Location list |
|---|---|
| ![Geolocation map](docs/screenshots/16-geolocation-map.png) | ![Location list](docs/screenshots/17-geolocation-list.png) |

| Master store barcodes | Vendor start point |
|---|---|
| ![Store barcode list](docs/screenshots/18-master-barcode.png) | ![Vendor start point](docs/screenshots/32-vendor-titik-awal.png) |

![Vendor visit check-in](docs/screenshots/33-vendor-titik-kunjungan.png)

**Key files:** `app/Http/Controllers/GeolocationController.php`, `app/Http/Controllers/BarcodeController.php`,
`app/Models/Geolocation.php`, `app/Models/Barcode.php`, `resources/views/geolocation/*`,
`resources/views/vendor/geolocation/*`.

> Accuracy values come from the device and can vary by tens of metres. The store radius is therefore a business
> decision, not a guarantee. The implementation also accepts a manual barcode for testing indoors.

### Module 10 — Server-Sent Events: Real-Time Queue System

**Course assignment:** implement a real-time queue with Server-Sent Events and three distinct roles.

**Implemented**

* `antrians` table with a global three-digit number, free-text name, vendor, status
  (`menunggu`, `dipanggil`, `terlambat`, `selesai`), and timestamps.
* **Guest registration** (`/antrian/guest`) with mandatory vendor selection, success page, A5 PDF ticket, and a link
  to the public board.
* **Operator dashboard** (`/antrian/admin`): live statistics, call next, finish, mark late, recall, and reset today.
  Calling the next number automatically marks any previously called number as late.
* **Public board** (`/antrian/papan`): large called number, waiting list, counters, and a ding-dong announcement.
* **SSE endpoint** (`/antrian/sse`): sends one `queue-update` event from the `antrian_data` cache and closes; the
  browser reconnects automatically.
* Role protection through `role:antrian_admin` and a dedicated seeded operator account.

**How it works**

1. Registration creates the next number (`max(nomor) + 1`, zero-padded to three digits) and rebuilds the cache.
2. Every admin action mutates the rows and calls the same `updateSseCache()` helper.
3. The snapshot contains `dipanggil`, four statistics, the waiting list, and the full day's table.
4. The board and dashboard open `EventSource('/antrian/sse')`, update the DOM, and play `dingdong.mp3` when the
   called number changes.

| Guest registration | Success page and PDF action |
|---|---|
| ![Queue registration](docs/screenshots/23-antrian-guest.png) | ![Queue success](docs/screenshots/24-antrian-sukses.png) |

| Public queue board | Operator dashboard |
|---|---|
| ![Queue board](docs/screenshots/25-antrian-papan.png) | ![Queue admin](docs/screenshots/36-antrian-admin.png) |

**Key files:** `app/Models/Antrian.php`, `app/Http/Controllers/AntrianGuestController.php`,
`app/Http/Controllers/AntrianAdminController.php`, `app/Http/Controllers/AntrianSSEController.php`,
`app/Http/Controllers/AntrianPapanController.php`, `resources/views/antrian/*`,
`database/seeders/AntrianAdminSeeder.php`.

> **Important for local testing:** the admin and board views currently hard-code the SSE URL as
> `/project-workshop-pwbf/public/antrian/sse` (a Laragon path). When running `php artisan serve`, change it to
> `/antrian/sse` or the board will keep reconnecting to a 404. See
> [known limitations](#known-limitations-and-technical-debt).

<p align="right">(<a href="#readme-top">back to top</a>)</p>

### Module 11 — Web NFC API

**Course assignment:** use Web NFC to build a staff attendance feature for vendors.

**Implemented**

* `nfc_tags` (registered cards) and `absensi_nfc_logs` (scan history), with vendor ownership and tag status
  (`aktif`, `nonaktif`, `hilang`).
* **Admin:** scan page, full tag CRUD, log list with vendor/type/date filters, and CSV export.
* **Vendor:** scan page scoped to the vendor's own cards, staff tag registration, and vendor-scoped logs.
* Browser integration with `NDEFReader`; the scan reads `event.serialNumber` and posts it with the selected
  direction (`masuk` / `keluar`).
* Server-side validation for unknown cards, inactive cards, and vendor mismatch.

**How it works**

1. The operator selects “Masuk” or “Keluar” and presses **Mulai Scan NFC**.
2. `ndef.scan()` starts listening. Tapping a card returns its serial number.
3. The page posts `{serial_number, tipe_log}` with the CSRF token to the role-specific endpoint.
4. The controller finds the tag, checks status and vendor ownership, writes the log, and returns owner, type, and
   time for the result card.
5. Admin logs can be filtered and downloaded as CSV; vendor logs are automatically restricted to their own vendor.

| Admin NFC scanner (desktop) | Vendor NFC scanner |
|---|---|
| ![Admin NFC scanner](docs/screenshots/19-nfc-scan-admin.png) | ![Vendor NFC scanner](docs/screenshots/34-vendor-nfc-scan.png) |

| NFC tag registry | Attendance logs |
|---|---|
| ![NFC tags](docs/screenshots/20-nfc-tags-admin.png) | ![NFC logs](docs/screenshots/21-nfc-logs-admin.png) |

<div align="center">
  <img src="docs/screenshots/38-nfc-scan-mobile.png" width="300" alt="NFC scan page on a mobile viewport">
  <br>
  <sub>Mobile layout of the NFC scan page — the target environment for Web NFC.</sub>
</div>

**Key files:** `app/Http/Controllers/NfcController.php`, `app/Http/Controllers/AdminNfcController.php`,
`app/Http/Controllers/VendorNfcController.php`, `app/Models/NfcTag.php`, `app/Models/AbsensiNfcLog.php`,
`resources/views/nfc/*`, `resources/views/vendor/nfc/*`.

> Web NFC is available only in **Chrome for Android** over **HTTPS** (localhost is the exception for desktop
> testing, but desktop Chrome has no NFC radio). The page degrades to an alert when `NDEFReader` is unavailable.
> The card's serial number is the identity used by this implementation; NDEF payload records are not parsed.

### Screenshot Index

| # | Screen | File |
|---|--------|------|
| 01 | Login | `docs/screenshots/01-login.png` |
| 02 | Admin dashboard | `docs/screenshots/02-dashboard-admin.png` |
| 03 | Book catalogue | `docs/screenshots/03-katalog-buku.png` |
| 04 | PDF report selection | `docs/screenshots/04-laporan-pdf.png` |
| 05 | Barang / price tags | `docs/screenshots/05-tag-harga-barang.png` |
| 06 | Categories | `docs/screenshots/06-kategori.png` |
| 07 | jQuery DOM simulation | `docs/screenshots/07-simulasi-jquery-dom.png` |
| 08 | DataTables simulation | `docs/screenshots/08-simulasi-datatables.png` |
| 09 | Cascading regions | `docs/screenshots/09-wilayah-ajax.png` |
| 10 | Cashier POS | `docs/screenshots/10-kasir-pos.png` |
| 11 | User and role management | `docs/screenshots/11-kelola-pengguna.png` |
| 12–14 | Customer records and camera | `docs/screenshots/12-data-customer.png` … |
| 15 | Product barcode scanner | `docs/screenshots/15-scanner-barcode.png` |
| 16–18 | Geolocation map, list, store barcodes | `docs/screenshots/16-geolocation-map.png` … |
| 19–21 | NFC scan, tags, logs | `docs/screenshots/19-nfc-scan-admin.png` … |
| 22 | Canteen landing page | `docs/screenshots/22-customer-pos-landing.png` |
| 23–25 | Queue registration, success, board | `docs/screenshots/23-antrian-guest.png` … |
| 26–27 | Order QR and verification | `docs/screenshots/26-qr-pesanan.png` … |
| 28–35 | Vendor console | `docs/screenshots/28-dashboard-vendor.png` … |
| 36 | Queue operator dashboard | `docs/screenshots/36-antrian-admin.png` |
| 37 | Barcode print preview | `docs/screenshots/37-barcode-print.png` |
| 38 | NFC mobile view | `docs/screenshots/38-nfc-scan-mobile.png` |

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Database Design

The connection is PostgreSQL (`DB_CONNECTION=pgsql`) and the reference database is `koleksi_buku`. Eloquent models
use a mixture of Laravel conventions and legacy table names:

| Table | Model | Primary key | Notes |
|-------|-------|-------------|-------|
| `users` | `User` | `id` | Google identity, OTP, role, queue flag, optional vendor link |
| `vendors` | `Vendor` | `id` | One profile per vendor account |
| `menus` | `Menu` | `id` | Vendor menu with image path |
| `pesanans` | `Pesanan` | `id` | Order header, Midtrans token and status |
| `detail_pesanans` | `DetailPesanan` | `id` | Order lines with price snapshot |
| `customers` | `Customer` | `id` | Camera photo as Base64 blob or file path |
| `barang` | `Barang` | `id_barang` (string) | ID generated by a PostgreSQL trigger |
| `penjualan` | – (query builder) | `id_penjualan` | Cashier sale header |
| `penjualan_detail` | – (query builder) | `id_penjualan_detail` | Cashier sale lines |
| `kategori` | `Kategori` | `idkategori` | Legacy singular table name |
| `buku` | `Buku` | `idbuku` | Legacy singular table name |
| `antrians` | `Antrian` | `id` | Queue number, status, call timestamps |
| `nfc_tags` | `NfcTag` | `id` | Card serial, owner, type, status |
| `absensi_nfc_logs` | `AbsensiNfcLog` | `id` | Masuk/keluar scan history |
| `geolocations` | `Geolocation` | `id` | Start point and visit logs |
| `barcodes` | `Barcode` | `id` | Store master location + radius |

### Selected column semantics

| Column | Meaning |
|--------|---------|
| `users.role` | `admin`, `vendor`, `customer`, `antrian_admin`; `staff` is referenced by NFC registration but has no dedicated UI |
| `users.is_antrian_admin` | Must be `true` together with `role = antrian_admin` for manual login |
| `users.vendor_id` | Links a vendor or staff account to a vendor profile |
| `antrians.nomor` | Globally unique, zero-padded three-digit number (`001`, `002`, …) |
| `antrians.status` | `menunggu` → `dipanggil` → `selesai`, with `terlambat` as the missed-call branch |
| `geolocations.type` | `titik_awal` or `titik_kunjungan` |
| `geolocations.status` | `diterima` / `ditolak`, computed from Haversine distance vs. store accuracy |
| `nfc_tags.serial_number` | Unique card serial read by `NDEFReader` |
| `absensi_nfc_logs.tipe_log` | `masuk` or `keluar` |

**Indexes and constraints.** `antrians.nomor` is unique; `barcodes.barcode` is unique; `nfc_tags.serial_number` is
unique and indexed; `absensi_nfc_logs` indexes `nfc_tag_id`, `user_id`, `vendor_id`, `tipe_log`, and `scanned_at`.
Foreign keys cascade on vendor/menu/order deletion and set null where the history should survive (queue caller,
geolocation user is cascade, NFC vendor on delete set null).

**Why the schema is mixed.** Early modules used natural keys and Indonesian table names (`kategori`, `buku`,
`barang`). Later modules adopted Laravel conventions (`vendors`, `menus`, `pesanans`). The repository keeps both
rather than rewriting earlier assignments.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Routes and API Reference

### Public and guest routes

| Method | URI | Handler | Purpose |
|--------|-----|---------|---------|
| GET | `/` | `CustomerController@index` | Canteen landing page |
| GET | `/customer/api/menu-by-vendor/{id}` | `CustomerController@getMenuByVendor` | Menus for a vendor |
| GET | `/customer/api/menu-detail/{id}` | `CustomerController@getMenuDetail` | Single menu detail |
| POST | `/customer/api/checkout` | `CustomerController@checkout` | Create guest, order, Snap token |
| POST | `/midtrans/callback` | `CustomerController@midtransCallback` | Signed payment webhook |
| GET | `/qrcode/{id}` | `CustomerController@generateQRCode` | Raw PNG QR |
| GET | `/qrcode/{id}/page` | `CustomerController@showQrPage` | Styled QR page |
| GET | `/pesanan/{id}/verifikasi` | `CustomerController@verifyPesanan` | Public order verification |
| GET | `/antrian/guest` | `AntrianGuestController@guest` | Queue registration form |
| POST | `/antrian/daftar` | `AntrianGuestController@daftar` | Create queue number |
| GET | `/antrian/sukses/{antrian}` | `AntrianGuestController@sukses` | Ticket and actions |
| GET | `/antrian/cetak-pdf/{antrian}` | `AntrianGuestController@cetakPdf` | A5 ticket PDF |
| GET | `/antrian/papan` | `AntrianPapanController@index` | Public queue display |
| GET | `/antrian/sse` | `AntrianSSEController@stream` | SSE stream (no session) |
| GET | `/auth/google` | `GoogleController@redirectToGoogle` | Start OAuth |
| GET | `/auth/google/callback` | `GoogleController@handleGoogleCallback` | OAuth callback + OTP |
| GET/POST | `/auth/otp` | `GoogleController` | OTP form and verification |

### Authenticated admin routes

| Method | URI | Purpose |
|--------|-----|---------|
| Resource | `/kategori`, `/buku` | Catalogue CRUD |
| GET | `/laporan` | Report selection |
| GET | `/laporan/katalog-pdf`, `/laporan/stok-pdf` | DomPDF reports |
| Resource | `/barang` | Price-tag items |
| POST | `/barang/cetak-label` | Generate TnJ label sheet |
| GET | `/kasir` | Cashier UI |
| GET | `/api-kasir/barang/{kode}` | Barcode lookup |
| POST | `/api-kasir/simpan` | Save sale |
| GET/PATCH | `/kelola-user`, `/kelola-user/{id}/role` | User role management |
| Various | `/customer-data/*` | Camera records |
| GET/POST | `/scanner`, `/scanner/cek-barang` | Product scanner |
| Various | `/geolocation/*` | Map, list, create, delete |
| Resource | `/geolocation/barcode/*` | Store barcodes + print |
| GET/POST | `/api/geolocation`, `/api/barcodes` | JSON APIs |
| Various | `/nfc/*` | Scan, tags, logs, CSV export (admin role) |
| Various | `/vendor/*` | Vendor menu, orders, scan, geolocation, NFC |

### Queue operator routes (`role:antrian_admin`)

| Method | URI | Purpose |
|--------|-----|---------|
| GET | `/antrian/admin` | Operator dashboard |
| POST | `/antrian/admin/panggil` | Call next number |
| POST | `/antrian/admin/selesai/{antrian}` | Mark finished |
| POST | `/antrian/admin/terlambat/{antrian}` | Mark late |
| POST | `/antrian/admin/panggil-ulang/{antrian}` | Recall |
| POST | `/antrian/admin/reset` | Delete today's queue |

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Getting Started

### Prerequisites

| Requirement | Notes |
|-------------|-------|
| PHP 8.2+ | Extensions: `pdo_pgsql`, `pgsql`, `mbstring`, `openssl`, `fileinfo`, `gd`/`imagick` for image work |
| Composer 2 | Dependency installation |
| Node.js 20+ and npm | Vite asset pipeline (optional for the legacy theme assets) |
| PostgreSQL 15+ | Required for the `barang` trigger and `enum` columns |
| Laragon / XAMPP | Recommended on Windows; Laragon is what the original project used |
| Google Cloud project | OAuth client + Gmail app password/SMTP |
| Midtrans sandbox account | Client key, server key, merchant ID |
| Android phone with Chrome | For Web NFC (Module 11) |
| Webcam | For camera modules (07–09) |

### Installation

```bash
# 1. Clone
git clone https://github.com/viesloxy/sistem-manajemen-buku-wpwbf.git
cd sistem-manajemen-buku-wpwbf

# 2. PHP and JavaScript dependencies
composer install
npm install

# 3. Environment
cp .env.example .env
php artisan key:generate

# 4. Configure the database in .env, then create the schema
php artisan migrate --seed

# 5. Public storage for uploaded customer photos
php artisan storage:link

# 6. Build front-end assets (only needed if you change resources/js or resources/sass)
npm run build

# 7. Run
php artisan serve
```

Open <http://127.0.0.1:8000>.

### Environment Variables

| Key | Example | Why it matters |
|-----|---------|----------------|
| `APP_URL` | `http://localhost:8000` | Used by QR verification URLs |
| `DB_CONNECTION` | `pgsql` | The schema relies on PostgreSQL features |
| `DB_DATABASE` | `koleksi_buku` | Database name |
| `GOOGLE_CLIENT_ID` | `...apps.googleusercontent.com` | Socialite |
| `GOOGLE_CLIENT_SECRET` | `GOCSPX-...` | Socialite |
| `GOOGLE_REDIRECT_URL` | `http://localhost:8000/auth/google/callback` | Must match the Google console exactly |
| `MAIL_MAILER` | `smtp` | OTP delivery |
| `MAIL_HOST` / `MAIL_PORT` | `smtp.gmail.com` / `465` | Gmail SMTP |
| `MAIL_USERNAME` / `MAIL_PASSWORD` | Gmail address + app password | OTP delivery |
| `MIDTRANS_MERCHANT_ID` | `M...` | Snap |
| `MIDTRANS_CLIENT_KEY` | `Mid-client-...` | Snap.js |
| `MIDTRANS_SERVER_KEY` | `Mid-server-...` | Token creation + webhook signature |
| `MIDTRANS_IS_PRODUCTION` | `false` | Sandbox mode |

> The repository's committed `.env.example` is the safe template. Never commit real Google, Gmail, or Midtrans
> secrets. The working `.env` is ignored by git.

### Serving Options and the SSE Path

**Option A — `php artisan serve`**

```bash
php artisan serve --port=8000
```

Then open `http://127.0.0.1:8000`. The queue views hard-code the SSE URL as
`/project-workshop-pwbf/public/antrian/sse`, so change those two occurrences (or add a redirect) before testing
Module 10.

**Option B — Laragon virtual host**

Point the document root at `public/` (or use `http://localhost/project-workshop-pwbf/public`). With the default
Laragon path the hard-coded SSE URL works without edits, which is why it exists.

### External Service Setup

**Google OAuth**

1. Create an OAuth 2.0 Client ID (Web application) in Google Cloud Console.
2. Add `http://localhost:8000/auth/google/callback` as an authorised redirect URI.
3. Copy the client ID and secret into `.env`.

**Gmail OTP**

1. Enable 2-Step Verification on the Google account.
2. Create an App Password and use it as `MAIL_PASSWORD`.
3. Test with a real address; OTP mail goes through `OTPMail`.

**Midtrans**

1. Use sandbox keys from the Midtrans dashboard.
2. Expose the app publicly (ngrok, Cloudflare Tunnel, or a deployed host) and set the notification URL to
   `https://your-host/midtrans/callback`.
3. Pay with a Midtrans sandbox test card; wait for the webhook, then confirm `status_bayar = Lunas`.

**Web NFC and camera**

* NFC: Android Chrome, HTTPS, NFC enabled; tap a card while the scan page is open.
* Camera: `localhost` or HTTPS. A plain LAN IP will be rejected by `getUserMedia`.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Demo Accounts and Seed Data

`DatabaseSeeder` creates a `Test User` (`test@example.com`) and `AntrianAdminSeeder` creates two queue operators:

| Name | Email | Password | Role |
|------|-------|----------|------|
| Petugas Loket 1 | `antrian1@kantinbuku.com` | `antrian123` | `antrian_admin` |
| Petugas Loket 2 | `antrian2@kantinbuku.com` | `antrian456` | `antrian_admin` |

Run the queue seeder explicitly if it is not part of your seed run:

```bash
php artisan db:seed --class=AntrianAdminSeeder
```

Admin and vendor accounts must be created through the Google OAuth flow. After the first login, promote the account
with `php artisan tinker` or use the **Kelola Pengguna** screen to change its role:

```php
App\Models\User::where('email', 'you@example.com')->update(['role' => 'admin']);
```

To attach a vendor profile and menu, sign in as the vendor, then open **Master Menu Kantin** — the controller creates
the vendor profile automatically with `firstOrCreate`.

## Testing Checklist

### Module 01–02 — Auth and PDF

- [ ] `/login` renders with the Google button and the manual form.
- [ ] Manual login as a queue operator succeeds; manual login as admin/vendor is rejected.
- [ ] Google login sends an OTP email; a wrong OTP is rejected, a correct OTP opens the dashboard.
- [ ] `/laporan` downloads the catalogue (landscape) and stock (portrait) PDFs.
- [ ] Sidebar menus differ between admin and vendor accounts.

### Module 03 — Price tags

- [ ] Creating a barang returns a `YYMMDDxx` ID generated by PostgreSQL.
- [ ] Selecting items and a start cell produces a correctly aligned 5 × 8 label PDF.
- [ ] The label barcode can be read by the cashier scanner.
- [ ] Saving a cashier sale writes one header and N detail rows.

### Module 04–05 — Browser fundamentals

- [ ] `/simulasi-produk` adds, edits, and deletes rows without a page reload.
- [ ] `/simulasi-datatables` search and sort work.
- [ ] Province → regency → district → village selects load and reset in order.
- [ ] Cashier lookup shows a friendly error for an unknown barcode.

### Module 06–08 — Commerce and scanning

- [ ] Checkout creates a guest user, order, and details.
- [ ] Snap popup opens with the sandbox token.
- [ ] Webhook marks the order `Lunas` and stores `payment_type`.
- [ ] `/qrcode/{id}/page` renders and `/pesanan/{id}/verifikasi` shows the order.
- [ ] Vendor scanner reads the QR and shows items and payment status.
- [ ] Camera capture stores either a blob or a file (test both forms).
- [ ] Product scanner beeps and stops after a successful read.

### Module 09 — Geolocation

- [ ] Browser asks for location permission on the vendor check-in page.
- [ ] A store barcode resolves via API and fills the store details.
- [ ] A visit inside the radius becomes `diterima`; outside becomes `ditolak`.
- [ ] Admin map shows blue/green/red markers and filters by vendor/status.
- [ ] Store barcode print page is usable.

### Module 10 — SSE queue

- [ ] Guest registration produces the next three-digit number.
- [ ] Ticket PDF downloads in A5.
- [ ] Operator can call, finish, mark late, recall, and reset.
- [ ] The board updates without manual refresh and plays the ding-dong sound.
- [ ] The SSE endpoint returns `event: queue-update` and reconnects cleanly.

### Module 11 — NFC

- [ ] The desktop page shows a graceful “NFC not available” message.
- [ ] On Android Chrome, tapping a registered tag returns the owner.
- [ ] Unknown and inactive cards are rejected with the correct message.
- [ ] A vendor cannot scan another vendor's card.
- [ ] Logs can be filtered and exported as CSV.

## Project Structure

```text
project-workshop-pwbf/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                 # login, Google OAuth, OTP, password reset
│   │   │   ├── Antrian*.php          # queue guest, admin, board, SSE
│   │   │   ├── BarangController.php  # price-tag items + label PDF
│   │   │   ├── BarcodeController.php # master store barcodes
│   │   │   ├── CustomerController.php# checkout, webhook, QR
│   │   │   ├── GeolocationController.php
│   │   │   ├── Nfc*.php              # NFC scan, tags, logs
│   │   │   └── ...
│   │   └── Middleware/               # role, queue-admin guards
│   ├── Mail/OTPMail.php
│   └── Models/                       # 15 Eloquent models
├── bootstrap/app.php                 # middleware aliases + CSRF exception
├── database/
│   ├── migrations/                   # 20 migrations
│   └── seeders/                      # queue operator seeder
├── docs/
│   └── screenshots/                  # feature screenshots used by this README
├── public/
│   ├── assets/                       # Purple Admin theme, icons, demo data
│   ├── sounds/                       # dingdong.mp3, notification.mp3
│   └── uploads/menus/                # vendor menu images
├── resources/views/
│   ├── antrian/  auth/  barang/  buku/  customer/  customer-data/
│   ├── geolocation/  kasir/  kategori/  laporan/  layouts/
│   ├── nfc/  scanner/  simulasi/  user/  vendor/  wilayah/
├── routes/web.php                    # all module routes
└── tests/                            # default Laravel examples
```

<p align="right">(<a href="#readme-top">back to top</a>)</p>

## Known Limitations and Technical Debt

These are real, observed characteristics of the repository — documented so reviewers and future contributors are not
surprised.

| Area | Observation | Suggested improvement |
|------|-------------|-----------------------|
| Dashboard | Widgets still show Purple Admin demo numbers | Replace with aggregates from `pesanans`, `antrians`, `barang` |
| SSE URL | Admin and board views hard-code `/project-workshop-pwbf/public/antrian/sse` | Use `route('antrian.sse')` or a config value |
| SSE transport | One event per request, then reconnect | Keep for demos; use Redis/pub-sub or broadcasting for production |
| Queue ↔ order | `antrians` is not linked to `pesanans` | Add nullable `pesanan_id` to join pickup to payment |
| NFC controllers | `NfcTagController` and `NfcLogController` are unused duplicates of `AdminNfcController` | Delete or consolidate |
| `staff` role | Mentioned in vendor NFC tag creation but no staff management UI exists | Add staff CRUD or remove the option |
| Vite | Configured, but Blade loads pre-built theme assets | Migrate assets to `@vite` and delete duplicate bundles |
| Tests | Only Laravel example tests | Add feature tests for auth, checkout, queue transitions, Haversine |
| Secrets | Real keys previously lived in a local `.env` | Rotate Google/Midtrans/Gmail credentials if the file was ever shared |
| Error handling | Some controllers rely on generic exceptions | Use Form Requests and typed exceptions |
| Accessibility | Icon-only buttons and colour-coded statuses | Add labels, ARIA attributes, and text alternatives |
| Responsive tables | Some admin tables overflow on phones | Add responsive wrappers or card layouts |
| Legacy naming | `kategori`/`buku`/`barang` vs Laravel plural tables | Accept as history or migrate with a compatibility layer |

**Security notes**

* The Midtrans callback is CSRF-exempt by design, but it **must** keep signature verification.
* QR verification is public and only reveals order details; do not add personal data to that page.
* NFC trust is based on the card serial number, which is readable and clonable by design; add an NDEF secret or
  server-side challenge for a real deployment.
* Uploaded customer photos are stored under the public disk; treat them as personal data.

## Roadmap

- [x] Role-aware layout and authentication
- [x] Google OAuth + OTP
- [x] PDF catalogue, stock report, price tags, queue ticket
- [x] jQuery/Axios exercises and region API
- [x] Midtrans Snap checkout + signed webhook
- [x] Camera capture (blob and file)
- [x] Barcode and QR scanners
- [x] Geolocation map and Haversine validation
- [x] SSE queue with three roles
- [x] Web NFC attendance
- [ ] Replace dashboard demo data with real metrics
- [ ] Fix the hard-coded SSE URL
- [ ] Link queue numbers to orders
- [ ] Add automated feature tests
- [ ] Consolidate duplicate NFC controllers
- [ ] Add Docker Compose for PHP, PostgreSQL, and a queue worker

## Contributing

This repository is primarily an academic archive. Small, focused improvements are welcome:

1. Fork the repository.
2. Create a branch: `git checkout -b fix/sse-url`.
3. Keep changes scoped to one module and describe the assignment context in the pull request.
4. Do not commit `.env`, credentials, or personal data.
5. Open a pull request with before/after evidence (screenshot or test output).

## Acknowledgements

* **Course:** SIR311 — Workshop Pengembangan Perangkat Lunak WEB (Framework) Praktikum, D4 Teknik Informatika,
  TI-B8, 2026 Genap.
* **Framework and packages:** Laravel, Laravel UI, Socialite, DomPDF, Picqer Barcode Generator, Endroid QR Code,
  Midtrans PHP.
* **Front end:** Bootstrap, Purple Admin theme, jQuery, Axios, DataTables, Select2, SweetAlert2, Chart.js.
* **Device and mapping:** html5-qrcode, Leaflet, OpenStreetMap contributors, Web NFC / `NDEFReader`.
* **Data:** [emsifa/api-wilayah-indonesia](https://github.com/emsifa/api-wilayah-indonesia) for region data.
* **README structure:** inspired by [othneildrew/Best-README-Template](https://github.com/othneildrew/Best-README-Template)
  and shields.io badges.
* **Module reports:** the `MEMORY/` folder in the original working copy contains the full Indonesian practicum
  reports, specifications, and video scripts. It is intentionally excluded from git.

## Author

**Vito Aditya** — [@viesloxy](https://github.com/viesloxy)

* Repository: [viesloxy/sistem-manajemen-buku-wpwbf](https://github.com/viesloxy/sistem-manajemen-buku-wpwbf)
* Course: SIR311 — Web Framework Workshop, 2026 Genap
* Focus: Laravel, full-stack web, browser device APIs

## License

No license file is currently included in this repository. The source is published for academic reference and
portfolio purposes. If you intend to reuse it, please contact the author first and add an explicit license
(for example MIT) before redistribution.

<p align="right">(<a href="#readme-top">back to top</a>)</p>

