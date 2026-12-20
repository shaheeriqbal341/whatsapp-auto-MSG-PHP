# Allied Tajar - Employee Payout & WhatsApp Automation System

A complete full-stack application for managing employee payouts with automated WhatsApp notifications using **React + Node.js + Express + MySQL + Baileys (WhatsApp Web API)**.

## Features

- 🏢 **Employee Management** - Add, view employees with role/designation
- 💰 **Payout System** - Enter amount per employee and send instantly
- 📱 **Auto WhatsApp Messages** - Sends "Payment transferred" message automatically via official WhatsApp number
- 🎨 **Allied Tajar Branding** - Official logo, colors, and website link in navbar
- 🔄 **Real-time WhatsApp Status** - Shows connection status in navbar
- 📊 **Transaction History** - All payouts saved in database

## Tech Stack

| Layer | Technology |
|-------|------------|
| Frontend | React 19 + Vite |
| Backend | Node.js + Express |
| Database | MySQL |
| WhatsApp | Baileys (@whiskeysockets/baileys) - **100% Free, No API fees** |

## Prerequisites

- **Node.js** 18+ 
- **MySQL** 8.0+ (running locally or on server)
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

**Backend:**
```bash
cd server
npm install
```

**Frontend:**
```bash
cd client
npm install
```

### 4. Run the Application

**Terminal 1 - Backend:**
```bash
cd server
npm run dev
```
> First run will show a **QR code in terminal**. Scan it with your **official Allied Tajar WhatsApp number** (WhatsApp → Linked Devices → Link a Device).

**Terminal 2 - Frontend:**
```bash
cd client
npm run dev
```

Open http://localhost:5173 in your browser.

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

## Project Structure

```
whatsapp-auto-msg/
├── server/
│   ├── index.js           # Express + Baileys server
│   ├── package.json
│   ├── .env               # DB config
│   ├── database.sql       # Schema + sample data
│   └── auth_info_baileys/ # WhatsApp session (auto-created)
└── client/
    ├── src/
    │   ├── App.jsx        # Main React component
    │   ├── index.css      # All styles (Allied Tajar theme)
    │   └── main.jsx
    ├── index.html
    ├── package.json
    └── vite.config.js
```

## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/employees` | List all employees |
| POST | `/api/employees` | Add new employee |
| POST | `/api/send-payout` | Send payout + WhatsApp message |
| GET | `/api/whatsapp-status` | Check WhatsApp connection |

## Deployment Notes

### For cPanel/Shared Hosting (MySQL already there)

1. **Database:** Import `server/database.sql` to your cPanel MySQL
2. **Backend:** Deploy Node.js app (use cPanel Node.js selector or PM2 on VPS)
3. **Frontend:** Run `npm run build` in client, upload `dist/` folder to public_html
4. **WhatsApp:** Keep backend running 24/7 (PM2 recommended) for persistent WhatsApp session

### PM2 Process Manager (Recommended for Production)

```bash
cd server
npm install -g pm2
pm2 start index.js --name allied-tajar-api
pm2 startup
pm2 save
```

## Troubleshooting

**WhatsApp not connecting?**
- Delete `server/auth_info_baileys/` folder and restart server
- Make sure phone has internet
- Try scanning QR code within 20 seconds

**Database connection failed?**
- Check `.env` credentials
- Ensure MySQL is running
- Verify database `allied_tajar` exists

**CORS errors?**
- Backend runs on port 5000, frontend on 5173
- CORS is enabled in Express for all origins

## Security Notes

- This uses **WhatsApp Web protocol** (not official Business API)
- Session stored locally in `auth_info_baileys/`
- Never commit this folder to git (add to .gitignore)
- Use only for internal office automation

## License

Internal use - Allied Tajar