# API Documentation

## Base URL

```
http://localhost:8000/api/v1
```

---

# Authentication

## Login

POST

```
/auth/login
```

Body

```json
{
    "email":"admin@example.com",
    "password":"password"
}
```

Response

```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "token": "..."
    }
}
```

---

## Logout

POST

```
/auth/logout
```

Header

```
Authorization: Bearer {token}
```

---

## Current User

GET

```
/auth/me
```

---

# Departments

CRUD

```
GET     /departments
POST    /departments
GET     /departments/{id}
PUT     /departments/{id}
DELETE  /departments/{id}
```

---

# Positions

CRUD

```
GET
POST
PUT
DELETE
```

---

# Members

CRUD

```
GET
POST
PUT
DELETE
```

---

# Future APIs

Inventory

Categories

Inventory Status

Analytics

Upload Images