# Initial Data Dictionary

Confirm this document against the final SQL schema before submission.

## categories

| Field | Type | Constraints | Description |
|---|---|---|---|
| category_id | INT UNSIGNED | PK, AUTO_INCREMENT | Unique category identifier |
| category_name | VARCHAR(50) | NOT NULL, UNIQUE | Category label |

## suppliers

| Field | Type | Constraints | Description |
|---|---|---|---|
| supplier_id | INT UNSIGNED | PK, AUTO_INCREMENT, NOT NULL | Unique supplier identifier |
| supplier_name | VARCHAR(100) | NOT NULL | Official supplier or distributor name (1–100 characters, required) |
| contact_number | VARCHAR(20) | NOT NULL | Supplier telephone or mobile number (7–20 valid phone characters, required) |
| (supplier_name, contact_number) | — | UNIQUE composite (`uq_suppliers_name_contact`) | Prevents duplicate supplier records with the same name and contact number |


## inventory

| Field | Type | Constraints | Description |
|---|---|---|---|
| inv_id | CHAR(5) | PK, NOT NULL, CHECK: five digits | Unique inventory identifier |
| inv_prodname | VARCHAR(100) | NOT NULL | Medicine name and dosage |
| inv_tag| VARCHAR(20) | UNIQUE, NOT NULL, CHECK | Unique batch in AA-9999 format |
| inv_exp | DATE | NOT NULL | Expiration date |
| inv_unprice | DECIMAL(10,2) | NOT NULL, CHECK >= 0 | Current unit price |
| inv_qty | INT | NOT NULL, CHECK >= 0 | Available stock |
| category_id | INT UNSIGNED | FK, NOT NULL | References categories |
| supplier_id | INT UNSIGNED | FK, NOT NULL | References suppliers |

## sales

| Field | Type | Constraints | Description |
|---|---|---|---|
| sale_id | INT UNSIGNED | PK, AUTO_INCREMENT | Unique sales-line identifier |
| inv_id | CHAR(5) | FK, NOT NULL | References inventory |
| quantity_sold | INT | NOT NULL, CHECK > 0 | Units sold |
| unit_price_at_sale | DECIMAL(10,2) | NOT NULL, CHECK >= 0 | Unit price snapshot at sale time |
| sale_date | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Date and time recorded |
