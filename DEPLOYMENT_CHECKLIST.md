# Allied Tajar - Production Deployment Checklist

## 📋 Project Status
✅ **Clean single-table architecture** - master_records table replacing employees, transactions, settings  
✅ **Project cleaned** - React client, debug logs, and temporary files removed  
✅ **cPanel deployment ready** - All configurations finalized  

---

## 🗄️ Database Setup (cPanel)

### 1. Create Database
- [ ] Log in to cPanel → **MySQL Databases**
- [ ] Create database named `allied_tajar`
- [ ] Create database user with full privileges
- [ ] Assign user to database

### 2. Import Schema
- [ ] Open **phpMyAdmin** → select `allied_tajar` database
- [ ] Click **Import** → upload `database/allied_tajar.sql`
- [ ] Click **Go** to import
- [ ] Verify `master_records` table exists with correct structure

### 3. Verify Sample Data
- [ ] Check that 3 employees are inserted (Ahmed Ali, Fatima Khan, Mohammad Hassan)
- [ ] Check that message template setting is inserted

---

## 🟢 Node.js WhatsApp Server Deployment

### 1. Upload Server Files
- [ ] Upload `server/` directory contents to cPanel
- [ ] Recommended: `public_html/whats-app-server/` or similar folder

### 2. Configure Environment
- [ ] Create `.env` in server root:
```env
# Placeholder credentials - replace before going live
PORT=5000
DB_HOST=localhost
DB_USER=your_db_user
DB_PASSWORD=your_db_password
DB_NAME=allied_tajar
WHATSAPP_NODE_URL=http://localhost:5000
AUTH_DIR=./auth_info_baileys
```

### 3. Install Dependencies
- [ ] Open Terminal in server directory
- [ ] Run: `npm install`
- [ ] Verify `package.json` and `package-lock.json` are present

### 4. Start with PM2 (Recommended)
- [ ] Install PM2 globally: `npm install -g pm2`
- [ ] Start server: `pm2 start index.js --name allied-tajar-api`
- [ ] Setup PM2 startup: `pm2 startup`
- [ ] Save PM2 process list: `pm2 save`
- [ ] Check status: `pm2 status`

### 5. WhatsApp QR Code
- [ ] Access: `http://your-domain.com:5000/api/qr-code` or check PM2 logs
- [ ] Scan QR code with official WhatsApp number
- [ ] Verify connection at: `http://your-domain.com:5000/api/whatsapp-status`

---

## 🟣 CodeIgniter 4 PHP Application Deployment

### 1. Upload CI4 Files
- [ ] In cPanel **File Manager**, navigate to `public_html/`
- [ ] Create folder: `allied_tajar_ci4`
- [ ] Upload:
  - `app/` folder
  - `public/` folder (must be document root)
  - `writable/` folder (if exists)

### 2. Configure Web Server
- [ ] Set `public/` as document root, OR
- [ ] Create virtual host: `public_html/allied_tajar_ci4/public/`

### 3. Environment Configuration
- [ ] Create `.env` in project root:
```env
CI_ENVIRONMENT = production
CI_DEBUG = false
DB_HOST = localhost
DB_USER = your_db_user
DB_PASS = your_db_password
DB_NAME = allied_tajar
```

### 4. Configure API Base URL
- [ ] Edit `app/Config/App.php`:
```php
public $baseURL = 'http://your-domain.com/allied_tajar_ci4';
```

### 5. Start CI4 Development (or configure Apache/Nginx)
- [ ] Or run: `cd allied_tajar_ci4 && php spark serve`
- [ ] Or configure web server to serve from `public/` directory

---

## 🔗 API Endpoints (All Environments)

| Endpoint | Method | Description |
|----------|--------|-------------|
| `/api/employees` | GET | List all employees |
| `/api/employees` | POST | Add new employee |
| `/api/employees/:id` | GET/PUT/DELETE | Employee by ID |
| `/api/transactions` | GET | Get transactions with search/filter |
| `/api/send-payout` | POST | Send payout + WhatsApp message |
| `/api/whatsapp-status` | GET | Check WhatsApp connection |
| `/api/qr-code` | GET | Get QR code |
| `/api/logout` | POST | Logout from WhatsApp |
| `/api/message-template` | GET | Get message template |
| `/api/message-template` | PUT | Update message template |

---

## ⚠️ Security Checklist

- [ ] **.env files** use placeholder credentials (`root/''`) - update before production
- [ ] **auth_info_baileys/** folder NOT committed to git (add to .gitignore)
- [ ] **Database** credentials updated from placeholders to real values
- [ ] **WhatsApp number** is official Allied Tajar number only
- [ ] **CORS** configured for production domain (currently allows all origins)
- [ ] **PM2** running with proper logs and restart settings

---

## 📊 Post-Deployment Verification

### 1. Database Test
```sql
SELECT * FROM master_records WHERE record_type = 'EMPLOYEE';
-- Should return 3 employees

SELECT * FROM master_records WHERE record_type = 'SETTING' AND meta_key = 'whatsapp_payout_template';
-- Should return message template
```

### 2. API Tests
- [ ] `GET http://your-domain.com/allied_tajar_ci4/api/employees` - returns employees JSON
- [ ] `POST http://your-domain.com/allied_tajar_ci4/api/employees` - add employee
- [ ] `POST http://your-domain.com:5000/api/send-payout` - send test payout
- [ ] `GET http://your-domain.com:5000/api/whatsapp-status` - check connection

### 3. WhatsApp Integration
- [ ] QR code scans successfully
- [ ] Message sends to employee WhatsApp numbers
- [ ] Transaction recorded in `master_records` with `record_type = 'TRANSACTION'`

---

## 🛠️ Troubleshooting

### WhatsApp Not Connecting
- Delete `auth_info_baileys/` folder and restart Node.js server
- Ensure phone has internet connection
- Scan QR code within 20 seconds of appearance

### Database Connection Failed
- Verify `.env` credentials match cPanel MySQL setup
- Ensure database `allied_tajar` exists
- Check MySQL is running in cPanel

### CORS Errors
- Update `server/index.js` CORS configuration for production domain
- Or add specific origin to `cors()` middleware

### Employee Not Found in API
- Verify employee was inserted with `record_type = 'EMPLOYEE'`
- Check `id` matches in URL parameter

---

## 📝 Notes

- **Single-table architecture**: All data (employees, transactions, settings) stored in `master_records` with `record_type` discriminator
- **Message template**: Stored in database as `SETTING` record_type with `meta_key = 'whatsapp_payout_template'`
- **Transaction logging**: Each payout automatically saves to `master_records` with `record_type = 'TRANSACTION'`
- **No React frontend**: CodeIgniter 4 PHP application provides all UI
- **PM2 recommended**: Keep Node.js server running 24/7 for persistent WhatsApp session

---

**🤖 Generated with [Claude Code](https://claude.com/claude-code)**