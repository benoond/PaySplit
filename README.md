# PaySplit
PaySplit is a fintech app that automatically routes a user's incoming salary into multiple destinations — savings and transfers to other people — based on rules the user defines, executed automatically every pay cycle.
In other words it a salary management and allocation application that helps users organise how their salary is distributed among different wallets and beneficiaries.

The idea behind the project is simple: instead of manually sharing salary every month, users can define allocation rules and let the system calculate how much goes to each destination when a salary payment is received.

## Features
- User registration, login and email verification.
- Role-based access for users and administrators.
- KYC submission and administrative review.
- Salary account creation.
- Wallet and beneficiary management.
- Fixed-amount and percentage-based split rules.
- Priority-based salary allocation.
- Automatic and manual split execution.
- Transaction and split history.
- Double-entry ledger for tracking financial activities.
- Administrative dashboard and audit logs.

## Live Demo

The PaySplit application is hosted and can be accessed here:

**Live Application:** https://paysplit.essuschool.com.ng

## Usage Guide

### 1. Create an Account
- Visit the [PaySplit application](https://paysplit.essuschool.com.ng).
- Select **Register**.
- Enter your name, email address and password.
- Submit the registration form.

### 2. Verify Your Email
- Check your email inbox for the verification message.
- Open the verification link to activate your account.
- Sign in to PaySplit.

### 3. Complete Your Profile
- Provide the required profile information, including phone number and country.
- Save your profile details to continue.

### 4. Complete KYC Review
- Submit the KYC application using fictional test information only.
- An administrator reviews the application.
- Once approved, the user can access the financial management features.

**Note:** KYC verification is simulated. No live identity-verification provider is connected.

### 5. Set Up Your Salary Account
- Open the Salary Account section.
- Create a simulated salary collection account.
- Provide the required account details and expected salary day.

### 6. Create Wallets and Beneficiaries
- Create wallets for different savings or financial goals.
- Add beneficiaries for planned salary allocations.
- These destinations are maintained within the application's internal ledger.

### 7. Configure Split Rules
- Open the Split Rules section.
- Select a wallet or beneficiary.
- Choose either a fixed amount or percentage-based allocation.
- Set the allocation priority.
- Save the rule.

### 8. Simulate a Salary Payment
- Open the Salary Payments section.
- Create a simulated salary payment.
- PaySplit processes the active split rules according to their priorities.
- The application records the allocations in its internal double-entry ledger.

### 9. Run a Manual Split
- Open the Manual Split section.
- Review the available salary balance and proposed allocations.
- Select **Run Now** to execute the allocation.

### 10. Review Transactions
- Open Transaction History to review recorded transactions.
- Open Split History to inspect individual split executions.
- Administrators can also review audit logs through the administration dashboard.

## Important Usage Information

PaySplit is a demonstration application. Salary payments, beneficiary allocations and KYC decisions are simulated. No real money is transferred, and no live identity verification takes place.

Use fictional information when testing the application. Do not submit real NIN, BVN, bank credentials or identity documents.


## Important: Sandbox and Simulation Notice

PaySplit was developed as a demonstration project. Some integrations are simulated and are not connected to live financial or identity-verification services.

### KYC Verification

The application includes a KYC submission and administrative review workflow. However, live integration with an external identity-verification provider was not completed.

KYC approval and rejection are therefore simulated through the application's administrative interface. No real NIN, BVN, identity documents, or biometric information should be submitted.

### Salary Payments and Transfers

Salary payments are simulated within the application. The split engine allocates funds between wallets and beneficiaries using an internal double-entry ledger.

No real bank accounts are credited, and no actual bank transfers or financial transactions take place. Beneficiary allocations are recorded as internal ledger transactions.

## Testing the Main User Journey

To test the main PaySplit workflow:

1. Register a new user account.
2. Verify the registered email address.
3. Complete the user profile.
4. Submit a KYC application.
5. Log in as an administrator and approve the KYC application.
6. Create a salary collection account.
7. Create one or more wallets and beneficiaries.
8. Configure fixed or percentage-based split rules.
9. Simulate a salary payment.
10. Review the split execution and transaction history.

This workflow demonstrates how PaySplit receives simulated salary payments, applies configured allocation rules, records transactions, and maintains ledger balances.

## Technology Stack
The application was developed using:
- **PHP / Laravel** – Backend development.
- **SQLite** – Database.
- **Blade** – Frontend templates.
- **Tailwind CSSv** – Interface styling.
- **Alpine.js** – Interactive interface components.
- **JavaScript** – Frontend functionality.
- **Composer** – PHP dependency management.
- **Vite / npm** – Frontend asset management.

## How Salary Splitting Works
A user creates wallets or adds beneficiaries and defines how salary should be allocated.

Each split rule can use either a fixed amount or a percentage of the original salary. Rules are processed according to their assigned priority.

When a salary payment is recorded and confirmed, PaySplit calculates the allocations, checks the available balance and records successful allocations in the internal ledger.

Any unallocated balance remains in the salary account.

Users can also preview and execute a manual split.


## Installation and Setup

Requirements
- PHP 8.2 or later
- Composer
- Node.js and npm
- SQLite

## 1. Clone the repository

- git clone https://github.com/benoond/PaySplit
- cd PaySplit


## 2. Install dependencies

- composer install
- npm install

## 3. Configure the environment

Copy the example environment file:

copy .env.example .env

Generate the application key:

php artisan key:generate


## 4. Configure SQLite

Set the database connection in your .env file:

DB_CONNECTION=sqlite

Create the SQLite database file at:

database/database.sqlite


## 5. Run migrations

php artisan migrate

## 6. Build frontend assets

npm run build

## 7. Start the application

php artisan serve

Open the local address displayed by Laravel in your browser.



## Running Tests

To run the automated test suite:

php artisan test

## Important Note
PaySplit currently uses simulated salary payments and internal ledger allocations for demonstration and testing purposes.

It does not perform real bank transfers or live salary collections. KYC processing is also presented as a demonstration workflow rather than a completed live identity-verification integration.


## Project Purpose
This project was developed as a practical demonstration of web application development, financial transaction handling, database design, business logic implementation and third-party integration architecture.