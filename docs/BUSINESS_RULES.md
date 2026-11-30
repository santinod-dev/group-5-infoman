# Initial Business Rules

These are the agreed starting rules. Update this document if the team changes the schema or behavior.

1. Every inventory belongs to one existing category.
2. Every inventory is supplied by one existing supplier.
3. Each inv_tag is unique and follows the format `AA-9999` (two uppercase letters, a hyphen, and four digits).
4. inv_prodname are required.
5. inv_unprice cannot be negative.
6. inv_qty cannot be negative.
7. Every sale references an existing inventory.
8. A sale quantity must be greater than zero.
9. A sale's recorded unit price is a snapshot of the medicine price at the time of sale.
10. An inventory record cannot be deleted while sales records reference it.
11. A category or supplier cannot be deleted while medicines reference it.
12. Sales recording must not reduce stock below zero. Implement this in the sales transaction logic; the table CHECK constraint alone cannot enforce stock availability across rows.
13. If a record for inventory is added, its inv_exp should not be past the current date.
