# Elite Business School WordPress Theme

## 📋 Overview

A premium, fully responsive WordPress theme designed specifically for executive education and business schools. This theme provides a complete solution for presenting programs, managing applications, and building trust with high-level executives.

### Key Features

- ✅ **Custom Programs Post Type** with track and line taxonomies
- ✅ **Multilingual Support** (Arabic/English with RTL)
- ✅ **Brochure Download System** with lead capture
- ✅ **3 Program Tracks** with flexible organization
- ✅ **Responsive Design** optimized for all devices
- ✅ **SEO Ready** with clean, semantic HTML5
- ✅ **Performance Optimized** with lazy loading and optimized assets
- ✅ **Professional Design** inspired by London Business School and Nexford University
- ✅ **Custom Dashboard** for managing programs and brochure requests

---

## 📦 Installation

### Option 1: Upload via WordPress Admin (Recommended)

1. Zip the entire `elite-business-school-theme` folder
2. Go to WordPress Admin → Appearance → Themes
3. Click "Add New" → "Upload Theme"
4. Choose the ZIP file and click "Install Now"
5. After installation, click "Activate"

### Option 2: FTP Upload

1. Connect to your server via FTP
2. Navigate to `/wp-content/themes/`
3. Upload the entire `elite-business-school-theme` folder
4. Go to WordPress Admin → Appearance → Themes
5. Find "Elite Business School" and click "Activate"

---

## 🚀 Initial Setup

### Step 1: Configure Permalinks

1. Go to **Settings → Permalinks**
2. Select "Post name" option
3. Click "Save Changes"

### Step 2: Create Menus

1. Go to **Appearance → Menus**
2. Create a new menu called "Primary Menu"
3. Add the following pages:
   - Home
   - Programmes
   - About Us
   - Blog
   - Contact
   - FAQs
   - Apply Now
4. Assign to "Primary Menu" location
5. Create another menu for "Footer Menu" (optional)

### Step 3: Create Pages

Create the following pages with their respective templates:

#### Home Page
- **Page Title**: Home
- **Template**: Home Page
- **Settings → Reading**: Set this as your homepage

#### Programmes Page
- **Page Title**: Programmes
- **URL**: `/programmes`
- Note: This page will automatically display programs using the archive template

#### About Us Page
- **Page Title**: About Us
- **Template**: About Page

#### Contact Page
- **Page Title**: Contact
- **Template**: Contact Page

#### FAQs Page
- **Page Title**: FAQs
- **Template**: FAQs Page

#### Apply Now Page
- **Page Title**: Apply Now
- **Template**: Apply Page

#### Blog Page
- **Page Title**: Blog
- **Settings → Reading**: Set this as your posts page

---

## 📚 Managing Programs

### Creating Program Tracks

1. Go to **Programs → Program Tracks**
2. Create the following tracks:
   - **Track 1**: Executive Programs
   - **Track 2**: Microcredentials
   - **Track 3**: Corporate Training Journey

### Creating Program Lines (for Track 1)

1. Go to **Programs → Program Lines**
2. Create lines such as:
   - Line A: Strategic Leadership
   - Line B: Financial Excellence
   - Line C: Innovation & Digital
   - Line D: Operations Management

### Adding a New Program

1. Go to **Programs → Add New**
2. Fill in the following:
   - **Title**: Program name
   - **Content**: Full program description
   - **Excerpt**: Short description for cards
   - **Featured Image**: Program thumbnail (recommended: 400x300px)
   
3. **Program Details Box** (below editor):
   - **Duration**: e.g., "6 months", "12 weeks"
   - **Format**: Online / In-Person / Hybrid
   - **Price**: e.g., "$12,500"
   - **Start Date**: Next program start date
   - **Key Outcomes**: One per line (will display as bullet points)
   - **Brochure PDF URL**: Upload PDF to Media Library and paste URL

4. **Assign Taxonomy**:
   - Select appropriate **Program Track**
   - If Track 1, also select **Program Line**

5. Click **Publish**

---

## 📥 Brochure Download System

### How It Works

1. Users click "Download Brochure" button on any program
2. A modal form appears requesting:
   - Name
   - Email
   - Role
   - Company
3. Upon submission:
   - Lead data is saved to database
   - Admin receives email notification
   - User's download starts automatically

