# Business Rules

These rules describe the relationships and application behavior implemented by the current schema and PHP modules.

## Relationship rules

1. CATEGORY classifies INVENTORY; each INVENTORY item belongs to exactly one existing CATEGORY, and a CATEGORY may classify multiple inventory items.
2. SUPPLIER supplies INVENTORY; each INVENTORY item references exactly one existing SUPPLIER, and a SUPPLIER may supply multiple inventory items.
3. INVENTORY is referenced by SALE; each SALE references exactly one existing INVENTORY item, and an INVENTORY item may appear in multiple sales.
4. INVENTORY cannot be deleted while referenced by SALE.
5. CATEGORY or SUPPLIER cannot be deleted while referenced by INVENTORY.
6. Recording a SALE requires sufficient stock and deducts its quantity from INVENTORY within a database transaction.
7. Updating a SALE quantity adjusts INVENTORY stock by the quantity difference; the associated item, recorded price, and sale date remain unchanged.
8. Deleting a SALE restores its quantity to INVENTORY.
9. A SALE records the current inventory unit price as a historical price snapshot when it is created.

## Entity and attribute rules

1. CATEGORY has the attributes `category_id` and `category_name`. `category_id` uniquely identifies each category; `category_name` is required, at most 50 characters, and unique.
2. SUPPLIER has the attributes `supplier_id`, `supplier_name`, and `contact_number`. `supplier_id` uniquely identifies each supplier. `supplier_name` and `contact_number` are required; the name is at most 100 characters, and the contact number must contain 7–20 characters from digits, `+`, `-`, spaces, or parentheses. The `supplier_name` and `contact_number` combination must be unique.
3. INVENTORY has the attributes `inv_id`, `inv_prodname`, `inv_tag`, `inv_exp`, `inv_unprice`, `inv_qty`, `category_id`, and `supplier_id`.
   - `inv_id` uniquely identifies an item and must contain exactly five digits.
   - `inv_prodname` is required and must not exceed 100 characters.
   - `inv_tag` is unique and must match `AA-9999` (two uppercase letters, a hyphen, and four digits).
   - `inv_exp` must be between `2026-12-01` and `2031-12-31`, inclusive.
   - `inv_unprice` and `inv_qty` cannot be negative.
   - `category_id` and `supplier_id` must reference existing CATEGORY and SUPPLIER records.
4. SALE has the attributes `sale_id`, `inv_id`, `quantity_sold`, `unit_price_at_sale`, and `sale_date`.
   - `sale_id` uniquely identifies a sale record.
   - `inv_id` must reference an existing INVENTORY item.
   - `quantity_sold` must be greater than zero.
   - `unit_price_at_sale` cannot be negative.
   - `sale_date` defaults to the time the sale is recorded.
