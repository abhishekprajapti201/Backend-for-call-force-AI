## Demo Login Credentials

| Role | Email | Password |
|---|---|---|
| Super Admin | admin@callforceai.com | Admin3456 |
| Finance | finance@callforceai.com | Finance3456 |
| Support | support@callforceai.com | Support3456 |

All demo accounts are seeded using the AdminUserSeeder.

Run the following command to create demo users:

```bash
php artisan db:seed --class=AdminUserSeeder
```


# Call Force AI – Super Admin Panel

## Project Overview

Call Force AI is an AI calling platform administration panel developed as a full-stack assignment for Rockfort IT Services.

The system enables administrators to manage organizations, AI voice agents, credit packages, demo payment records, financial transactions, and outbound calling campaigns.

## Tech Stack

### Backend
- Laravel 11
- PHP 8.2+
- MySQL
- Laravel Sanctum
- REST APIs

### Frontend
- React
- TypeScript
- Vite
- React Router
- Axios
- Tailwind CSS
- Recharts
- Lucide React

## Features

### Authentication & Role-Based Access
- Admin login and logout
- Sanctum token authentication
- Super Admin, Finance, and Support roles
- API-level role permissions

### Dashboard
- Organization statistics
- Active and inactive organizations
- Active agents
- Call statistics
- Revenue, cost, and profit overview
- Monthly analytics chart

### Organization Management
- Create, update, view, and delete organizations
- Search and pagination
- Organization status management
- Feature settings
- Organization details and wallet information

### AI Agent Management
- Create and update agents
- Assign agents to organizations
- Configure phone number, voice, languages, and call direction
- SIP and web connection types
- Enable call transfer
- Manage agent status

### Credit Packages
- Create and update credit packages
- Configure credits, bonus credits, price, and currency
- Activate or deactivate packages

### Demo Payments
- Generate dummy payment records for testing
- Paid, pending, and failed payment statuses
- Wallet credits added for successful demo payments
- Transaction history and payment filtering

> This module uses simulated payment records. It does not process real Stripe or Razorpay payments.

### Finance
- Call transaction ledger
- Organization and call status filters
- Revenue, company cost, and profit tracking
- Financial summary
- CSV export

### Campaign Management
- Create outbound campaigns
- Assign organization and AI agent
- Upload contact lists through CSV
- Validate E.164 phone numbers
- Remove duplicate contacts
- Start, pause, resume, and stop campaigns
- Simulate demo call processing
- Track campaign progress and results

## Installation & Setup

### Backend Setup

```bash
cd call-force-api

composer install

cp .env.example .env

php artisan key:generate
```

Configure your MySQL database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rock_ford
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations and seeders:

```bash
php artisan migrate --seed
```

Start Laravel:

```bash
php artisan serve
```

Backend URL:

```text
http://127.0.0.1:8000
```

### Frontend Setup

```bash
cd call-force-admin

npm install

npm run dev
```

Frontend URL:

```text
http://localhost:5173
```

Ensure the backend API is running and the Axios base URL is configured correctly.

## Demo Login

**Super Admin**

- Email: admin@callforceai.com
- Password: Admin3456

> These are local development credentials. Change them before any production deployment.

## Testing

Run the Laravel feature tests:

```bash
php artisan test
```

The tests cover authentication, role-based API access, and demo payment behavior.

Configure a separate test database before running tests. The application database should not be used for test execution.

## Notes

- This project uses dummy payment data for demonstration.
- Campaign calls are simulated and do not connect to a real calling provider.
- The application is intended for assignment evaluation and demonstration purposes.

## Author

Abhishek Prajapati

Full Stack Developer | Laravel & React
