# DriveSmart Motors Ltd – Car Dealer Database Management System




## Overview

The DriveSmart Motors Car Dealer Database Management System is a comprehensive platform designed to manage all aspects of car dealership operations. It integrates sales, inventory, customer management, staff tracking, and vehicle servicing into a single cohesive system, enabling efficient data storage, retrieval, and analysis.

This system allows for real-time tracking of vehicles, customer histories, staff performance, and service schedules, ensuring that operational and managerial decisions are data-driven.

This project implements a **Car Dealer Database Management System** for **DriveSmart Motors Ltd**, a medium-sized dealership that sells, buys, and services new and used cars. The system stores, retrieves, updates, and manipulates data on cars, customers, staff, sales, and servicing, while supporting queries and reports for sales performance, car availability, and service history.  

The project includes:
- Conceptual (ER) modeling
- Logical relational design
- MySQL database implementation
- PHP/Bootstrap-based web application interface (“Smart Ride Autos”)
- Queries and reports
- Privacy and security considerations

---

## Team Members
| Name | Student ID | Contributions |
|------|------------|---------------|
| Walter Oluchukwu Ugwueze | B01830658 | Conceptual modeling, ERD design, logical design, database implementation, queries, PHP/Ajax interface, privacy/security documentation, proofreading |
| Stephen Ojeagbase Agun | B01827671 | Requirements analysis, conceptual design, database population, querying, critical evaluation, privacy/security contributions |
| Alexander Ogheneochuko Omonigho | B01644210 | Conceptual/logical design, database population/querying, critical evaluation, privacy/security documentation |
| Moruf Fuhad Olawale | B01799293 | ERD design, logical analysis, database implementation, documentation |
| Christopher Emory-Jamal Frank | B01816003 | ERD review, table accuracy, SQL queries, corrections and formatting support |

---

## System Features

### User Roles
- **Admin/Manager:** Full access to add/edit cars, customers, staff, sales, and services.
- **Staff:** Assigned sales and services, limited access based on role.
- **Customer:** Access to view purchase history, service bookings.

### Core Functionalities
- **Car Inventory Management:** Track cars for sale with details (make, model, VIN, price, mileage, fuel type, transmission, body type).
- **Customer Management:** Store customer details, including contact information and purchase history.
- **Sales Management:** Record sales transactions with detailed line items.
- **Service Management:** Track car servicing activities with costs, service types, and responsible staff.
- **Queries and Reports:** Generate sales, inventory, and service reports.
- **Web Interface:** Responsive dashboards for admin, staff, and customers built with PHP, Bootstrap, and Ajax.

---



## Features and Functionality

* **Car Inventory Management:** Track detailed information about vehicles including VIN, make, model, year, fuel type, transmission, mileage, and purchase history.
* **Customer Management:** Store customer profiles, purchase history, and service bookings.
* **Sales Processing:** Record transactions, generate invoices, and track revenue per staff member and vehicle.
* **Service Management:** Schedule and track car servicing, monitor costs, and assign staff for maintenance tasks.
* **Dashboard Interfaces:** Personalized dashboards for admin, staff, and customers.
* **Secure Data Handling:** Encrypted passwords, role-based access, session management, and GDPR compliance.
* **Reporting and Queries:** Generate reports on sales, inventory, services, and staff performance.

## Optional Extended Description

The DriveSmart Motors Car Dealer Database Management System goes beyond basic data storage. It enables real-time monitoring of dealership operations, supports advanced reporting, and ensures data accuracy and consistency through normalized relational tables. Key extended capabilities include:

* **Comprehensive Inventory Management:** Detailed vehicle tracking ensures accurate stock monitoring.
* **Customer Relationship Management (CRM):** Supports personalized interactions and service management.
* **Sales Analytics and Reporting:** Detailed reports allow performance tracking at staff and departmental levels.
* **Service and Maintenance Tracking:** Full visibility into service schedules, costs, and responsible staff.
* **Secure and Compliant Data Handling:** Fully aligned with GDPR and UK Data Protection Act 2018.
* **Web-Based Accessibility:** PHP and Bootstrap interface for responsive dashboards.
* **Scalable Design:** Normalized up to 3NF for data consistency and easy future expansion.

