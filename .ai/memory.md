# Project Memory

## Current Version

v0.3.0-alpha

## Current Status

Sprint 3 Phase 3 Completed (Dashboard Charts)

## Completed Modules

### Authentication
- Login
- Sanctum
- Bearer Token

### Member Management
- Department
- Position
- Member CRUD API
- Member Frontend

### Inventory Management
- Category
- Inventory Status
- Inventory CRUD
- Image Upload
- Image Delete
- Search
- Filter
- Pagination
- Multiple Images
- Inventory Code Generator
- UI Polishing

### Dashboard Analytics
- `dashboardService.js` — API service
- `stores/dashboard.js` — Pinia store
- `StatCard.vue` — reusable summary card component
- `DashboardSkeleton.vue` — full-page loading skeleton
- `DashboardView.vue` — main dashboard page with stat cards, chart placeholders, recent placeholders
- `BarChart.vue` — Bar chart (Inventory by Category) via vue-chartjs
- `DoughnutChart.vue` — Doughnut chart (Inventory by Status) via vue-chartjs

## Next Sprint

Sprint 3 Phase 4

Dashboard Recent Cards (Inventory + Member)