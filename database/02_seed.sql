USE pharmacy_db;

INSERT IGNORE INTO categories (category_id, category_name) VALUES
(1, 'Analgesics'),
(2, 'Antibiotics'),
(3, 'Antihistamines'),
(4, 'Vitamins');

INSERT IGNORE INTO suppliers (supplier_id, supplier_name, contact_number) VALUES
(1, 'Northstar Medical Supplies', '09170000001'),
(2, 'HealthBridge Distribution', '09170000002'),
(3, 'WellSpring Pharma Trading', '09170000003');

INSERT IGNORE INTO inventory
(inv_id, inv_prodname, category_id, supplier_id, inv_tag, inv_exp, inv_unprice, inv_qty)
VALUES
('00001', 'Paracetamol 500mg', 1, 1, 'PA-1234', '2027-05-01', 5.00, 100),
('00002', 'Ibuprofen 200mg', 1, 2, 'IB-2345', '2027-08-15', 7.50, 60),
('00003', 'Amoxicillin 500mg', 2, 2, 'AM-3456', '2027-03-20', 12.00, 45),
('00004', 'Cetirizine 10mg', 3, 3, 'CE-4567', '2027-11-30', 8.00, 80),
('00005', 'Vitamin C 500mg', 4, 1, 'VC-5678', '2028-01-10', 4.50, 120);
