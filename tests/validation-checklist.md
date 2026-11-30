# Validation Demonstration Checklist

Run these only against the classroom/demo database. Confirm each behavior on the actual MySQL/MariaDB version installed.

- [ ] Incorrect datatype: attempt to insert nonnumeric text into `inv_qty`.
- [ ] Incorrect format: attempt to insert an `inv_tag` that does not match `AA-9999`.
- [ ] Invalid foreign key: use a category_id or supplier_id that does not exist.
- [ ] Duplicate: insert an existing batch number.
- [ ] Duplicate category: attempt to add a category name that already exists.
- [ ] Duplicate supplier: attempt to add the same supplier name and contact number.
- [ ] Required field: attempt to insert NULL into a NOT NULL field.
- [ ] Restricted delete: attempt to delete a category or supplier referenced by inventory.
- [ ] Nonexistent update/delete: attempt these through the UI and verify a warning is shown and data is unchanged.
- [ ] Negative stock: attempt to set `inv_qty` below zero.
- [ ] Record a sale: verify the current unit price is snapshotted and stock decreases by the sale quantity.
- [ ] Insufficient stock: attempt to record a sale quantity greater than current stock; verify the sale and stock are unchanged.
- [ ] Update a sale quantity: verify stock changes by the quantity difference and the recorded price snapshot stays unchanged.
- [ ] Delete a sale: verify the sale is removed and its quantity is restored to inventory.

Notes:
- The batch format CHECK uses REGEXP. Verify CHECK constraint support on the installed MySQL/MariaDB version.
- A zero-row UPDATE or DELETE does not automatically create a custom friendly warning. The PHP handler should inspect `rowCount()` and display a message.
- The sales module uses a transaction and locks/checks medicine stock when recording, updating, or deleting a sale.
