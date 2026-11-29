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
| supplier_id | INT UNSIGNED | PK, AUTO_INCREMENT | Unique supplier identifier |
| supplier_name | VARCHAR(100) | NOT NULL | Supplier name |
| contact_number | VARCHAR(20) | NOT NULL | Supplier contact number |
| (supplier_name, contact_number) | — | UNIQUE composite | Prevents an identical supplier/contact pair |

## INVENTORY

| Field | Type | Constraints | Description |
|---|---|---|---|
| INV_CODE| INT UNSIGNED | PK, AUTO_INCREMENT | Unique medicine identifier |
| INV_PRODNAME| VARCHAR(100) | NOT NULL | Medicine name |
| INV_DOSAGE | VARCHAR(20) | NOT NULL | Dosage of medication
| INV_TAG| VARCHAR(20) | UNIQUE, NOT NULL, CHECK | Unique batch in AA-9999 format |
| INV_EXP | DATE | NOT NULL | Expiration date |
| INV_UNPRICE | DECIMAL(10,2) | NOT NULL, CHECK >= 0 | Current unit price |
| INV_QTY | INT | NOT NULL, CHECK >= 0 | Available stock |
| CAT_ID | INT UNSIGNED | FK, NOT NULL | References categories |
| SUPPL_ID | INT UNSIGNED | FK, NOT NULL | References suppliers |

## sales

| Field | Type | Constraints | Description |
|---|---|---|---|
| sale_id | INT UNSIGNED | PK, AUTO_INCREMENT | Unique sales-line identifier |
| medicine_id | INT UNSIGNED | FK, NOT NULL | References medicines |
| quantity_sold | INT | NOT NULL, CHECK > 0 | Units sold |
| unit_price_at_sale | DECIMAL(10,2) | NOT NULL, CHECK >= 0 | Unit price snapshot at sale time |
| sale_date | DATETIME | NOT NULL, DEFAULT CURRENT_TIMESTAMP | Date and time recorded |
