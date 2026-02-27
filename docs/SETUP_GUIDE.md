# CMS Project Backend Setup Guide

## Quick Start (3 Steps)

### Step 1: Database Setup
1. Open your browser and navigate to: **http://localhost/cms-project/setup.php**
2. The setup script will automatically:
   - Create the `cms_project` database
   - Create all necessary tables
   - Insert default users and departments

**Expected output:**
```
Connected to MySQL server
Database initialized successfully!

Created tables:
- users
- user_tokens
- departments
- complaints
- complaint_timeline
- upvotes
- settings

Default users created: 3
Default departments created: 6

✓ Setup completed successfully!

Default Credentials:
- Email: admin@college.edu (Password: admin123)
- Email: student@college.edu (Password: admin123)
- Email: teacher@college.edu (Password: admin123)
```

### Step 2: Access the Application
1. Open **http://localhost/cms-project/client/index.html**
2. Click on "Get Started" or "Login / Register"
3. Login with any of the default credentials above

### Step 3: Start Using
- **Students/Teachers**: Submit complaints, upvote, track status
- **Admins**: Manage complaints, users, departments, and settings

---

## Detailed Setup Instructions

### Prerequisites
- XAMPP installed and running
- MySQL server running
- PHP 7.4 or higher
- Apache web server

### Step-by-Step Installation

#### 1. Extract Project Files
```
Extract cms-project folder to: C:\xampp\htdocs\
Result: C:\xampp\htdocs\cms-project\
```

#### 2. Verify Database Credentials
Edit `api/includes/config.php` and verify:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Usually empty in XAMPP
define('DB_NAME', 'cms_project');
define('DB_PORT', 3306);
```

#### 3. Run Setup Script
**Option A - Browser (Recommended)**
```
1. Start XAMPP (Apache + MySQL)
2. Open browser: http://localhost/cms-project/setup.php
3. Follow the instructions
```

**Option B - Command Line**
```bash
cd C:\xampp\htdocs\cms-project
mysql -u root -p < database/init.sql
```

#### 4. Verify Installation
After setup, check:
1. Database exists: `mysql -u root -e "SHOW DATABASES;"`
2. Tables created: `mysql cms_project -u root -e "SHOW TABLES;"`
3. Default users: `mysql cms_project -u root -e "SELECT * FROM users;"`

---

## Testing the API

### Test 1: Login
```bash
curl -X POST http://localhost/cms-project/api/auth.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "login",
    "email": "student@college.edu",
    "password": "admin123"
  }'
```

**Expected Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 2,
            "name": "John Student",
            "email": "student@college.edu",
            "role": "student",
            "department": "Computer Science"
        },
        "token": "abc123def456..."
    }
}
```

### Test 2: Get Complaints Feed
```bash
curl "http://localhost/cms-project/api/complaints.php?page=1&category=All&priority=All"
```

### Test 3: Submit Complaint
```bash
TOKEN="your_token_here"
curl -X POST http://localhost/cms-project/api/complaints.php \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "title": "Test Complaint",
    "description": "Testing the API",
    "category": "Infrastructure",
    "priority": "Medium",
    "isAnonymous": false
  }'
```

---

## Directory Structure

```
cms-project/
├── api/                          # Backend API
│   ├── admin/
│   │   ├── complaints.php       # Manage complaints
│   │   ├── users.php            # Manage users
│   │   ├── departments.php      # Manage departments
│   │   ├── overview.php         # Admin stats
│   │   └── settings.php         # System settings
│   ├── includes/
│   │   └── config.php           # Configuration & helpers
│   ├── auth.php                 # Authentication
│   ├── complaints.php           # Submit/get complaints
│   ├── upvote.php               # Upvoting
│   ├── my-complaints.php        # User complaints
│   ├── dashboard.php            # Dashboard data
│   ├── profile.php              # User profile
│   └── logout.php               # Logout
├── client/                       # Frontend
│   ├── index.html               # Home page
│   ├── auth.html                # Login/Register
│   ├── dashboard.html           # User dashboard
│   ├── feed.html                # Public feed
│   ├── submit-complaint.html    # Submit form
│   ├── track-complaints.html    # My complaints
│   ├── admin-panel.html         # Admin home
│   ├── admin-complaints.html    # Admin complaints
│   ├── admin-users.html         # Admin users
│   ├── admin-departments.html   # Admin departments
│   ├── admin-settings.html      # Admin settings
│   ├── help.html                # Help/FAQs
│   ├── css/
│   │   ├── styles.css
│   │   ├── variables.css
│   │   └── feed.css
│   └── js/
│       ├── api-client.js        # API client
│       ├── main.js              # Common functions
│       ├── auth.js              # Auth logic
│       ├── feed.js              # Feed logic
│       ├── dashboard.js         # Dashboard logic
│       ├── submit-complaint.js  # Submit form logic
│       ├── track-complaints.js  # Track logic
│       ├── admin-panel.js       # Admin panel logic
│       ├── admin-complaints.js  # Admin complaints logic
│       ├── admin-users.js       # Admin users logic
│       ├── admin-departments.js # Admin depts logic
│       ├── admin-settings.js    # Admin settings logic
│       └── mock-data.js         # (Legacy)
├── database/
│   └── init.sql                 # Database schema
├── setup.php                    # Setup script
└── README.md                    # Documentation
```

