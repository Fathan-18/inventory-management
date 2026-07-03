# Database Documentation

Database

inventory_management

---

## Current Tables

users

departments

positions

members

personal_access_tokens

cache

jobs

sessions

---

## Planned Tables

categories

inventory_statuses

inventories

inventory_images

---

## Relationships

Department

hasMany Members

Position

hasMany Members

Member

hasMany Inventories

Category

hasMany Inventories

InventoryStatus

hasMany Inventories

Inventory

hasMany InventoryImages

---

## Authentication

Laravel Sanctum

personal_access_tokens