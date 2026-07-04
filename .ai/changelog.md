# AI Changelog

## 2026-07-03

### Initial Setup

- Laravel project created
- Vue project created
- MySQL configured
- Sanctum installed

### Authentication

- Login API
- Logout API
- Current User API

### Member Module

- CRUD Member
- CRUD Department
- CRUD Position

### Frontend

- Vue SPA initialized
- Member Management page created
- Authentication integrated

### Bug Fixes

- Added missing `App\Utils\ApiResponse` utility class to resolve runtime errors in API controllers.
- Fixed frontend API response parsing across all Vue components and Pinia stores to properly read the `data` wrapper added by `ApiResponse`.

### Frontend Polish
- Removed manual filter button and added 400ms debounce to search/filters.
- Improved inventory table UI (icons, empty states, hover effects, row quantity format).
- Added loading spinner to data tables.
- Streamlined pagination text and replaced buttons with icons.
- Added labels to Filter dropdowns.
- Improved layout of the Item info card (bold name, badge, and serial number layout without divider).
- Fixed the Existing Image Deletion bug by correctly importing useConfirm from composables.

### Current Progress

Authentication and Member Management are working.

Inventory module has not been implemented.

Analytics module has not been implemented.

Frontend still needs to be refactored to closely match the Botika Figma.