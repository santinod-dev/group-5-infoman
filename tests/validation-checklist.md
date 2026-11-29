# Validation Demonstration Checklist

Run these only against the classroom/demo database. Confirm each behavior on the actual MySQL/MariaDB version installed.

- [ ] Incorrect datatype: attempt to insert nonnumeric text into `stock_quantity`.
- [ ] Incorrect format: attempt to insert a batch number that does not match `AA-9999`.
- [ ] Invalid foreign key: use a category_id or supplier_id that does not exist.
- [ ] Duplicate: insert an existing batch number.
- [ ] Required field: attempt to insert NULL into a NOT NULL field.
- [ ] Nonexistent update: update a medicine_id that does not exist and check affected rows.
- [ ] Nonexistent delete: delete a medicine_id that does not exist and check affected rows.
- [ ] Negative stock: attempt to set stock_quantity below zero.
- [ ] Insufficient stock: attempt to record a sale quantity greater than current stock.

Notes:
- The batch format CHECK uses REGEXP. Verify CHECK constraint support on the installed MySQL/MariaDB version.
- A zero-row UPDATE or DELETE does not automatically create a custom friendly warning. The PHP handler should inspect `rowCount()` and display a message.
- The sales module must use a transaction and lock/check the medicine stock before recording a sale and deducting stock.
