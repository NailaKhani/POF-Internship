# Project Proposal: POF Inventory Management System


## 1. Project Overview

| Field | Detail |
|-------|--------|
| **Project Name** | POF Inventory Management System (POF-IMS) |


---

## 2. Problem Statement

### Current Issues at POF

| Problem | Detail | Impact |
|---------|--------|--------|
| **Manual Records** | Stock maintained in registers or Excel sheets | Human errors are common |
| **No Real-Time Updates** | Current stock levels are unknown | Delayed decisions |
| **Stockouts** | Items run out without warning | Work stops, emergency purchases |
| **Overstocking** | Some items are stored in excess | Budget waste, storage issues |
| **Audit Issues** | Physical count doesn't match records | Reconciliation problems |
| **No Alerts** | No notification when stock is low | Emergency reorders |

### Real-World Scenario

> *"IT Department needs 50 keyboards for new employees. Store Manager checks the physical register — it shows 100 available. When staff goes to pick, only 30 are there (some were issued but not recorded). New keyboards must be urgently purchased at a premium cost."*

---

## 3. Proposed Solution

### What We Are Building

A **web-based inventory management system** where:

- Store manager can **add, update, and track** items
- Stock **in/out** is recorded in real-time
- **Low stock alerts** trigger automatic notifications
- **Reports** help in procurement planning

### Key Features

| Feature | Description | Benefit |
|---------|-------------|---------|
| **Multi-Role Authentication** | Admin, Store Manager, Department Head | Controlled access |
| **Item Management** | CRUD for items with category, quantity, price | Complete item data |
| **Category Management** | Organize items by category | Easy browsing |
| **Stock In** | Record incoming stock with supplier details | Accurate procurement tracking |
| **Stock Out** | Record issued items to departments | Consumption tracking |
| **Low Stock Alerts** | Auto-notification when stock is below reorder level | Timely reordering |
| **Search & Filter** | Find items by name, category, supplier | Quick access |
| **Dashboard** | Total items, low stock, value, consumption | Management overview |
| **Supplier Management** | Track supplier details and history | Better vendor management |
| **Audit Trail** | All transactions are logged | Accountability |
| **Export Reports** | Excel/PDF reports for management | Data analysis |

---

## 4. User Roles & Permissions

| Role | Permissions |
|------|-------------|
| **Department Head** | View inventory, request items, view own department consumption |
| **Store Manager** | All of the above + add/update items, record stock in/out, manage categories, low stock alerts |
| **Admin** | All of the above + manage users, view complete reports, supplier management |

---

