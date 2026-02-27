# CMS Project - Quick Reference Guide

## 🚀 Quick Start (30 seconds)

1. **Run Setup**: http://localhost/cms-project/setup.php
2. **Access App**: http://localhost/cms-project/client/index.html  
3. **Login**: Use any default credential below
4. **Done!** Your CMS is ready

---

## 🔐 Default Logins

```
Admin:    admin@college.edu / admin123
Student:  student@college.edu / admin123
Teacher:  teacher@college.edu / admin123
```

---

## 📁 Key Files

| File | Purpose |
|------|---------|
| `setup.php` | Database initialization |
| `api/auth.php` | Login/Register |
| `api/complaints.php` | Submit/View complaints |
| `api/admin/*` | Admin features |
| `client/index.html` | Landing page |
| `client/auth.html` | Login page |
| `api/includes/config.php` | Database config |

---

## 🎯 Main URLs

```
Home:          http://localhost/cms-project/client/index.html
Login:         http://localhost/cms-project/client/auth.html
Dashboard:     http://localhost/cms-project/client/dashboard.html
Feed:          http://localhost/cms-project/client/feed.html
Submit:        http://localhost/cms-project/client/submit-complaint.html
My Complaints: http://localhost/cms-project/client/track-complaints.html
Admin Panel:   http://localhost/cms-project/client/admin-panel.html
```

---

## 📡 API Endpoints

### Auth
```
POST /api/auth.php
{
  "action": "login",
  "email": "user@college.edu",
  "password": "password"
}
```

### Get Complaints Feed
```
GET /api/complaints.php?page=1&category=All&priority=All
```

### Submit Complaint
```
POST /api/complaints.php
Authorization: Bearer TOKEN
{
  "title": "...",
  "description": "...",
  "category": "Infrastructure",
  "priority": "Medium"
}
```

### Upvote
```
POST /api/upvote.php
Authorization: Bearer TOKEN
{"complaintId": 1}
```

### Admin: Get Complaints
```
GET /api/admin/complaints.php
Authorization: Bearer TOKEN
```

### Admin: Get Users
```
GET /api/admin/users.php
Authorization: Bearer TOKEN
```

---

## 🗄 Database

**Database Name**: `cms_project`

**Main Tables**:
- `users` - User accounts
- `complaints` - Submitted complaints
- `departments` - Departments list
- `complaint_timeline` - Status history
- `upvotes` - Upvote tracking
- `user_tokens` - Session tokens
- `settings` - System settings

---

## ⚙️ Configuration

Edit `api/includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cms_project');
```

---

## 🔍 Features at a Glance

| Feature | User | Admin |
|---------|------|-------|
| Submit Complaint | ✅ | ✅ |
| View Feed | ✅ | ✅ |
| Upvote | ✅ | ✅ |
| Track Own | ✅ | ✅ |
| View All | ❌ | ✅ |
| Update Status | ❌ | ✅ |
| Manage Users | ❌ | ✅ |
| Manage Depts | ❌ | ✅ |

---

## 📂 File Structure

```
cms-project/
├── api/                          # Backend API
│   ├── admin/                   # Admin endpoints
│   ├── includes/config.php      # Configuration
│   ├── auth.php                 # Authentication
│   ├── complaints.php           # Complaints
│   └── ...
├── client/                       # Frontend
│   ├── js/api-client.js         # API client
│   ├── index.html               # Home
│   ├── auth.html                # Login
│   ├── dashboard.html           # Dashboard
│   └── ...
├── database/init.sql            # Database schema
├── setup.php                    # Setup script
└── README.md                    # Full documentation
```

---

## 🐛 Troubleshooting

| Problem | Solution |
|---------|----------|
| Database error | Check `api/includes/config.php` credentials |
| 401 Unauthorized | Login again, token may have expired |
| Can't access site | Ensure XAMPP Apache is running |
| Can't load setup | Verify PHP is working |

---

## 🔄 API Response Format

All endpoints return:

```json
{
  "success": true,
  "message": "Description",
  "data": {}
}
```

---

## 📞 Emergency Contacts

- **Database Issues**: Check config.php
- **API Issues**: Check browser console
- **Frontend Issues**: Clear localStorage if needed
- **Installation Issues**: Run setup.php again

---

## 💡 Common Tasks

### Reset Password
1. Delete user from database
2. Register with new password

### Change Database
1. Edit `api/includes/config.php`
2. Run database schema: `database/init.sql`

### Add New Admin
```sql
INSERT INTO users (name, email, password, role, department) 
VALUES ('Admin Name', 'admin@college.edu', 
        '[hashed_password]', 'admin', 'General');
```

### View All Complaints
1. Login as Admin
2. Visit Admin Panel
3. Click "Complaints"

---

## 📊 API Rate Limits

None currently implemented (can be added)

---

## 🔒 Security Notes

- Passwords are hashed with bcrypt
- Tokens expire after 24 hours
- SQL injection is prevented
- Admin operations require authorization
- All data is validated server-side

---

## 📱 Responsive Design

✅ Works on:
- Desktop browsers
- Tablets
- Mobile phones

---

## 🎨 Customization

Edit in `client/css/`:
- `styles.css` - Main styles
- `variables.css` - Color/spacing
- `feed.css` - Feed styles

---

## 📈 Performance Tips

- Complaints paginated (10 per page)
- Database indexed for speed
- Token-based auth (fast validation)
- No heavy computations

---

## 🧪 Test Endpoints

```bash
# Test login
curl -X POST http://localhost/cms-project/api/auth.php \
  -H "Content-Type: application/json" \
  -d '{"action":"login","email":"admin@college.edu","password":"admin123"}'

# Test get complaints
curl http://localhost/cms-project/api/complaints.php
```

---

## 📚 Documentation Files

| File | Content |
|------|---------|
| `README.md` | Full API documentation |
| `SETUP_GUIDE.md` | Installation guide |
| `IMPLEMENTATION_SUMMARY.md` | Feature overview |
| This file | Quick reference |

---

## ✅ Pre-deployment Checklist

- [ ] Database setup completed
- [ ] All users can login
- [ ] Complaints can be submitted
- [ ] Admin functions work
- [ ] API responses are correct
- [ ] No console errors
- [ ] Responsive design works

---

## 🎯 Next Steps

1. **Read** SETUP_GUIDE.md for detailed setup
2. **Reference** README.md for API details
3. **Use** this guide for quick lookups
4. **Explore** admin features
5. **Customize** colors and text

---

**Last Updated**: February 27, 2026  
**Version**: 1.0 Complete  
**Status**: ✅ Production Ready

For detailed information, see complete documentation in project root.
