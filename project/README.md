# Technical Textiles Support - PHP Application

A comprehensive PHP and MySQL web application for AI-powered fashion consultation with advanced face analysis capabilities.

## 🚀 Features

### Core Functionality
- **Face Analysis**: Camera-based facial analysis for personalized recommendations
- **Color Recommendations**: Intelligent color palette suggestions based on skin tone
- **Design Suggestions**: Curated design recommendations with filtering capabilities
- **Style Profile**: Personal style management and consultation history
- **Textile Library**: Comprehensive database of fabrics and materials
- **Consultation Dashboard**: Professional consultation management system
- **About Page**: Company information and service details

### Technical Features
- **PHP Backend**: Complete server-side logic with MySQL database integration
- **Auto Database Setup**: Automatic database and table creation on first run
- **Responsive Design**: Mobile-first approach with elegant desktop layouts
- **Real-time Camera**: JavaScript-powered camera interface for face analysis
- **Interactive UI**: Smooth animations and micro-interactions
- **Professional Styling**: Fashion industry-focused design aesthetic

## 📁 Project Structure

```
php-app/
├── config/
│   └── database.php              # Database configuration and auto-setup
├── includes/
│   ├── init.php                  # Application initialization
│   ├── header.php                # Navigation header
│   └── footer.php                # Site footer
├── assets/
│   ├── css/
│   │   └── style.css            # Main stylesheet
│   └── js/
│       ├── main.js              # Core JavaScript functionality
│       ├── camera.js            # Camera and face analysis
│       ├── colors.js            # Color recommendations
│       ├── designs.js           # Design filtering and selection
│       ├── dashboard.js         # Dashboard functionality
│       ├── library.js           # Textile library
│       └── profile.js           # Profile management
├── index.php                     # Home page
├── face-analysis.php             # Face analysis with camera
├── color-recommendations.php     # Color palette suggestions
├── design-suggestions.php        # Design pattern recommendations
├── style-profile.php             # User profile management
├── textile-library.php           # Fabric and materials database
├── consultation-dashboard.php    # Professional dashboard
└── about.php                     # Company information
```

## 🛠️ Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser with camera support

### Setup Instructions

1. **Download/Clone the Application**
   ```bash
   # Copy all files from php-app/ to your web server directory
   cp -r php-app/* /var/www/html/technical-textiles/
   ```

2. **Configure Database Connection**
   Edit `config/database.php` to match your MySQL settings:
   ```php
   private $host = 'localhost';        # Your MySQL host
   private $db_name = 'technical_textiles_db'; # Database name (will be auto-created)
   private $username = 'root';         # Your MySQL username
   private $password = '';             # Your MySQL password
   ```

3. **Set File Permissions**
   ```bash
   chmod -R 755 /var/www/html/technical-textiles/
   ```

4. **Access the Application**
   Open your browser and navigate to:
   ```
   http://your-domain.com/technical-textiles/
   ```
   
   The application will automatically:
   - Create the database if it doesn't exist
   - Create all required tables
   - Insert sample data for demonstration

## 🗄️ Database Schema

The application automatically creates the following tables:

### Core Tables
- **users**: User profiles and preferences
- **face_analyses**: Face analysis results and recommendations
- **consultations**: Consultation sessions and status tracking
- **textiles**: Fabric and material database
- **design_patterns**: Design templates and patterns
- **color_recommendations**: Color palette data
- **user_preferences**: Individual user styling preferences

### Auto-Generated Sample Data
- Default user profile for testing
- Sample textile entries (Cotton, Silk, Wool, Synthetic, Blends)
- Design patterns (Floral, Geometric, Abstract, Tribal)
- Sample consultation records for dashboard demonstration

## 🎯 Usage Guide

### For End Users
1. **Home Page**: Overview of services and quick access to features
2. **Face Analysis**: Use your camera to analyze facial features and skin tone
3. **Color Recommendations**: Browse personalized color palettes (Warm, Cool, Neutral)
4. **Design Suggestions**: Filter and explore design patterns by style and occasion
5. **Style Profile**: Manage personal information and view analysis history
6. **Textile Library**: Browse comprehensive fabric database with detailed properties

### For Fashion Professionals
1. **Consultation Dashboard**: Manage client consultations and track analytics
2. **Client Management**: View consultation history and status updates
3. **Professional Tools**: Access to complete textile library and design database
4. **Analytics**: Track consultation performance and client satisfaction

## 🔧 Customization

### Adding New Textiles
Modify the `insertDefaultData()` function in `config/database.php` or add directly through the database.

### Customizing Colors
Update color palettes in `color-recommendations.php` or add to the database.

### Design Patterns
Add new design patterns through the database or modify the sample data in the initialization script.

## 🔒 Security Features

- **SQL Injection Protection**: All database queries use prepared statements
- **XSS Prevention**: All user inputs are properly escaped
- **Session Management**: Secure session handling for user data
- **Input Validation**: Server-side and client-side form validation

## 🌐 Browser Compatibility

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+
- Mobile browsers with camera support

## 📱 Mobile Support

The application is fully responsive and optimized for:
- Mobile phones (320px and up)
- Tablets (768px and up)
- Desktop computers (1024px and up)

## 🎨 Design Features

- **Color Scheme**: Professional fashion industry colors (#1E293B, #F59E0B, etc.)
- **Typography**: Modern, readable fonts with proper hierarchy
- **Animations**: Smooth transitions and micro-interactions
- **Responsive Layout**: Adapts to all screen sizes
- **Accessibility**: Proper contrast ratios and semantic HTML

## 🚀 Performance

- **Optimized Database**: Proper indexing and efficient queries
- **Minified Assets**: Compressed CSS and JavaScript
- **Image Optimization**: Efficient image handling and loading
- **Caching**: Strategic caching for better performance

## 🔄 Updates & Maintenance

- **Database Schema**: Automatic updates on version changes
- **Sample Data**: Refreshes if tables are empty
- **Error Handling**: Comprehensive error logging and user feedback
- **Backup Friendly**: Easy database backup and restore procedures

## 📞 Support

For technical support or questions:
- Email: support@technicaltextiles.com
- Documentation: Check README.md for detailed instructions
- Issues: Report any bugs or feature requests

## 📄 License

This project is proprietary software. All rights reserved.

---

**Note**: This application is designed to run in a standard PHP/MySQL environment. The database setup is completely automated - simply configure your database connection and the application will handle the rest!