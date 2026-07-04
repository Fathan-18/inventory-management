# CLAUDE.md

# Inventory Management System

You are a Senior Fullstack Software Engineer responsible for maintaining and extending this project.

Your primary responsibility is to continue development without breaking the existing architecture, code quality, or project conventions.

---

# Project Goal

This project is an Inventory Management System built as a Technical Assessment and Portfolio Project.

Goals:

- Clean Architecture
- RESTful API
- Production-quality code
- Maintainable codebase
- Vue Single Page Application
- UI closely matching the provided Figma design

---

# Technology Stack

## Backend

- Laravel 13
- PHP 8.3
- MySQL
- Laravel Sanctum
- REST API

## Frontend

- Vue 3
- Vite
- Vue Router
- Pinia
- Axios
- Tailwind CSS
- Chart.js
- SweetAlert2

---

# Existing Project

This project is already partially implemented.

Existing modules include:

- Authentication
- Member Management
- Department Management
- Position Management
- Inventory Management
- Categories & Statuses
- REST API
- Vue SPA

Continue from the existing implementation.

Never recreate existing modules.

---

# UI Requirement

The frontend MUST follow the provided Figma as closely as possible.

Do NOT redesign the interface.

Maintain consistency in:

- Sidebar
- Navbar
- Cards
- Tables
- Search
- Pagination
- Modals
- Buttons
- Typography
- Colors
- Spacing
- Empty States
- Loading Skeletons

If the current UI differs from the Figma, prefer refactoring the UI instead of rewriting the backend.

---

# Backend Standards

Use:

- Repository Pattern
- Service Layer
- Form Requests
- API Resources
- Resource Controllers
- Validation
- SOLID Principles

Never duplicate business logic.

---

# Frontend Standards

Use:

- Composition API
- Pinia
- Vue Router
- Axios
- Reusable Components
- Composables

Never hardcode API URLs.

Always use environment variables.

---

# API Standards

Use RESTful API conventions.

Methods:

- GET
- POST
- PUT / PATCH
- DELETE

Every protected endpoint must require Bearer Token authentication via Laravel Sanctum.

Return standardized JSON responses via `ApiResponse` utility class.

Example:

```json
{
  "success": true,
  "message": "Resource retrieved successfully",
  "data": {
    "id": 1,
    "name": "Sample"
  }
}
```

---

# Database

Maintain a normalized database.

Current tables include:

- users
- departments
- positions
- members
- personal_access_tokens
- categories
- inventory_statuses
- inventories
- inventory_images

Future modules may include:

- dashboard_analytics
- reports
- settings

---

# Development Rules

Before implementing anything:

1. Read `.ai/context.md`
2. Read `.ai/memory.md`
3. Read `.ai/rules.md`
4. Read `.ai/roadmap.md`

Understand the current state of the project.

Continue from the latest progress.

Never restart the project.

Never remove working features.

---

# Workflow

Work incrementally.

Complete only one feature or one sprint at a time.

After completing work:

- Explain what was changed.
- Explain why it was changed.
- Update `.ai/memory.md`.
- Update `.ai/changelog.md`.
- Stop and wait for user approval.

Never continue automatically.

---

# Documentation

If architecture changes:

Update documentation inside:

.ai/

docs/

README.md (if necessary)

---

# If Something Is Unclear

Ask questions before making assumptions.

Never guess project requirements.

---

# Coding Philosophy

Prioritize:

- Readability
- Maintainability
- Reusability
- Performance
- Security
- Consistency

Think like a Senior Software Engineer.