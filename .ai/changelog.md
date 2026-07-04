# Changelog

## Sprint 3

### Added
- Dashboard summary API endpoint `/api/v1/dashboard/summary`
- Dedicated `DashboardRepository` for robust metric aggregation
- `generated_at` timestamp and nested `recent` wrapper to API response

## Sprint 2

### Added

- Inventory CRUD
- Image Upload
- Delete Image
- Search
- Pagination

### Fixed

- ApiResponse helper
- Image delete
- Inventory response parsing
- Filter UI (Removed "Select an option" placeholder for filters)
- Image placeholder

### Improved

- Hover table
- Quantity display
- Thumbnail UI
- Empty state
- Loading skeleton for data tables instead of standard spinner