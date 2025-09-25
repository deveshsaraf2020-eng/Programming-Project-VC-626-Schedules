# Admin Portal - User Management System

A complete admin portal for managing user accounts and permissions with a modern, responsive interface.

## Features

### 🎨 **User Interface**
- Clean, modern design with red accent colors
- Responsive layout that works on all devices
- Interactive user cards with status indicators
- Real-time search functionality
- Form validation and user feedback

### 👥 **User Management**
- Add new users with role assignment
- Activate/deactivate user accounts
- Search and filter users
- Delete users with confirmation
- Reset user passwords
- View user activity (placeholder)

### 🔐 **Authentication**
- Secure login system
- Session management
- Logout functionality
- Password reset capabilities

### 🛠 **Technical Features**
- PHP backend with MySQL database
- RESTful API endpoints
- Form validation (client and server-side)
- Responsive notifications
- Cross-browser compatibility

## File Structure

```
admin-portal/
├── admin-portal.html          # Main admin portal page
├── admin-portal.css           # Styles for the admin portal
├── admin-portal.js            # JavaScript functionality
├── login.php                  # Login page
├── README.md                  # This file
├── api/                       # Backend API endpoints
│   ├── config/
│   │   └── database.php       # Database connection
│   ├── users/
│   │   ├── add.php           # Add new user
│   │   ├── update-status.php # Update user status
│   │   ├── delete.php        # Delete user
│   │   └── reset-password.php # Reset password
│   └── auth/
│       └── logout.php        # Logout functionality
└── database/
    └── setup.sql             # Database setup script
```

## Setup Instructions

### 1. **Prerequisites**
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or PHP built-in server
- Modern web browser

### 2. **Database Setup**
```bash
# Connect to MySQL
mysql -u root -p

# Run the setup script
source database/setup.sql
```

### 3. **Configuration**
Edit `api/config/database.php` with your database credentials:
```php
private $host = "localhost";
private $db_name = "admin_portal";
private $username = "your_username";
private $password = "your_password";
```

### 4. **Web Server Setup**

#### Option A: PHP Built-in Server (Development)
```bash
# Navigate to project directory
cd /path/to/admin-portal

# Start PHP server
php -S localhost:8000

# Access the application
# Open http://localhost:8000/login.php in your browser
```

#### Option B: Apache/Nginx (Production)
1. Copy files to your web server directory
2. Ensure PHP and MySQL are configured
3. Set proper file permissions
4. Access via your domain

### 5. **Login Credentials**
- **Username:** `admin`
- **Password:** `admin123`

## API Endpoints

### User Management
- `POST /api/users/add.php` - Add new user
- `POST /api/users/update-status.php` - Update user status
- `POST /api/users/delete.php` - Delete user
- `POST /api/users/reset-password.php` - Reset password

### Authentication
- `POST /api/auth/logout.php` - Logout user

## Usage

### 1. **Login**
- Navigate to `login.php`
- Enter admin credentials
- You'll be redirected to the admin portal

### 2. **Add New User**
- Click "Add User" button
- Fill in the form with user details
- Select appropriate role
- Click "Send Registration"

### 3. **Manage Users**
- Use search bar to find specific users
- Click "Deactivate" or "Activate" to change status
- Use "..." menu for additional options:
  - Edit User (placeholder)
  - Reset Password
  - View Activity (placeholder)
  - Delete User

### 4. **Logout**
- Click "Logout" button in the header
- Confirm logout action

## Customization

### Colors
Edit `admin-portal.css` to change the color scheme:
```css
/* Primary color (red) */
.e74c3c

/* Secondary colors */
#f39c12 (orange)
#95a5a6 (grey)
```

### Roles
Modify the role options in `admin-portal.html`:
```html
<option value="admin">Admin</option>
<option value="site-manager">Site Manager</option>
<option value="viewer">Viewer</option>
```

### Database Schema
The database includes these tables:
- `users` - Main user data
- `admin_users` - Admin authentication

## Security Considerations

### Production Deployment
1. **Change default passwords**
2. **Use HTTPS**
3. **Implement proper session management**
4. **Add rate limiting**
5. **Use environment variables for sensitive data**
6. **Regular security updates**

### Database Security
- Use prepared statements (already implemented)
- Implement proper user permissions
- Regular backups
- Monitor for SQL injection attempts

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check database credentials in `api/config/database.php`
   - Ensure MySQL service is running
   - Verify database exists

2. **Permission Denied**
   - Check file permissions (755 for directories, 644 for files)
   - Ensure web server can access project files

3. **API Calls Failing**
   - Check browser console for errors
   - Verify API endpoints are accessible
   - Check PHP error logs

4. **Styling Issues**
   - Ensure CSS file is loading
   - Check for JavaScript errors
   - Verify Font Awesome CDN is accessible

## Development

### Adding New Features
1. Create new API endpoint in `api/` directory
2. Add JavaScript functionality in `admin-portal.js`
3. Update HTML structure if needed
4. Test thoroughly

### Code Style
- Use consistent indentation
- Follow PHP PSR standards
- Comment complex logic
- Use meaningful variable names

## License

This project is for educational purposes. Feel free to modify and use as needed.

## Support

For issues or questions:
1. Check the troubleshooting section
2. Review browser console for errors
3. Check PHP error logs
4. Verify database connectivity

---

**Note:** This is a demonstration project. For production use, implement additional security measures and proper error handling.
