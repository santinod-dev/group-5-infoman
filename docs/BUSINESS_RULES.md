# Initial Business Rules

These are the agreed starting rules. Update this document if the team changes the schema or behavior.

1. Every medicine belongs to one existing category.
2. Every medicine is supplied by one existing supplier.
3. Each medicine batch number is unique and follows the format `AA-9999` (two uppercase letters, a hyphen, and four digits).
4. Medicine names are required.
5. Medicine unit prices cannot be negative.
6. Medicine stock quantities cannot be negative.
7. Every sale references an existing medicine.
8. A sale quantity must be greater than zero.
9. A sale's recorded unit price is a snapshot of the medicine price at the time of sale.
10. A medicine cannot be deleted while sales records reference it.
11. A category or supplier cannot be deleted while medicines reference it.
12. Sales recording must not reduce stock below zero. Implement this in the sales transaction logic; the table CHECK constraint alone cannot enforce stock availability across rows.
