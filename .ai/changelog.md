# Changelog

## v0.4.2-alpha — Sprint 4 Phase 3 (Reports Frontend UI)

### Added

- `src/components/reports/ReportFilterPanel.vue` — advanced filter panel integrating Search, Category, Status, Department, Assignment Status, and Purchase Date ranges. Automatically fetches necessary select options from APIs.
- `src/components/reports/ReportSummaryCards.vue` — dynamic summary section reusing `StatCard.vue` to display Total Items, Total Value (formatted as IDR currency), Assigned, and Unassigned inventory counts based on the active report filters.
- `src/components/reports/ReportTable.vue` — dedicated data grid reusing `AppTable`, `AppBadge`, and `AppPagination`. Incorporates the image thumbnail patterns from the Inventory module, formats dates explicitly, and correctly renders null states (e.g., Unassigned members).

### Modified

- `src/views/reports/InventoryReportView.vue` — replaced the placeholder implementation with the full UI integration. Added robust layout structuring, a 400ms debounce `watch` on `store.filters`, and a `DashboardSkeleton` for initial loading states.


## v0.4.1-alpha — Sprint 4 Phase 2 (Reports Frontend Foundation)

### Added

- `src/services/reportService.js` — dedicated Axios wrapper for `GET /api/v1/reports/inventory`.
- `src/stores/report.js` — Pinia store handling loading/error states, structured filter tracking, pagination, data mapping, and API hydration via `fetchReport()`.
- `src/views/reports/InventoryReportView.vue` — foundational layout view for the reports page, properly connected to `AppLayout` and the Pinia store.

### Modified

- `src/router/index.js` — registered the `/reports` route.
- `src/components/layout/AppSidebar.vue` — activated the Reports navigation link.


## v0.4.0-alpha — Sprint 4 Phase 1 (Reports Backend API)

### Added

- `App\Repositories\Contracts\ReportRepositoryInterface` — defines `getInventoryReport()` and `getInventoryReportSummary()` tailored for reporting logic.
- `App\Repositories\Eloquent\EloquentReportRepository` — implements reporting logic without mixing concerns into the CRUD `InventoryRepository`. Supports dynamic filtering (search, category, status, department, assignment status, and purchase date range) and accurate sum/count aggregations.
- `App\Services\ReportService` — orchestrates repository calls and maps data through existing `InventoryResource` for a unified response shape.
- `App\Http\Controllers\Api\V1\ReportController` — exposes `GET /api/v1/reports/inventory` endpoint validated via `InventoryReportRequest`.
- Registered `ReportRepositoryInterface` binding in `AppServiceProvider`.
- Registered report routes in `routes/api.php` under the Sanctum middleware.


## v0.3.2 — Sprint 3 Phase 5 (QA & Polish)

### Improved

- `DashboardView.vue` — displayed `generated_at` timestamp (formatted to `id-ID` locale) next to the Refresh button.
- `EloquentDashboardRepository` — updated `getRecentInventories()` to eager load the `images` relation, enabling the frontend to properly display recent inventory thumbnails.
- `DashboardService` — wrapped recent inventories and members with `InventoryResource` and `MemberResource` to ensure consistent data structure (e.g., date formatting, image URLs) matching the rest of the application API.


## v0.3.1 — Sprint 3 Phase 4 (Dashboard Recent Activity)

### Added

- `src/components/dashboard/RecentInventoryCard.vue` — lists up to 5 recent inventories: thumbnail (with PhotoIcon fallback), name, inventory code, category, and status badge using `AppBadge`
- `src/components/dashboard/RecentMemberCard.vue` — lists up to 5 recent members: avatar/initial/UserCircleIcon fallback, name, department, and position; both cards include a friendly empty state

### Modified

- `src/views/dashboard/DashboardView.vue` — replaced Recent placeholders with real `RecentInventoryCard` and `RecentMemberCard` components; exposed `recent` from the Pinia store

## v0.3.0 — Sprint 3 Phase 3 (Dashboard Charts)

### Added

- `src/components/dashboard/BarChart.vue` — responsive bar chart (Inventory by Category) using `vue-chartjs`; rounded bars, grid lines, custom tooltip, empty state, consistent indigo/violet palette
- `src/components/dashboard/DoughnutChart.vue` — animated doughnut chart (Inventory by Status) using `vue-chartjs`; 65% cutout, bottom legend, custom tooltip, empty state, semantic color palette

### Modified

- `src/views/dashboard/DashboardView.vue` — replaced chart section placeholders with real `BarChart` and `DoughnutChart` components fed from `charts.by_category` / `charts.by_status` from the Pinia store; updated Recent section comment to Phase 4

## v0.3.0-beta — Sprint 3 Phase 2 (Dashboard Frontend Layout)

### Added

- `src/services/dashboardService.js` — Axios wrapper for `GET /api/v1/dashboard/summary`
- `src/stores/dashboard.js` — Pinia store with `fetchSummary()`, state for summary/charts/recent
- `src/components/dashboard/StatCard.vue` — reusable stat card with icon, label, and formatted value
- `src/components/dashboard/DashboardSkeleton.vue` — full-page skeleton matching the dashboard layout
- `src/views/dashboard/DashboardView.vue` — dashboard page: stat cards, chart placeholders, recent placeholders, refresh button, error state

### Modified

- `src/router/index.js` — added `/dashboard` route; changed `/` redirect from `/members` to `/dashboard`; guest redirect after login now goes to `dashboard`
- `src/components/layout/AppSidebar.vue` — fixed Dashboard nav link from `/` to `/dashboard`; corrected active-link detection logic

## v0.3.0-alpha — Sprint 3 Phase 1 (Dashboard Backend API)

### Added

- `DashboardRepositoryInterface` — contract defining all 10 aggregation methods
- `EloquentDashboardRepository` — Eloquent implementation of the interface
- `DashboardService` — orchestrates repository calls; exposes `getSummary()` and `getGeneratedAt()`
- `DashboardController` — handles `GET /api/v1/dashboard/summary`
- Route: `GET /api/v1/dashboard/summary` registered under `auth:sanctum`
- Binding: `DashboardRepositoryInterface → EloquentDashboardRepository` in `AppServiceProvider`

### Improved

- `generated_at` promoted to root-level response field (alongside `success`, `message`, `data`)
- Chart data collections wrapped with `.values()` to ensure clean zero-indexed JSON arrays

## v0.2.5

### Added

- Inventory CRUD
- Upload Images
- Delete Images
- Search
- Filter
- Pagination

### Improved

- Inventory UI
- Thumbnail
- Qty Display
- Default Filter
- Image Placeholder
- Hover Effect

### Fixed

- ApiResponse helper
- Existing image delete
- Storage configuration
- Dropdown placeholder