---

## Database Schema Overview

### Users Table
- **id**: Primary key
- **name**: User's full name
- **email**: Unique email address
- **password**: Hashed password (bcrypt)
- **role**: student, teacher, admin
- **department**: User's department

### Complaints Table
- **id**: Primary key
- **user_id**: Foreign key to users
- **title**: Complaint subject
- **description**: Detailed description
- **category**: Academic, Infrastructure, Canteen, etc.
- **priority**: Low, Medium, High, Urgent
- **status**: Submitted, In Review, Action Taken, Resolved
- **is_anonymous**: Boolean flag
- **upvotes**: Vote count

### Supporting Tables
- **user_tokens**: Session tokens for API authentication
- **departments**: Available departments
- **complaint_timeline**: Status change history
- **upvotes**: User upvote tracking
- **settings**: System configuration

---

## Common Issues & Solutions

### Issue: "Database connection failed"
**Solution:**
1. Ensure MySQL is running in XAMPP
2. Check credentials in `api/includes/config.php`
3. Run `mysql -u root -e "CREATE DATABASE cms_project;"`

### Issue: "401 Unauthorized"
**Solution:**
1. Token may be expired
2. Login again in the frontend
3. Check Authorization header format

### Issue: "404 Not Found" for API
**Solution:**
1. Verify file paths in `api/` directory
2. Check `.htaccess` if using URL rewriting
3. Ensure PHP is parsing `.php` files

### Issue: Can't access http://localhost/cms-project/
**Solution:**
1. Ensure XAMPP Apache is running
2. Verify folder is in `C:\xampp\htdocs\`
3. Check folder name matches URL

---

## API Response Format

All API endpoints return JSON:

```json
{
    "success": true/false,
    "message": "Descriptive message",
    "data": {}  // May contain array or object
}
```

### HTTP Status Codes
- **200**: Success
- **201**: Created
- **400**: Bad Request
- **401**: Unauthorized
- **403**: Forbidden
- **404**: Not Found
- **500**: Server Error

---

## Features Implemented

### Authentication
- User registration with role selection
- Secure login with token-based auth
- Password hashing with bcrypt
- Session management

### Complaint Management
- Submit new complaints
- View public feed with filtering/sorting
- Track personal complaints
- Upvote complaints
- Anonymous submission option
- Status tracking with timeline

### Admin Features
- View all complaints with admin panel
- Update complaint status
- Manage user accounts
- Manage departments
- View system statistics
- System settings management

### User Features
- User login/logout
- View public feed
- Submit complaints
- Track own complaints
- View personal dashboard
- Manage profile
- Upvote complaints

---

## Security Features

1. **Password Security**: Bcrypt hashing with salt
2. **Token Authentication**: JWT-like token system
3. **Authorization**: Role-based access control
4. **SQL Injection Prevention**: Prepared statements
5. **CORS Protection**: Configured headers
6. **Input Validation**: Server-side validation
7. **Session Management**: Token expiration

---

## Performance Optimization

1. **Database Indexes**: Optimized queries
2. **Pagination**: 10-20 items per page
3. **Lazy Loading**: Load data on demand
4. **Caching**: Could be added for statistics
5. **Query Optimization**: Efficient JOINs

---

## Future Enhancements

- [ ] Email notifications
- [ ] File attachment support
- [ ] Advanced analytics
- [ ] Real-time notifications
- [ ] Mobile app
- [ ] SMS alerts
- [ ] Report export (PDF/Excel)
- [ ] Batch operations
- [ ] Complaint templates
- [ ] Multi-language support

---

## Support & Troubleshooting

For detailed API documentation, see: [README.md](README.md)

For common issues, check the "Common Issues & Solutions" section above.

---

**Installation Complete!** 🎉

You can now:
1. Access the frontend: http://localhost/cms-project/client/index.html
2. Login with default credentials
3. Start submitting and tracking complaints
4. Access admin panel if you're an admin user

**Happy coding!**
