# 🌴 Palm HR Consultancy - Official Website

<p align="center">
  <img src="public/logo.png" width="300" alt="Palm HR Logo">
</p>

<p align="center">
  <strong>"If you want to grow your business, grow your people."</strong>
</p>

## 🎯 About This Project

A world-class, modern website for Palm Human Resources Consultancy - a wholly citizen-owned corporate consultancy and training firm established in 2008. This website showcases the company's HR services with a beautiful UI/UX design inspired by the logo's professional color palette.

### ✨ Key Features

- 🎨 **Modern Design**: Beautiful UI with smooth animations and transitions
- 📱 **Fully Responsive**: Perfect on mobile, tablet, and desktop
- ⚡ **Fast Performance**: Optimized assets (JS: 41KB, CSS: 7.6KB gzipped)
- 🎭 **Interactive**: Scroll animations, counters, parallax effects
- 🎯 **Conversion Focused**: Clear CTAs and contact forms
- ♿ **Accessible**: WCAG compliant, semantic HTML

## 🚀 Quick Start

### Prerequisites
- PHP 8.1 or higher
- Composer
- Node.js & NPM

### Installation

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Build assets
npm run build

# Start the server
php artisan serve
```

Visit: `http://localhost:8000`

### Development Mode (Hot Reload)

```bash
# Terminal 1: Start Laravel
php artisan serve

# Terminal 2: Start Vite dev server
npm run dev
```

## 📄 Pages

- **Home** (`/`) - Hero, services overview, about, contact form
- **Services** (`/services`) - Detailed service descriptions
- **About** (`/about`) - Company story, vision, mission, values
- **404** - Custom error page

## 🎨 Design System

### Colors (Extracted from Logo)
- **Palm Green** (#2F5233) - Primary brand color
- **Palm Cream** (#E8DCC4) - Warm backgrounds
- **Palm Orange** (#E8966A) - Accent and CTAs

### Animations
- Smooth fade-ins and slide effects
- Animated counters on scroll
- Parallax floating elements
- Card hover effects
- Mobile-friendly interactions

## 🛠️ Tech Stack

- **Framework**: Laravel 11
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS v3
- **JavaScript**: Vanilla JS (no dependencies)
- **Build Tool**: Vite
- **Fonts**: Inter (via bunny.net)

## 📚 Documentation

- **[WEBSITE_README.md](WEBSITE_README.md)** - Comprehensive feature documentation
- **[IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md)** - Quick implementation guide

## 🎯 Services Offered

1. **Human Resources Consultancy**
   - HR Policy Development
   - Organizational Structure Design
   - Workforce Planning
   - Compliance & Legal Advisory

2. **Human Resources Advisory**
   - Change Management
   - Employee Relations
   - Performance Management
   - Best Practices Implementation

3. **Career Development Advisory**
   - Personalized Career Coaching
   - Skills Assessment
   - Career Path Planning
   - Succession Planning

4. **Talent Development**
   - Leadership Development
   - Team Building Programs
   - Skills Training Workshops
   - Continuous Learning Programs

## 📞 Contact Information

- **Address**: 121A Harare Drive Marlborough, Harare, Zimbabwe
- **Phone**: 077 245 1144
- **Email**: info@palmhrconsultancy.co.zw
- **Website**: palmhrconsultancy.co.zw

## 🎊 Website Features

### Interactive Elements
- ✅ Smart navigation (auto-hide on scroll)
- ✅ Animated statistics counters
- ✅ Contact form with validation
- ✅ Smooth scroll to sections
- ✅ Mobile hamburger menu
- ✅ Notification system
- ✅ Easter egg (Konami code!)

### Reusable Components
- ✅ Testimonials component (`<x-testimonials />`)
- ✅ Custom 404 error page
- ✅ Responsive navigation
- ✅ Contact form

## 🔧 Customization

### Update Content
Edit the Blade files in `resources/views/`:
- `welcome.blade.php` - Homepage
- `services.blade.php` - Services page
- `about.blade.php` - About page

### Change Colors
Edit `tailwind.config.js` and rebuild:
```bash
npm run build
```

### Add JavaScript Features
Edit `resources/js/app.js` and rebuild:
```bash
npm run build
```

## 📦 Build for Production

```bash
# Build optimized assets
npm run build

# Clear Laravel cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🎓 Project Structure

```
palmHr/
├── resources/
│   ├── views/           # Blade templates
│   ├── css/             # Custom CSS
│   └── js/              # Interactive features
├── public/
│   ├── build/           # Compiled assets
│   └── logo.png         # Brand logo
├── routes/
│   └── web.php          # Route definitions
└── tailwind.config.js   # Custom design system
```

## 🌟 Highlights

- **Modern UI/UX**: Designed like a professional UI expert created it
- **Logo-Inspired**: Color scheme extracted from the company logo
- **HR-Focused**: Content and design tailored for HR consultancy
- **Interactive**: Engaging animations and micro-interactions
- **Professional**: Establishes credibility and trust
- **Conversion-Optimized**: Clear CTAs and contact points

## 🚀 Future Enhancements

Potential additions:
- 📝 Blog section for HR insights
- 📅 Online booking system
- 💬 Live chat widget
- 🌐 Multi-language support
- 📊 Client portal
- 🎥 Video testimonials
- 📱 Progressive Web App

## 📄 License

This project is built on Laravel, which is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

<p align="center">
  Built with ❤️ for Palm Human Resources Consultancy<br>
  <strong>Empowering Businesses with Strategic Consultation</strong>
</p>
