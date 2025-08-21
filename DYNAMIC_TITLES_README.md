# Dynamic Page Titles System

This system automatically generates appropriate page titles and meta descriptions for each page based on the current route.

## How It Works

### 1. TitleHelper Class (`app/Helpers/TitleHelper.php`)
- Contains methods `getPageTitle()` and `getPageDescription()`
- Maps route names to appropriate titles and descriptions
- Handles special cases like blog details pages

### 2. AppServiceProvider Integration
- Automatically shares `$pageTitle` and `$pageDescription` variables with all views
- Uses view composers to inject these variables globally

### 3. Layout File Updates (`resources/views/layouts/app.blade.php`)
- Uses dynamic variables for title and meta tags
- Falls back to default values if variables are not set

## Page Titles by Route

| Route | Title |
|-------|-------|
| `/` (home) | "Your Trusted Partner for Indian IT Excellence \| Prince IT Solution" |
| `/about` | "About Us - Leading IT Solutions Company \| Prince IT Solution" |
| `/web/web-development` | "Web Development Services - Custom Website Solutions \| Prince IT Solution" |
| `/web/agile-method` | "Agile Development Methodology - Web Solutions \| Prince IT Solution" |
| `/web/case-study` | "Case Studies - Web Development Success Stories \| Prince IT Solution" |
| `/app/case-study` | "Mobile App Case Studies - Success Stories \| Prince IT Solution" |
| `/app/agile-method` | "Agile Mobile App Development Methodology \| Prince IT Solution" |
| `/app/mobile-app` | "Mobile App Development Services \| Prince IT Solution" |
| `/services/uiux-design` | "UI/UX Design Services - User Experience Design \| Prince IT Solution" |
| `/services/support-maintenance` | "IT Support & Maintenance Services \| Prince IT Solution" |
| `/testing-services` | "QA Testing Services - Quality Assurance \| Prince IT Solution" |
| `/digital-marketing` | "Digital Marketing Services - Online Marketing Solutions \| Prince IT Solution" |
| `/cloud-devops` | "Cloud & DevOps Services - Cloud Solutions \| Prince IT Solution" |
| `/blogs` | "Blog - Latest IT Insights & News \| Prince IT Solution" |
| `/blog/{slug}` | "{Blog Title} \| Prince IT Solution" |
| `/contact` | "Contact Us - Get in Touch \| Prince IT Solution" |
| `/404` | "Page Not Found - 404 Error \| Prince IT Solution" |

## Special Features

### Blog Details Pages
- Automatically uses the blog post title as the page title
- Uses blog excerpt or first 160 characters of content as meta description
- Handled both in TitleHelper and BlogController

### Admin Pages
- All admin pages include "Admin Dashboard" in their titles
- Separate titles for different admin sections (blogs, create, edit, trash)

### SEO Optimization
- All titles are optimized for search engines
- Include relevant keywords for each service
- Maintain consistent branding with "Prince IT Solution"

## Adding New Pages

To add a new page with a custom title:

1. Add the route name and title to the `$titles` array in `TitleHelper::getPageTitle()`
2. Add the route name and description to the `$descriptions` array in `TitleHelper::getPageDescription()`
3. The system will automatically use the new title for that route

## Testing

Run the unit tests to verify titles are working correctly:
```bash
php artisan test tests/Unit/TitleHelperTest.php
```

## Benefits

- **SEO Friendly**: Each page has a unique, descriptive title
- **User Experience**: Clear page titles help users understand the content
- **Maintainable**: Centralized title management
- **Automatic**: No need to manually set titles in each view
- **Consistent**: Maintains brand consistency across all pages
