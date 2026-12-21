
# University Budget Management System

A web-based budget management system customized for a university in Cavite. The application provides tools for managing budget allocations, income sources, expenditures, office supply requests, financial reports, and administrative records.

## Project Overview

The system was developed to support the university's internal budgeting and financial monitoring processes.

It includes budget management, financial recordkeeping, office supply request processing, reporting, and user administration. Records are organized by school year, semester, and fund source.

## Key Features

### Budget Management

- Budget entry management
- Fund source and income source configuration
- Budget allocation and balance monitoring
- School year and semester management
- Tuition-related budget records
- Estimated income and expenditure monitoring

### Financial Records

- Program of Receipts and Expenditures management
- Receipt and expenditure recording
- Expense classification and budget classification
- Fund source and school year filtering
- Financial record summaries

### Office Supplies Requests

- Office supply request submission
- Request details and amount management
- Request review and status monitoring
- Request approval and denial
- Available budget balance validation

### Reports

- Source of Income Summary Report
- Program and Expenditure Summary Report
- Summary and Detailed Summary views
- Report signatory management
- PDF report generation

### Archives

- Budget record archiving
- Receipt and expenditure record archiving
- Office supply request archiving
- Department and user record archiving
- Archived record viewing and management

### User Management

- User account management
- Department management
- User information updates
- Account status management
- Account settings and password updates

## Technical Implementation

- Uses PHP sessions for user authentication and session management.
- Uses MySQLi for database operations.
- Uses AJAX requests and jQuery for dynamic page interactions.
- Organizes budget records using school year, semester, and fund source.
- Calculates available budget balances based on budget allocations, tuition-related funds, recorded expenditures, and approved requests.
- Validates available balances before processing office supply requests.
- Generates financial reports with configurable signatories and PDF export.

## Technology Stack

| Area | Technologies |
|------|--------------|
| Backend | PHP |
| Frontend | HTML, CSS, JavaScript, jQuery |
| Database | MySQL |
| Database Connectivity | MySQLi |
| Authentication | PHP Sessions |
| Report Generation | PDF Export |

## Database

The application uses database records for user accounts, departments, school years, semesters, fund sources, income sources, budget allocations, tuition records, receipts, expenditures, office supply requests, expense classifications, budget classifications, and report signatories.

The original database export is excluded from this repository. Database structure and records are not included in the public portfolio version.

## Local Setup

### Requirements

- PHP with MySQLi extension
- MySQL or MariaDB
- Web server (Apache recommended)

### Installation

1. Clone or download this repository.
2. Place the project inside your web server's document root.
3. Create and configure a MySQL/MariaDB database using the required database structure.
4. Configure the database connection in `partials/db_conn.php`.
5. Access the application through your local web server.

**Note:** The original database export is not included. The application requires a properly configured database before it can run.

## Security and Configuration Notice

This repository contains an anonymized portfolio version of a customized system originally developed for a university in Cavite.

- Institution-specific branding and identifying information have been replaced.
- Database configuration values have been prepared with placeholders.
- The original database export and institutional records are excluded.
- Review all configuration files before deploying the application.

## Project Status

Completed academic project presented as an anonymized portfolio showcase.

## License

No open-source license is provided. Public visibility of this repository does not automatically grant permission to reuse, redistribute, or deploy the source code or client-owned assets.