This extended description positions the system as a robust foundation for enterprise-level dealership management.

## Database Design Highlights

### Key Tables and Attributes

* **Car:** carID, VIN, make, model, year, colour, mileage, fuelType, transmission, price, status, purchaseDate, bodyType, engineCode.
* **Customer:** customerID, firstName, lastName, houseNo, street, city, postcode, phone, email.
* **Sales:** salesID, saleDate, salePrice, paymentMethod, carID (FK), customerID (FK), staffID (FK).
* **Transaction:** transactionID, transactionDate, quantity, unitPrice, salesID (FK), carID (FK), customerID (FK), staffID (FK).
* **Services:** serviceID, serviceDate, servicingType, servicingCost, carID (FK), staffID (FK), customerID (FK).
* **Staff:** staffID, firstName, lastName, jobTitle, phone, email.

### Integrity Constraints

* Primary Keys ensure unique identification.
* Foreign Keys maintain referential integrity.
* Alternate Keys (VIN) prevent duplicate vehicle entries.
* NOT NULL constraints for essential fields.
* CASCADE operations for updates and deletions to maintain consistency.

## Sample Queries

* Cars available for sale: `SELECT * FROM car WHERE quantityInstock >=1;`
* Sales by staff member: `SELECT * FROM sales WHERE staffID = 2;`
* Total sales revenue: `SELECT SUM(quantity * unitPrice) AS grandTotalRevenue FROM salesTransaction;`
* Top 5 most expensive cars: `SELECT carMake, carModel, price FROM car WHERE status='Available' ORDER BY price DESC LIMIT 5;`
* Average servicing cost per car: `SELECT ca.carMake, ca.carModel, AVG(s.servicingCost) AS AvgServiceCost FROM car ca JOIN services s ON ca.carID = s.carID GROUP BY ca.carID;`

## Technologies Used

* **Database:** MySQL
* **Server-Side Scripting:** PHP
* **Frontend:** HTML5, CSS3, Bootstrap Framework, AJAX
* **Development IDE:** Macromedia Dreamweaver
* **Server:** Localhost (XAMPP)

## References

* Information Commissioner’s Office (ICO) (2018) Guide to GDPR. [https://ico.org.uk/for-organisations/guide-to-data-protection/](https://ico.org.uk/for-organisations/guide-to-data-protection/)
* MySQL Documentation (2025). [https://dev.mysql.com/doc/](https://dev.mysql.com/doc/)
* Bootstrap Documentation (2025). [https://getbootstrap.com/docs/](https://getbootstrap.com/docs/)
* Arenas, M. (2009) Normal Forms and Normalization. Springer.
* Kohita, R. (2025) Exploring Database Normalization Effects on SQL Generation. arXiv.org
* Amato, N.A.R. (2023) Mastering Database Normalization. ResearchGate.
* Beeri, C., Bernstein, P.A., Goodman, N. (1978) A Sophisticate’s Introduction to Database Normalization Theory. Microsoft Research.
* Song, I.Y., Chen, P.P. (2009) Entity Relationship Model. Springer.
* Oracle (2025) MySQL 8.4 Reference Manual: Security. [https://dev.mysql.com/doc/refman/8.4/en/security.html](https://dev.mysql.com/doc/refman/8.4/en/security.html)

## Conceptual Design
**Entities and Attributes:**
- Car (`carID, VIN, make, model, year, colour, mileage, fuelType, transmission, price, status, purchaseDate, bodyType, engineCode`)
- Customer (`customerID, firstName, lastName, houseNo, street, city, postcode, phone, email`)
- Staff (`staffID, firstName, lastName, jobTitle, phone, email`)
- Sales (`sales
