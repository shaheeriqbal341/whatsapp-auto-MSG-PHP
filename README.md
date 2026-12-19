# Allied Tajar - Employee Payout & WhatsApp Automation System

A complete CodeIgniter 4 PHP application for managing employee payouts with automated WhatsApp notifications. The React.js frontend has been fully replaced with PHP views running on localhost.

## Features

- 🏢 **Employee Management** - Add, view employees with role/designation
- 💰 **Payout System** - Enter amount per employee and send instantly
- 📱 **Auto WhatsApp Messages** - Sends "Payment transferred" message automatically via official WhatsApp number
- 🎨 **Allied Tajar Branding** - Official logo, colors, and website link in navbar
- 🔄 **Real-time WhatsApp Status** - Shows connection status in navbar
- 📊 **Transaction History** - All payouts saved in database
- 🌙 **Theme Switching** - Light/dark mode with cookie persistence

## Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | CodeIgniter 4 PHP (server-rendered views) |
| Backend | Node.js + Express (WhatsApp server on port 5000) |
| Database | MySQL |
| WhatsApp | Baileys (@whiskeysockets/baileys) - **100% Free, No API fees** |

## Prerequisites

- **PHP** 8.1+ with CodeIgniter 4
- **MySQL** 8.0+ (running locally or on server)
- **Node.js** 18+ (for WhatsApp server only)
- **WhatsApp** on your phone (for QR code scanning)

## Quick Start

### 1. Database Setup

```sql
-- Run this in MySQL Workbench or command line
mysql -u root -p < server/database.sql
```

Or manually create the database and run the SQL from `server/database.sql`.

### 2. Configure Environment

Edit `server/.env` with your MySQL credentials:

```env
PORT=5000
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_mysql_password
DB_NAME=allied_tajar
```

### 3. Install Dependencies

**Backend (WhatsApp Server):**
```bash
cd server
npm install
```

**PHP Application:**
```bash
cd ..
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"
```

### 4. Run the Application

**Terminal 1 - Node.js WhatsApp Server:**
```bash
cd server
npm run dev
```
> First run will show a **QR code in terminal**. Scan it with your **official Allied Tajar WhatsApp number** (WhatsApp → Linked Devices → Link a Device).

**Terminal 2 - PHP Development Server:**
```bash
cd ..
php spark serve
```
Open http://localhost:8080 in your browser.

## How It Works

### WhatsApp Integration (Free - No Cloud API Fees)

We use **Baileys** library which connects to WhatsApp Web directly:

1. Start the backend server
2. QR code appears in terminal
3. Scan with your **office WhatsApp number** (Allied Tajar official number)
4. Session saves in `server/auth_info_baileys/` - persists across restarts
5. When you click "Submit" on any employee row → message sent instantly from that WhatsApp number

**Message Format:**
```
Assalam-o-Alaikum [Employee Name],

Aap ke account mein Rs. [Amount] transfer kar diye gaye hain.

- Allied Tajar
```

### Database Schema

```sql
employees
- id (PK)
- name
- role (Manager, Accountant, etc.)
- whatsapp_number (Pakistan format: 3001234567)
- created_at

transactions
- id (PK)
- employee_id (FK)
- amount
- message (full message sent)
- sent_at
```

### API Endpoints (CI4 PHP → Node.js Proxy)

The CI4 PHP app proxies WhatsApp operations to the Node.js server via cURL. All Node.js endpoints are on port 5000.

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employees` | List all employees |
| POST | `/api/employees` | Add new employee |
| POST | `/api/send-payout` | Send payout + WhatsApp message |
| GET | `/api/whatsapp-status` | Check WhatsApp connection |
| GET | `/api/qr-code` | Get QR code (will be empty until WhatsApp connects) |
| POST | `/api/logout` | Logout from WhatsApp |
| GET | `/api/message-template` | Get message template |
| PUT | `/api/message-template` | Update message template |

### CI4 PHP Endpoints (Web Routes)

| Method | Endpoint | Action |
|--------|----------|--------|
| GET | `/` | Dashboard (Home::index) |
| GET | `/employees` | Employees (Home::employees) |
| GET | `/transactions` | Transactions (Home::transactions) |
| GET | `/payout` | Send Payout (Home::payout) |
| GET | `/qr` | QR Code (Home::qr) |
| GET | `/settings` | Message Template (Home::settings) |
| GET | `/logout` | Logout (Home::logout) |

## Deployment Notes

### For cPanel/Shared Hosting (MySQL already there)

1. **Database:** Import `server/database.sql` to your cPanel MySQL
2. **PHP Application:** Upload all files from the CI4 project (`app/`, `public/`, `writable/`) to `public_html/allied_tajar_ci4/`
3. **Configure Web Server:** Set `public/` as the document root (or create a virtual host pointing to `public_html/allied_tajar_ci4/public/`)
4. **Environment:** Create `.env` file with DB credentials
5. **WhatsApp:** Keep Node.js backend running 24/7 (PM2 recommended) for persistent WhatsApp session

### PM2 Process Manager (Recommended for Production)

```bash
cd server
npm install -g pm2
pm2 start index.js --name allied-tajar-api
pm2 startup
pm2 save
```

### PHP Development

Run `php spark serve` locally for development. The app proxies all WhatsApp operations to the Node.js server at `http://localhost:5000`.

## Security Notes

- This uses **WhatsApp Web protocol** (not official Business API)
- Session stored locally in `server/auth_info_baileys/`
- Never commit this folder to git (add to .gitignore)
- Use only for internal office automation

## License

Internal use - Allied Tajar