### Viewing Brochure Requests

1. Go to **Programs → Brochure Requests**
2. View all download requests with:
   - Date & time
   - Contact information
   - Program requested
3. Export data for your CRM (future enhancement)

---

## 🌍 Setting Up Multilingual Support

### Option A: TranslatePress (Recommended)

1. Install **TranslatePress** plugin:
   ```
   Plugins → Add New → Search "TranslatePress"
   ```

2. Activate the plugin

3. Go to **Settings → TranslatePress**

4. Add Arabic language:
   - Default Language: English
   - Add New Language: Arabic (العربية)

5. Configure:
   - Enable "Automatic Translation" (optional)
   - Enable "RTL support"

6. Translate Your Site:
   - Visit your site
   - Click "Translate Page" in admin bar
   - Switch to Arabic and translate content inline

### Option B: WPML

1. Purchase and install WPML plugin
2. Follow WPML setup wizard
3. Add Arabic as translation language
4. Enable RTL support in WPML settings
5. Translate pages, programs, and menus

---

## 🎨 Customization

### Logo & Site Identity

1. Go to **Appearance → Customize → Site Identity**
2. Upload your logo (recommended: 300x80px)
3. Set site title and tagline
4. Add site icon/favicon

### Colors

The theme uses a predefined color palette. To customize:

1. Edit `style.css`
2. Modify CSS variables in the `:root` section:
   ```css
   :root {
       --color-navy: #202b60;
       --color-powder-blue: #4c5a89;
       --color-soft-green: #b6cf7b;
       --color-evergreen: #4d7134;
       --color-beige: #f4f2dc;
   }
   ```

### Contact Information

1. Go to **Appearance → Customize → Contact Information**
2. Add:
   - Phone number
   - Email address
   - Physical address
3. These will appear in footer and contact page

### Analytics & Tracking

1. Go to **Appearance → Customize → Analytics & Tracking**
2. Add:
   - **Google Analytics ID**: GA4 measurement ID (G-XXXXXXXXXX)
   - **Google Tag Manager ID**: GTM container ID (GTM-XXXXXXX)

---

## 📝 Recommended Plugins

### Essential Plugins

1. **Yoast SEO** or **RankMath**
   - For SEO optimization
   - Meta descriptions and keywords

2. **WPForms** or **Contact Form 7**
   - Replace demo forms with functional forms
   - Handle file uploads in applications

3. **TranslatePress** or **WPML**
   - For Arabic/English translation
   - RTL language support

### Optional Plugins

4. **Smush** or **ShortPixel**
   - Image optimization
   - Faster page loads

5. **W3 Total Cache** or **WP Super Cache**
   - Page caching
   - Performance improvement

6. **Akismet**
   - Spam protection for forms

7. **UpdraftPlus**
   - Regular backups

---

## 🔧 Form Integration

### Replacing Demo Forms

The theme includes placeholder forms. For production:

#### Contact Form (page-contact.php)

Replace the HTML form with WPForms shortcode:

```php
<?php echo do_shortcode('[wpforms id="123"]'); ?>
```

#### Application Form (page-apply.php)

Use WPForms Pro or Gravity Forms for:
- File upload handling
- Email notifications
- Entry management

Example integration:
```php
<?php echo do_shortcode('[wpforms id="456"]'); ?>
```

---

## 📊 Google Maps Integration

### Adding Map to Contact Page

1. Get your Google Maps embed code:
   - Go to Google Maps
   - Search for your location
   - Click "Share" → "Embed a map"
   - Copy the iframe code

2. Edit `page-contact.php`

3. Replace the placeholder div with your iframe:
   ```html
   <iframe 
       src="YOUR_EMBED_URL" 
       width="100%" 
       height="450" 
       style="border:0; border-radius: 8px;" 
       allowfullscreen="" 
       loading="lazy">
   </iframe>
   ```

---

## 🎯 SEO Setup

### Yoast SEO Configuration

1. Install Yoast SEO plugin

2. Run configuration wizard

3. For each program:
   - Set focus keyword
   - Write meta description
   - Add schema markup (Educational Course)

4. For pages:
   - Optimize meta titles
   - Write compelling descriptions
   - Add internal links

### Schema Markup

The theme includes clean semantic HTML. Enhance with schema:

