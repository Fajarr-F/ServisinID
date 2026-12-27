# ServisinID — On-Demand Electronics Maintenance & Installation Platform

**ServisinID** is a full-stack web application built with **Laravel**, **MySQL**, and **Leaflet.js** to manage on-demand electronics repair, maintenance, and installation services. It combines a public-facing service showcase and order intake flow with dedicated dashboards for **Admins** and **Field Technicians**, complete with spatial coverage visualization, workshop escalation tracking, commission calculations, and WhatsApp notification workflows.

> **Status:** Actively in development (~80% complete). Core multi-role workflows, spatial coverage, analytics, and database seeding are functional; UI polishing, automated tests, and validation refinements are next on the roadmap.

---

## Key Features

### Public Landing Page & Order Intake
- **Service Catalog:** Displays available `maintenance` and `instalasi` services with initial estimated pricing.
- **Locked GIS Coverage Map (Leaflet.js):** Focused on the **Bangil, Pasuruan** area (5 km radius) with village/sub-district boundary polygons loaded from GeoJSON (`public/assets/geojson/desa-bangil.geojson`).
- **Point-in-Polygon Order Stats:** Clicking a village boundary dynamically calculates and displays historical service and maintenance order counts inside that polygon using **Turf.js** (`booleanPointInPolygon`), without exposing customer personal data.
- **Order Submission Form with Geolocation:** Uses the HTML5 Geolocation API to detect the customer's location automatically, paired with a draggable Leaflet marker defaulted to Bangil for manual fine-tuning.

### Admin Dashboard (`/admin`)
- **Interactive Analytics (Chart.js):** 6-month revenue & profit-sharing trend (30% company / 70% technician), order status distribution doughnut chart, and top services bar chart.
- **Order Dispatch:** Review incoming `pending` orders with customer map coordinates and publish them as `open` jobs for technicians to claim.
- **Daily Workshop Check (`workshop_check`):** Dedicated view for devices brought back from the customer's site, showing the technician's damage report, estimated duration, and revised cost estimate. Includes one-click **WhatsApp confirmation** (`wa.me`) and actions to proceed (`repairing`) or return the item (`returned`).
- **WhatsApp Receipts (No PDF Bloat):** Generates formatted completion receipts directly via `https://wa.me/` with automatic `08...` → `628...` phone number normalization.
- **Monthly Reports & Payroll:** Filterable summaries by month/year and technician.

### Technician Portal (`/teknisi`)
- **Responsive 2-Column Job Grid:** Displays `open` available orders and assigned (`on_progress` / `repairing`) jobs.
- **Static Customer Map & Google Maps Handoff:** Each job card embeds a locked mini Leaflet map pinned to the customer's location plus a direct **"Open in Google Maps"** navigation button for mobile field use.
- **On-Site Diagnostic Branching:**
  - *Resolved on-site:* Logs damage/parts, resets `estimated_price` to `0`, records `final_price`, and marks the order `completed` with automatic **70% / 30%** fee calculation.
  - *Escalated to workshop:* Logs damage report, estimated duration, and revised cost estimate, moving the order to `workshop_check` for admin follow-up.
- **Personal Earnings & Printable Payslip:** Monthly job history, 70% commission totals, and a lightweight browser-printable payslip (`window.print()`).

---

## Order Status Lifecycle

`pending` → `open` → `on_progress` →
- **On-site fix:** `completed` (`final_price` recorded, 70% technician / 30% company)
- **Workshop escalation:** `workshop_check` → admin confirms via WhatsApp:
  - Approved → `repairing` → `completed`
  - Declined → `returned` (fee & commission Rp 0)
- **Pre-work cancellation:** `cancelled`

---

## Key Engineering Trade-offs
- **WhatsApp Deep Links (`wa.me`) over PDF Generation:** Eliminates heavy server-side PDF dependencies for customer receipts while matching real local business habits in Indonesia.
- **Print-Ready HTML Payslips (`window.print()`):** Keeps technician payslips fast, zero-dependency, and easy to save as PDF on mobile or desktop.
- **Locked Mini Maps + External Google Maps Link:** Prevents accidental scroll/zoom hijacking inside mobile card grids while delegating turn-by-turn navigation to Google Maps.
- **Client-Side Point-in-Polygon (Turf.js):** Accurately aggregates order counts per village boundary from stored `latitude`/`longitude` coordinates instead of fragile string matching on free-text addresses.

---

## Tech Stack
- **Backend:** PHP 8.2, Laravel 11/12
- **Database:** MySQL (via XAMPP locally)
- **Frontend:** Blade Templates, Tailwind CSS / Bootstrap, Vanilla JS
- **GIS & Spatial:** Leaflet.js, OpenStreetMap, GeoJSON, Turf.js
- **Charts:** Chart.js

---

## Local Setup

1. **Clone the repository and install dependencies:**
   ```bash
   git clone [https://github.com/Fajarr-F/ServisinID.git](https://github.com/Fajarr-F/ServisinID.git)
   cd ServisinID
   composer install
   npm install