# Project Rules

## General

Do not rewrite the project.

Continue from the existing implementation.

Never remove working features.

---

## Backend

Follow existing architecture.

Use

- Repository Pattern
- Service Layer
- Form Requests
- API Resources
- Validation

Never duplicate business logic.

---

## Frontend

Use

- Vue 3
- Composition API
- Pinia
- Axios
- TailwindCSS

Create reusable components.

Never hardcode API URLs.

Use environment variables.

---

## UI

The UI must closely match the provided Botika Figma.

Do not redesign the interface.

If improvements are needed, refactor existing components.

---

## API

RESTful API.

GET

POST

PUT/PATCH

DELETE

Bearer Token required for protected endpoints.

---

## Development

Implement one feature at a time.

Explain changes.

Do not automatically continue to the next feature.

Wait for approval.

---

## Documentation

Whenever a feature is completed

Update

- .ai/memory.md
- .ai/changelog.md

Update README if necessary.