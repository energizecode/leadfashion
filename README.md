# Lead Fashion - Model Application System

A professional PHP-based web application for managing model applications with an admin dashboard.

## 📁 Project Structure

```
lead-fashion/
├── index.php                    # Home page
├── apply.php                    # Model application form
├── submit_application.php       # Form submission handler
├── success.php                  # Success confirmation page
├── database.sql                 # Database setup script
│
├── /admin
│   ├── login.php               # Admin authentication
│   ├── dashboard.php           # Admin dashboard with statistics
│   ├── applications.php        # All applications with filters
│   ├── view_application.php    # Detailed application view & decision
│   └── logout.php              # Logout handler
│
├── /uploads
│   ├── headshots/              # Headshot photos
│   ├── fullbody/               # Full body photos
│   └── sidepose/               # Side pose photos
│
├── /includes
│   ├── db.php                  # Database connection
│   ├── auth.php                # Authentication functions
│   ├── header.php              # Header template
│   └── footer.php              # Footer template
│
└── /assets
    ├── /css
    │   └── style.css           # Vibrant theme stylesheet
    ├── /js
    │   └── script.js           # JavaScript functions
    └── /images                 # Image assets
```

## 🗄️ Database Structure

### Tables

#### `model_applications`
- **id** (PK): Auto-increment ID
- **Personal Info**: full_name, dob, age, gender, nationality, city, phone, email
- **Measurements**: height, weight, chest, waist, hips, shoe_size, skin_tone
- **Experience**: category, experience, previous_agency, instagram_link, bio
- **Photos**: headshot, full_body, side_pose
- **Status**: status (Pending/Approved/Rejected), admin_note
- **Timestamps**: created_at, updated_at

#### `admin_users`
- **id** (PK): Auto-increment ID
- **username**: Unique username
- **password**: Hashed password
- **created_at**: Account creation timestamp

## 🚀 Installation & Setup

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- Web server (Apache/Nginx)

### Steps

1. **Extract the project** to your web server directory

2. **Create the database**:
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Update database credentials** in `/includes/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'lead_fashion');
   ```

4. **Set permissions** for uploads directory:
   ```bash
   chmod 755 uploads/
   chmod 755 uploads/headshots/
   chmod 755 uploads/fullbody/
   chmod 755 uploads/sidepose/
   ```

5. **Access the application**:
   - User site: `http://localhost/lead-fashion/`
   - Admin panel: `http://localhost/lead-fashion/admin/login.php`

## 🔐 Default Admin Credentials

- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Change these credentials immediately after first login!**

## 📋 Features

### Public Site
- ✅ Professional home page with call-to-action
- ✅ Comprehensive application form with validation
- ✅ Multi-file upload (headshot, full body, side pose)
- ✅ Real-time form validation
- ✅ Success confirmation page

### Admin Dashboard
- ✅ Login authentication system
- ✅ Dashboard with statistics (Total, Pending, Approved, Rejected)
- ✅ View all applications with filtering
- ✅ Detailed application view with photos
- ✅ Approve/Reject applications
- ✅ Admin notes functionality
- ✅ Responsive design

### Design
- 🎨 Vibrant theme with pink (#FF1493) and cyan (#00CED1)
- 📱 Fully responsive (mobile, tablet, desktop)
- ⚡ Clean, professional UI
- 🎯 User-friendly navigation

## 📊 Form Fields

### Personal Information
- Full Name, Date of Birth, Age, Gender
- Nationality, City, Phone, Email

### Physical Measurements
- Height (cm), Weight (kg)
- Chest, Waist, Hips (cm)
- Shoe Size, Skin Tone

### Experience
- Category (Female Model, Male Model, Plus Size, Child, Plus Age)
- Experience Level (Beginner, Intermediate, Professional)
- Previous Agency, Instagram Link
- Bio/About

### Photos
- Headshot (required)
- Full Body Photo (required)
- Side Pose Photo (required)

## 🔒 Security Features

- ✅ Password hashing (bcrypt)
- ✅ Session-based authentication
- ✅ SQL prepared statements
- ✅ Input sanitization
- ✅ File upload validation
- ✅ CSRF protection ready

## 📝 Usage

### For Models
1. Visit the homepage
2. Click "Apply Now"
3. Fill out the application form completely
4. Upload required photos
5. Submit the form
6. Wait for admin review

### For Admins
1. Login with credentials
2. View dashboard statistics
3. Review applications in detail
4. Approve or reject applications
5. Add admin notes for reference

## 🛠️ Customization

### Change Theme Colors
Edit `/assets/css/style.css`:
```css
:root {
    --primary-color: #FF1493;    /* Change pink */
    --secondary-color: #00CED1;  /* Change cyan */
    --dark-color: #1a1a1a;
    --light-color: #f5f5f5;
}
```

### Add New Admin Users
```sql
INSERT INTO admin_users (username, password) 
VALUES ('newadmin', SHA2('password123', 256));
```

## ⚠️ Important Notes

- Create uploads directory with proper permissions
- Back up your database regularly
- Update admin credentials
- Test file upload limits
- Use HTTPS in production
- Enable error logging for debugging

## 📞 Support

For issues or questions, check:
1. Database credentials in `includes/db.php`
2. Folder permissions for uploads
3. PHP error logs
4. MySQL connection settings

## 📄 License

This project is created for Lead Fashion. All rights reserved.

---

**Version**: 1.0.0  
**Last Updated**: January 2026
