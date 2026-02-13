# 🚀 Lead Fashion - Setup Instructions

## Initial Setup (First Time Only)

### Step 1: Configure Environment Variables

1. **Copy the example environment file:**
   ```bash
   cp .env.example .env
   ```

2. **Edit `.env` file** and update with your settings:
   ```env
   # Database Configuration
   DB_HOST=localhost
   DB_PORT=3306
   DB_USER=root
   DB_PASS=your_password
   DB_NAME=lead_fashion
   
   # Application Settings
   APP_ENV=development
   APP_DEBUG=true
   ```

### Step 2: Run Database Setup

1. **Access the setup URL in your browser:**
   ```
   http://localhost/lead-fashion/database-setup.php
   ```

   OR **Run from command line:**
   ```bash
   php database-setup.php
   ```

2. **What it does:**
   - Creates the database if it doesn't exist
   - Creates all required tables automatically
   - Sets up database views for reporting
   - Creates default admin account

### Step 3: Verify Installation

1. **Test public site:**
   ```
   http://localhost/lead-fashion/
   ```

2. **Test admin login:**
   ```
   http://localhost/lead-fashion/admin/login.php
   ```
   - Username: `admin`
   - Password: `admin123`

### Step 4: Post-Installation

1. **⚠️ IMPORTANT: Change Admin Password**
   - Login to admin panel
   - Update your admin credentials immediately

2. **Set Directory Permissions:**
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/headshots/
   chmod 755 uploads/fullbody/
   chmod 755 uploads/sidepose/
   ```

3. **For Production:**
   - Copy `.env` to `.env.production`
   - Update all production values in `.env.production`
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Use production database credentials
   - Keep `.env` file out of version control (add to .gitignore)

## Environment Variables Reference

### Database Settings
| Variable | Description | Example |
|----------|-------------|---------|
| `DB_HOST` | Development database host | `localhost` |
| `DB_HOST_PROD` | Production database host | `prod.server.com` |
| `DB_PORT` | Database port | `3306` |
| `DB_USER` | Development database user | `root` |
| `DB_USER_PROD` | Production database user | `prod_user` |
| `DB_PASS` | Development password | `password` |
| `DB_PASS_PROD` | Production password | `secure_pass` |
| `DB_NAME` | Development database name | `lead_fashion` |
| `DB_NAME_PROD` | Production database name | `lead_fashion_prod` |

### Application Settings
| Variable | Description | Default |
|----------|-------------|---------|
| `APP_ENV` | Environment mode | `development` |
| `APP_DEBUG` | Enable debug mode | `true` |
| `APP_NAME` | Application name | `Lead Fashion` |
| `APP_URL` | Application URL | `http://localhost/lead-fashion` |
| `SESSION_TIMEOUT` | Session timeout (seconds) | `3600` |

### File Upload Settings
| Variable | Description | Default |
|----------|-------------|---------|
| `UPLOAD_DIR` | Upload directory path | `uploads` |
| `MAX_FILE_SIZE` | Max file size (bytes) | `5242880` (5MB) |
| `ALLOWED_IMAGE_TYPES` | Allowed image types | `jpg,jpeg,png,gif` |

### Admin Settings
| Variable | Description |
|----------|-------------|
| `ADMIN_USERNAME` | Default admin username |
| `ADMIN_PASSWORD` | Default admin password |

## Troubleshooting

### "database-setup.php not found"
- Make sure you're in the correct directory
- File should be in the root of `/lead-fashion/`

### "Connection failed"
- Check database credentials in `.env`
- Verify MySQL is running
- Ensure DB_HOST is accessible

### "Permission denied" on uploads
```bash
# Fix permissions
chmod 755 uploads/
chmod 755 uploads/headshots/
chmod 755 uploads/fullbody/
chmod 755 uploads/sidepose/
```

### "Can't create database"
- Verify database user has CREATE privileges
- Run this command in MySQL:
```sql
GRANT ALL PRIVILEGES ON lead_fashion.* TO 'root'@'localhost';
FLUSH PRIVILEGES;
```

### Columns already exist error
- This is normal - the script checks "IF NOT EXISTS"
- It's safe to run setup multiple times

## File Structure After Setup

```
lead-fashion/
├── .env                           # Your local configuration (CREATE THIS)
├── .env.example                   # Example configuration
├── database-setup.php             # Database setup script
├── database.sql                   # Legacy SQL file (for reference)
├── README.md
├── SETUP.md                       # This file
├── index.php
├── apply.php
├── ...other files...
└── uploads/
    ├── headshots/                # ✓ Created automatically
    ├── fullbody/                 # ✓ Created automatically
    └── sidepose/                 # ✓ Created automatically
```

## For Developers

### Initialize Database in Code
```php
<?php
require_once 'database-setup.php';
// Database connection is now available via $conn
?>
```

### Check Database Status
```php
<?php
require_once 'database-setup.php';
echo "DB_NAME: " . DB_NAME . "<br>";
echo "APP_ENV: " . APP_ENV . "<br>";
echo "Debug: " . (APP_DEBUG ? 'ON' : 'OFF') . "<br>";
?>
```

## Support

- **Database Issues:** Check `.env` configuration
- **Setup Errors:** Review `.env` file and MySQL permissions
- **Permission Issues:** Verify folder chmod settings
- **Connection Problems:** Test MySQL connection with credentials

---

**Last Updated:** January 2026
