# TopCorner Cuts - Football Highlight Video Website

Professional football highlight video service website built with PHP, HTML, CSS, and vanilla JavaScript.

## Tech Stack

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **No frameworks** - Pure, lightweight code
- **Optimized for**: Shared hosting (Hostinger)

## Project Structure

```
/topcornercuts
├── assets/
│   ├── css/
│   │   └── style.css          # Main stylesheet (mobile-first)
│   ├── js/
│   │   └── main.js            # Main JavaScript file
│   ├── images/
│   │   ├── logo.svg           # Main logo
│   │   ├── logo-white.svg     # White logo for dark backgrounds
│   │   └── portfolio/         # Portfolio images
│   └── fonts/                 # Custom fonts (if any)
├── includes/
│   ├── config.php             # Site configuration
│   ├── header.php             # Header component
│   └── footer.php             # Footer component
├── pages/
│   ├── about.php              # About page
│   ├── services.php           # Services page
│   ├── pricing.php            # Pricing page
│   ├── portfolio.php          # Portfolio with filtering
│   ├── contact.php            # Contact form
│   ├── faq.php                # FAQ with accordion
│   ├── 404.php                # Error page
│   └── locations/             # City landing pages
│       ├── mumbai.php
│       ├── delhi.php
│       └── city-template.php  # Template for new cities
├── index.php                  # Home page
├── .htaccess                  # Apache configuration
├── robots.txt                 # Search engine instructions
├── sitemap.xml                # XML sitemap
└── README.md                  # This file
```

## Features

- **Responsive Design**: Mobile-first CSS approach
- **Fast Loading**: Optimized assets, lazy loading
- **SEO Optimized**: Schema markup, meta tags, clean URLs
- **Accessible**: ARIA labels, skip links, keyboard navigation
- **Portfolio Filtering**: JavaScript-based filter by position
- **FAQ Accordion**: Smooth expand/collapse
- **Contact Form**: PHP form handling with validation
- **WhatsApp Integration**: Floating chat button
- **City Landing Pages**: SEO-optimized local pages

## Installation

1. Upload all files to your web hosting root directory
2. Ensure PHP 7.4+ is available
3. Update `includes/config.php` with your details:
   - Site URL
   - Contact information
   - Social media links
   - Pricing
4. Add your images to `assets/images/`
5. Test all pages and forms

## Image Requirements

Add the following images to `assets/images/`:

- `og-image.jpg` (1200x630px) - Social sharing image
- `video-thumbnail.jpg` (1920x1080px) - Hero video thumbnail
- `hero-pattern.svg` - Background pattern (optional)
- `favicon-32x32.png`, `favicon-16x16.png` - Favicons
- `apple-touch-icon.png` (180x180px) - iOS icon
- `testimonial-1.jpg` through `testimonial-6.jpg` (200x200px)
- `team-1.jpg`, `team-2.jpg`, `team-3.jpg` (400x400px)
- `service-*.jpg` - Service section images
- `about-*.jpg` - About page images
- `portfolio/` folder with portfolio thumbnails

## Configuration

Edit `includes/config.php` to customize:

```php
define('SITE_NAME', 'TopCorner Cuts');
define('SITE_URL', 'https://yourdomain.com');
define('SITE_EMAIL', 'your@email.com');
define('SITE_PHONE', '+91 XXXXX XXXXX');
define('SITE_WHATSAPP', '91XXXXXXXXXX');

// Pricing
define('PRICE_STARTER', 2999);
define('PRICE_PRO', 5999);
define('PRICE_ELITE', 9999);
```

## Adding New City Pages

1. Copy `pages/locations/city-template.php`
2. Rename to `cityname.php`
3. Update variables:
   - `$city_name`
   - `$city_slug`
   - `$state_name`
   - `$local_clubs`
   - `$local_players_helped`
4. Customize content as needed
5. Add to sitemap.xml
6. Update footer links

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Android)

## Performance Tips

- Compress images before uploading
- Enable GZIP compression (.htaccess already configured)
- Use CDN for static assets in production
- Minify CSS/JS for production

## License

All rights reserved. This code is proprietary to TopCorner Cuts.

## Support

For questions, contact: hello@topcornercuts.com
