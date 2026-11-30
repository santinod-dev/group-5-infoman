# Data Dictionary

This dictionary reflects the current definitions in `database/01_schema.sql`. Application-level validation is noted where the SQL schema does not enforce the same rule itself.

## categories

| Field | Type | Constraints | Description |
|---|---|---|---|
| `category_id` | INT UNSIGNED | PK, AUTO_INCREMENT | Unique category identifier |
| `category_name` | VARCHAR(50) | NOT NULL, UNIQUE | Required category name |

## suppliers

| Field | Type | Constraints | Description |
|---|---|---|---|
| `supplier_id` | INT UNSIGNED | PK, AUTO_INCREMENT | Unique supplier identifier |
| `supplier_name` | VARCHAR(100) | NOT NULL | Supplier or distributor name; application requires 1–100 characters |
| `contact_number` | VARCHAR(20) | NOT NULL | Supplier contact number; application allows 7–20 characters consisting of digits, `+`, `-`, spaces, or parentheses |
| (`supplier_name`, `contact_number`) | — | UNIQUE composite | Prevents duplicate supplier name/contact combinations |

## inventory

| Field | Type | Constraints | Description |
|---|---|---|---|
| `inv_id` | CHAR(5) | PK, NOT NULL, CHECK: five digits | Unique inventory identifier |
| `inv_prodname` | VARCHAR(100) | NOT NULL | Required medicine or product name |
| `inv_tag` | VARCHAR(20) | NOT NULL, UNIQUE, CHECK: `AA-9999` | Unique inventory tag |
| `inv_exp` | DATE | NOT NULL, CHECK: `2026-12-01` through `2031-12-31` | Expiration date within the configured range |
| `inv_unprice` | DECIMAL(10,2) | NOT NULL, CHECK >= 0 | Current unit price |
| `inv_qty` | INT | NOT NULL, DEFAULT 0, CHECK >= 0 | Available stock |
| `category_id` | INT UNSIGNED | FK, NOT NULL, ON DELETE RESTRICT | References `categories.category_id` |
| `supplier_id` | INT UNSIGNED | FK, NOT NULL, ON DELETE RESTRICT | References `suppliers.supplier_id` |

## sales

| Field | Type | Constraints | Description |
|---|---|---|---|
| `sale_id` | INT UNSIGNED | PK, AUTO_INCREMENT | Unique sale-line identifier |
| `inv_id` | CHAR(5) | FK, NOT NULL, ON DELETE RESTRICT | References `inventory.inv_id` |
| `quantity_sold` | INT | NOT NULL, CHECK > 0 | Number of units in the sale |
| `unit_price_at_sale` | DECIMAL(10,2) | NOT NULL, CHECK >= 0 | Unit price snapshot taken when the sale is created |
| `sale_date` | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Date and time the sale is recorded |
