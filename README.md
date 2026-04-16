# Synergy Business Solutions Website

A modern, professional business website with a complete admin panel for managing inquiries and content.

## 🎯 Features

### Main Website
- **Responsive Design**: Fully responsive across desktop, tablet, and mobile devices
- **Modern UI/UX**: Clean, professional design with smooth animations and transitions
- **Hero Section**: Eye-catching landing page with call-to-action buttons
- **About Us**: Company background and statistics
- **Mission & Vision**: Clearly presented company values
- **Services Section**: Showcase of business services with interactive cards
- **Products Section**: Product display with pricing and features
- **Testimonials**: Client reviews and success stories
- **FAQ Section**: Interactive accordion-style FAQ
- **Quote Form**: Comprehensive form for customers to request quotes
- **Contact Section**: Contact information and contact form
- **Smooth Navigation**: Sticky navbar with smooth scrolling
- **Scroll Animations**: Elements animate as they enter the viewport

### Admin Panel
- **Secure Login**: Admin authentication system
- **Dashboard**: Overview of all inquiries and statistics
- **Quote Management**: View and manage quote requests
- **Contact Management**: Handle contact form submissions
- **Data Persistence**: All data stored in browser's localStorage
- **Responsive Design**: Works on all devices

## 📁 Project Structure

```
Synergy/
├── index.html              # Main website page
├── admin-login.html        # Admin login page
├── admin-dashboard.php     # Admin dashboard
├── css/
│   └── style.css          # All styling and animations
├── js/
│   └── script.js          # JavaScript functionality
└── images/                # Image assets folder
```

## 🚀 Getting Started

### 1. Open the Website
Simply open `index.html` in your web browser to view the website.

### 2. Access Admin Panel
1. Navigate to the admin login page:
   - Click "Admin" in the navigation bar, or
   - Visit `admin-login.html` directly, or
   - Click "Admin" in the footer

2. Login credentials:
   - **Username**: `admin`
   - **Password**: `admin123`

3. After successful login, you'll be redirected to the admin dashboard

### 3. Test the Forms
1. Fill out the "Get a Quote" form on the main website
2. Submit the form
3. Login to admin panel to see the submitted quote request
4. You can view details, and manage the inquiries

## 💡 How It Works

### Data Storage
- All form submissions (quotes and contacts) are stored in the browser's **localStorage**
- Data persists even after closing the browser
- Admin can view, manage, and delete submissions

### Admin Session
- Admin sessions are managed using localStorage/sessionStorage
- "Remember Me" option stores session for 24 hours
- Sessions expire automatically for security

### Form Validation
- Client-side validation for all form fields
- Email format validation
- Required field checks
- User-friendly error messages

## 🎨 Customization

### Colors
Edit the CSS variables in `css/style.css`:

```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #10b981;
    --accent-color: #f59e0b;
    /* ... more colors */
}
```

### Content
- Edit `index.html` to change website content
- Modify text, headings, and descriptions
- Update contact information

### Services & Products
- Add/remove service cards in the Services section
- Customize product cards with your offerings
- Update pricing and features

## 📱 Responsive Breakpoints

- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px

## 🔒 Security Notes

**Important for Production:**

1. **Backend Integration**: This demo uses localStorage for data storage. For production:
   - Implement a proper backend (Node.js, PHP, Python, etc.)
   - Use a database (MySQL, MongoDB, PostgreSQL)
   - Implement server-side validation

2. **Admin Authentication**:
   - Replace simple username/password check with secure authentication
   - Use JWT tokens or session-based authentication
   - Hash passwords (bcrypt, argon2)
   - Implement password recovery

3. **Form Security**:
   - Add CSRF protection
   - Implement rate limiting
   - Use CAPTCHA for spam prevention
   - Sanitize all user inputs

4. **HTTPS**: Always use HTTPS in production

## 🌟 Key Sections

### Homepage Sections
1. **Hero/Landing** - First impression with CTA
2. **About Us** - Company story and statistics
3. **Mission & Vision** - Company values
4. **Services** - 6 service offerings
5. **Products** - 4 featured products
6. **Testimonials** - Client reviews
7. **FAQ** - Common questions
8. **CTA Banner** - Call-to-action
9. **Get a Quote** - Quote request form
10. **Contact** - Contact details and form
11. **Footer** - Links and information

### Admin Dashboard Features
- **Statistics Cards** - Overview of all data
- **Quote Requests Table** - Manage quotes
- **Contact Messages Table** - Handle inquiries
- **View Details Modal** - Detailed view of submissions
- **Delete Functionality** - Remove old entries
- **Auto-refresh** - Data updates every 30 seconds

## 🎯 Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Opera

## 📄 License

This project is free to use for personal and commercial purposes.

## 🤝 Support

For questions or support, contact the development team.

---

**Built with ❤️ for Synergy Business Solutions**
