# CMS Project - PHP Backend Setup Guide

## Overview
This is a complete PHP backend for the CampusVoice CMS system with MySQL database support. The system manages student/faculty complaints, track their status, and provides admin functionality for managing submissions.

## Prerequisites
- XAMPP (or similar PHP environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server

## Installation Steps

### 1. Database Setup
The database setup script will create all necessary tables and insert default data.

Run the setup script by accessing it in your browser:
```
http://localhost/cms-project/setup.php
```

Or run the SQL file manually:
```sql
mysql -u root -p < database/init.sql
```

### 2. Default Credentials
After setup, you can login with:

**Admin Account:**
- Email: `admin@college.edu`
- Password: `admin123`

**Student Account:**
- Email: `student@college.edu`
- Password: `admin123`

**Teacher Account:**
- Email: `teacher@college.edu`
- Password: `admin123`

## Project Structure

```
cms-project/
├── api/
│   ├── includes/
│   │   └── config.php          # Database configuration and helpers
│   ├── auth.php                # Authentication endpoints
│   ├── complaints.php          # Complaint management
│   ├── upvote.php              # Upvote functionality
│   ├── my-complaints.php       # User's complaints
│   ├── dashboard.php           # Dashboard data
│   ├── profile.php             # User profile
│   ├── logout.php              # Logout endpoint
│   └── admin/
│       ├── overview.php        # Admin overview stats
│       ├── complaints.php      # Manage all complaints
│       ├── users.php           # Manage users
│       ├── departments.php     # Manage departments
│       └── settings.php        # System settings
├── client/
│   ├── index.html              # Landing page
│   ├── auth.html               # Login/Register
│   ├── dashboard.html          # User dashboard
│   ├── feed.html               # Public complaints feed
│   ├── submit-complaint.html   # Submit new complaint
│   ├── track-complaints.html   # Track user complaints
│   ├── admin-panel.html        # Admin overview
│   ├── admin-complaints.html   # Manage complaints
│   ├── admin-users.html        # Manage users
│   ├── admin-departments.html  # Manage departments
│   ├── admin-settings.html     # System settings
│   ├── help.html               # Help/FAQ
│   ├── css/
│   │   ├── styles.css
│   │   ├── variables.css
│   │   └── feed.css
│   └── js/
│       ├── api-client.js       # API client class
│       ├── main.js             # Common functions
│       ├── auth.js             # Authentication logic
│       ├── feed.js             # Feed page logic
│       ├── dashboard.js        # Dashboard logic
│       ├── track-complaints.js # Track complaints logic
│       ├── submit-complaint.js # Submit complaint logic6       ├── admin-panel.js     # Admin panel logic
│       └── mock-data.js        # (Legacy) Mock data
├── database/
│   └── init.sql                # Database initialization script
├── setup.php                   # Setup script
└── README.md                   # This file
```

## API Endpoints

### Authentication
- **POST** `/api/auth.php` - Login or Register
  - Actions: `login`, `register`

### Complaints
- **GET** `/api/complaints.php` - Get all complaints
  - Params: `page`, `category`, `priority`, `sort`
  
- **POST** `/api/complaints.php` - Submit new complaint
  - Body: `title`, `description`, `category`, `priority`, `isAnonymous`

- **GET** `/api/my-complaints.php` - Get user's complaints
  
- **POST** `/api/upvote.php` - Upvote a complaint
  - Body: `complaintId`

### User Dashboard
- **GET** `/api/dashboard.php` - Get dashboard data
- **GET** `/api/profile.php` - Get user profile
- **PUT** `/api/profile.php` - Update user profile

### Admin Endpoints
- **GET** `/api/admin/overview.php` - Get admin overview stats
- **GET** `/api/admin/complaints.php` - Get all complaints (admin)
- **PUT** `/api/admin/complaints.php` - Update complaint status
- **GET** `/api/admin/users.php` - Get all users
- **POST** `/api/admin/users.php` - Create new user
- **DELETE** `/api/admin/users.php` - Delete user
- **GET** `/api/admin/departments.php` - Get departments
- **POST** `/api/admin/departments.php` - Create department
- **PUT** `/api/admin/departments.php` - Update department
- **DELETE** `/api/admin/departments.php` - Delete department
- **GET** `/api/admin/settings.php` - Get system settings
- **PUT** `/api/admin/settings.php` - Update system settings

### Logout
- **POST** `/api/logout.php` - Logout user

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    password VARCHAR(255),
    role ENUM('student', 'teacher', 'admin'),
    department VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Complaints Table
```sql
CREATE TABLE complaints (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(255),
    description LONGTEXT,
    category VARCHAR(100),
    priority ENUM('Low', 'Medium', 'High', 'Urgent'),
    status ENUM('Submitted', 'In Review', 'Action Taken', 'Resolved'),
    is_anonymous BOOLEAN,
    upvotes INT DEFAULT 0,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### Other Tables
- `user_tokens` - Session management
- `departments` - Department management
- `complaint_timeline` - Complaint status history
- `upvotes` - Upvote tracking
- `settings` - System settings

## Configuration

Edit `api/includes/config.php` to change database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cms_project');
define('DB_PORT', 3306);
```

## Security Features

1. **Password Hashing**: Uses bcrypt for password storage
2. **Token-based Auth**: JWT-like token system for API authentication
3. **CORS Handling**: Configured for secure cross-origin requests
4. **SQL Injection Prevention**: Uses parameterized queries and escaping
5. **Role-based Access Control**: Admin and user role verification

## API Usage Examples

### Login User
```bash
curl -X POST http://localhost/cms-project/api/auth.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "login",
    "email": "student@college.edu",
    "password": "admin123"
  }'
```

### Register User
```bash
curl -X POST http://localhost/cms-project/api/auth.php \
  -H "Content-Type: application/json" \
  -d '{
    "action": "register",
    "name": "New User",
    "email": "newuser@college.edu",
    "password": "password123",
    "role": "student",
    "department": "Computer Science"
  }'
```

### Submit Complaint
```bash
curl -X POST http://localhost/cms-project/api/complaints.php \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TOKEN_HERE" \
  -d '{
    "title": "Library Issue",
    "description": "Books are not organized properly",
    "category": "Library",
    "priority": "Medium",
    "isAnonymous": false
  }'
```

### Get Complaints Feed
```bash
curl "http://localhost/cms-project/api/complaints.php?page=1&category=All&priority=All&sort=newest"
```

## Frontend Integration

The frontend uses the `APIClient` class in `client/js/api-client.js` for all API calls:

```javascript
// Login
const result = await api.login(email, password);

// Get complaints
const result = await api.getComplaints(page, category, priority, sort);

// Upvote
const result = await api.upvoteComplaint(complaintId);

// Submit complaint
const result = await api.submitComplaint(title, description, category, priority, isAnonymous);
```

## Error Handling

All API endpoints return JSON responses with the following format:

```json
{
    "success": true/false,
    "message": "Description",
    "data": {}
}
```

HTTP Status Codes:
- 200: Success
- 201: Created
- 400: Bad Request
- 401: Unauthorized
- 403: Forbidden
- 404: Not Found
- 500: Server Error

## Troubleshooting

### Database Connection Failed
- Check MySQL is running
- Verify credentials in `api/includes/config.php`
- Ensure database `cms_project` exists

### 401 Unauthorized
- Token may have expired
- Log out and login again
- Check Authorization header format

### CORS Errors
- Check CORS headers in `api/includes/config.php`
- Ensure frontend and backend are on same port or properly configured

## Future Enhancements

- [ ] Email notifications
- [ ] File attachments for complaints
- [ ] Advanced analytics and reporting
- [ ] Mobile app integration
- [ ] SMS notifications
- [ ] Real-time notifications using WebSockets
- [ ] Batch operations for admins
- [ ] Complaint templates
- [ ] Export to PDF/Excel

## Support
For issues or questions, contact the development team.