```json
{
  "@context": "https://schema.org",
  "@type": "EducationalOrganization",
  "name": "Elite Business School",
  "url": "https://your-school.edu",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+20-123-456-7890",
    "contactType": "Admissions"
  }
}
```

---

## 📱 Testing

### Cross-Browser Testing

Test your site in:
- Chrome
- Firefox
- Safari
- Edge

### Mobile Testing

Test responsiveness on:
- iPhone (various sizes)
- iPad
- Android phones
- Android tablets

### RTL Testing

1. Enable Arabic language
2. Test all pages in RTL mode
3. Check navigation alignment
4. Verify form layouts

---

## 🐛 Troubleshooting

### Programs Not Displaying

1. Check if Programs post type is registered:
   - Go to Programs menu in admin
   - If not visible, reactivate theme

2. Check permalinks:
   - Settings → Permalinks → Save Changes

### Brochure Modal Not Working

1. Check JavaScript console for errors
2. Ensure jQuery is loaded
3. Verify AJAX URL is correct:
   ```javascript
   console.log(ebsAjax.ajaxurl);
   ```

### Images Not Loading

1. Regenerate thumbnails:
   - Install "Regenerate Thumbnails" plugin
   - Run regeneration

2. Check file permissions on uploads folder

### RTL Issues

1. Ensure language plugin is active
2. Check `[dir="rtl"]` CSS rules in style.css
3. Clear browser cache

---

## 🔐 Security Best Practices

1. **Keep WordPress Updated**
   - Always use latest version

2. **Strong Passwords**
   - Use password manager
   - Enable 2FA for admin accounts

3. **Regular Backups**
   - Use UpdraftPlus or similar
   - Store offsite

4. **Security Plugin**
   - Install Wordfence or Sucuri

5. **SSL Certificate**
   - Always use HTTPS
   - Update URLs in Settings → General

---

## 📈 Performance Optimization

### Image Optimization

1. Use WebP format when possible
2. Compress before upload
3. Use lazy loading (built-in)
4. Recommended sizes:
   - Hero images: 1920x800px
   - Program cards: 400x300px
   - Thumbnails: Auto-generated

### Caching

1. Install caching plugin
2. Enable browser caching
3. Minify CSS/JS (with plugin)

### CDN (Optional)

1. Consider Cloudflare for static assets
2. Improve global load times

---

## 📞 Support & Maintenance

### Getting Help

For theme support:
- Review documentation
- Check WordPress forums
- Contact theme developer

### Regular Maintenance

**Weekly**:
- Check for spam in forms
- Review brochure requests

**Monthly**:
- Update WordPress core
- Update plugins
- Check broken links
- Review analytics

**Quarterly**:
- Full backup
- Security audit
- Performance review

---

## 📄 File Structure

```
elite-business-school-theme/
│
├── style.css                  # Main stylesheet with theme metadata
├── functions.php              # Theme functions and custom post types
├── header.php                 # Site header template
├── footer.php                 # Site footer template
├── index.php                  # Default template
├── page.php                   # Generic page template
├── front-page.php             # Home page template
├── archive-program.php        # Programs archive template
├── single-program.php         # Single program template
├── page-about.php             # About page template
├── page-contact.php           # Contact page template
├── page-faqs.php              # FAQs page template
├── page-apply.php             # Application page template
│
├── assets/
│   └── js/
│       └── main.js            # Main JavaScript file
│
└── template-parts/
    └── content-program.php    # Program card template
```

---

## 🎓 Credits

**Theme Design**: Inspired by London Business School and Nexford University

**Color Palette**: Custom brand colors for MENA market

**Fonts**: System fonts for optimal performance

**Icons**: Using Unicode symbols (no external dependencies)

---

## 📋 Changelog

### Version 1.0.0 (Initial Release)
- Complete theme structure
- Custom Programs post type
- Brochure download system
- Multilingual ready (AR/EN)
- Responsive design
- SEO optimization
- Dashboard integration
- All page templates
- Interactive JavaScript

---

## 📧 Contact

For theme customization or support:
- **Website**: your-school.edu
- **Email**: support@your-school.edu

---

## ⚖️ License

This theme is licensed under the GNU General Public License v2 or later.

---

**Developed with ❤️ for Executive Education Excellence**
