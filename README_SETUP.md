# VTA LINK PRINTING SERVICES - Laravel Application

## Project Overview
This Laravel application has been created from your HTML/CSS/JS project with a unified login system and role-based access control.

## Database Configuration
- Database: MySQL (XAMPP)
- Database Name: `vtalink`
- Connection configured in `.env` file

## Default Login Credentials

### Admin Account
- Email: `admin@vtalink.com`
- Password: `password`
- Role: admin

### Test User Account
- Email: `user@vtalink.com`
- Password: `password`
- Role: user

## Key Features

### 1. Unified Login System
- Both admins and users login through the same page
- Role-based redirection after login
- Breeze authentication scaffolding

### 2. Role Management
- Admins can change user roles in Settings
- Go to Admin Dashboard → Settings → Change user role dropdown
- Only admins can access admin routes

### 3. Admin Features
- **Dashboard**: View order statistics
- **Orders**: Manage all customer orders
- **Services**: Create, edit, delete printing services
- **Messages**: View customer messages
- **Settings**: Manage users and assign admin roles

### 4. User Features
- **Home**: Landing page with company tagline
- **Services**: Browse available printing services
- **Order Form**: Place new orders
- **Order History**: View personal order history
- **Contact**: Send messages to admin

## Project Structure

### Routes
- `/` - User homepage
- `/login` - Login page (for both users and admins)
- `/register` - Registration page
- `/admin/*` - Admin routes (requires admin role)

### Models
- `User` - Users with role field (user/admin)
- `Service` - Printing services
- `Order` - Customer orders
- `Message` - Contact messages

### Migrations
All tables created with proper relationships:
- users (with role column)
- services
- orders (linked to users and services)
- messages (linked to users)

### Controllers
**Admin Controllers:**
- DashboardController - Admin dashboard
- OrderController - Manage orders
- ServiceController - Manage services
- MessageController - View messages
- UserController - User role management

**User Controllers:**
- HomeController - Homepage
- ServiceController - View services
- OrderController - Create/view orders
- ContactController - Contact form

## How to Start

### 1. Start XAMPP
- Start Apache and MySQL services

### 2. Run the Development Server
```bash
php artisan serve
```

### 3. Access the Application
- User Site: http://localhost:8000
- Admin Login: http://localhost:8000/login (use admin@vtalink.com)

## Making a User an Admin

1. Login as admin (admin@vtalink.com)
2. Go to Settings (Admin Dashboard → Settings)
3. Find the user in the list
4. Change their role from "User" to "Admin" in the dropdown
5. The change is saved automatically

## Assets
- Admin CSS/JS: `public/css/admin/` and `public/js/admin/`
- User CSS/JS: `public/css/user/` and `public/js/user/`
- Uploaded images: `storage/app/public/`

## Next Steps to Complete

To fully integrate your original HTML design:

1. **Copy remaining CSS files** - Some inline styles from HTML need to be extracted
2. **Create additional views** for:
   - Admin orders listing page
   - Admin services management page
   - Admin messages page
   - User services page
   - User order form
   - User order history
   - Contact page
   - About page

3. **Copy remaining JavaScript** functionality from original files

4. **Add image uploads** for services and orders

5. **Customize Breeze login/register** pages to match your design

## Important Notes

- The database uses MySQL through XAMPP
- Default passwords for test accounts are set to "password"
- CSS and JS from your original project are in the public folder
- Admin middleware protects all `/admin/*` routes
- Storage link created for file uploads

## Troubleshooting

If you encounter issues:

1. **Database connection error**: 
   - Ensure XAMPP MySQL is running
   - Check `.env` database credentials

2. **Routes not working**:
   - Clear cache: `php artisan route:clear`
   - Check middleware registration

3. **CSS/JS not loading**:
   - Run: `npm run build`
   - Check file paths in blade templates
