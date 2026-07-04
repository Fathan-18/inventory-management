# Changelog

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