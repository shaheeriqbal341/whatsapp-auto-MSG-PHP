# CodeIgniter 4 Deployment Guide for Allied Tajar WhatsApp System

## 1. Database Setup (MySQL)

### Create the database and tables
1. Log in to CPanel
2. Open **MySQL Databases**
3. Create a new database named `allied_tajar`
4. Create a database user with full privileges
5. Assign the user to the database

### Import the database schema
1. Open **phpMyAdmin** from CPanel
2. Select the `allied_tajar` database
3. Click **Import** 
4. Upload the `allied_tajar.sql` file
5. Click **Go** to import

### Sample data will be loaded automatically

## 2. CodeIgniter 4 Setup

### Upload files to CPanel
1. In CPanel, open **File Manager**
2. Navigate to `public_html` directory
3. Create a new folder: `allied_tajar_ci4`
4. Upload all files from the CI4 folder structure to this directory:
   - `app/` folder
   - `public/` folder
   - `writable/` folder (if exists)
   - `database/` folder (if exists)

### Configure environment variables
1. In CPanel, open **Setup Node.js App** (or look for PHP version selector)
2. Set PHP version to 8.1 or higher
3. Create a `.env` file in the root directory with:
   ```
   CI_ENVIRONMENT = production
   CI_DEBUG = false
   DB_HOST = localhost
   DB_USER = your_db_user
   DB_PASS = your_db_password
   DB_NAME = allied_tajar
   ```

## 3. PHP-Only Frontend Application

The React.js frontend has been completely replaced with a CodeIgniter 4 PHP implementation. All UI components, theme switching, modals, PDF export, search/filter, and interactivity are now server-rendered PHP views.

### Running Locally

1. Start the CI4 PHP development server (or ensure your web server like Apache/Nginx is configured with `public/` as the document root):
   ```bash
   php spark serve
   ```
   The app will be available at `http://localhost:8080` (or the configured port).

2. Ensure the Node.js WhatsApp server is running on port 5000:
   ```bash
   cd server
   node index.js
   ```
   The API endpoints at `http://localhost:5000` are used by the CI4 app for WhatsApp operations (QR code, send message, status, logout, message template).

### API Endpoints (CI4 PHP App → Node.js Server)

The CI4 PHP app proxies WhatsApp operations to the Node.js server via cURL. All Node.js endpoints remain on port 5000.

| Endpoint | Method | Description (proxied from CI4) |
|---------|--------|--------------------------------|
| `/api/employees` | GET | Get all employees |
| `/api/employees` | POST | Add new employee |
| `/api/employees/:id` | GET/PUT/DELETE | Employee by ID |
| `/api/transactions` | GET | Get transactions with search/filter |
| `/api/send-payout` | POST | Send payout notification |
| `/api/whatsapp-status` | GET | Check WhatsApp connection status |
| `/api/qr-code` | GET | Get QR code (will be empty until WhatsApp connects) |
| `/api/logout` | POST | Logout from WhatsApp |
| `/api/message-template` | GET | Get message template |
| `/api/message-template` | PUT | Update message template |

### CPanel Deployment

1. In CPanel, open **File Manager**
2. Navigate to `public_html` directory
3. Create a new folder: `allied_tajar_ci4`
4. Upload all files from the CI4 project structure (`app/`, `public/`, `writable/`)
5. Configure your web server to use `public/` as the document root (or set up a virtual host pointing to `public_html/allied_tajar_ci4/public/`)

### Environment Configuration

1. In CPanel, open **Setup Node.js App** (or look for PHP version selector)
2. Set PHP version to 8.1 or higher
3. Create a `.env` file in the root directory with:
   ```
   CI_ENVIRONMENT = production
   CI_DEBUG = false
   DB_HOST = localhost
   DB_USER = your_db_user
   DB_PASS = your_db_password
   DB_NAME = allied_tajar
   ```
4. Ensure the Node.js WhatsApp server is configured separately on port 5000

### Important Notes

- The Node.js WhatsApp server must be running for the application to work (WhatsApp QR code, messages, status)
- WhatsApp QR code will appear when you scan it with your official WhatsApp app
- The application will automatically use the database tables we created
- All API responses from CI4 are in JSON format (proxied to Node.js endpoints)
- The React.js `client/` folder has been removed from this repository