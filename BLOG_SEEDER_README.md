# Blog Seeder Documentation

This document explains how to use the blog seeding functionality in your Laravel application.

## Files Created

1. **`database/factories/BlogFactory.php`** - Factory for generating fake blog data
2. **`database/seeders/BlogSeeder.php`** - Seeder with sample blog posts and factory usage
3. **`app/Console/Commands/SeedBlogs.php`** - Custom Artisan command for seeding blogs
4. **Updated `database/seeders/DatabaseSeeder.php`** - Now includes BlogSeeder

## Features

### BlogFactory Features
- Generates realistic blog data with titles, excerpts, and content
- Supports different states: `published()`, `draft()`, `recent()`
- Creates proper slugs from titles
- Generates featured images (requires uploads/blogs directory)
- Sets realistic publication dates

### BlogSeeder Features
- Creates 5 sample blog posts with real content about web development topics
- Generates 15 additional random published posts using the factory
- Creates 5 draft posts for testing
- Topics include: Web Development, Laravel, Mobile Design, APIs, Docker

## Usage

### Method 1: Run All Seeders
```bash
php artisan db:seed
```

### Method 2: Run Only Blog Seeder
```bash
php artisan db:seed --class=BlogSeeder
```

### Method 3: Use Custom Command
```bash
php artisan seed:blogs
```

### Method 4: Create Specific Number of Posts
```bash
php artisan seed:blogs --count=50
```

## Sample Blog Posts Created

1. **The Future of Web Development: Trends to Watch in 2024**
   - Author: Sarah Johnson
   - Topics: AI, PWAs, Modern Frameworks, Microservices, Cybersecurity

2. **Mastering Laravel: Best Practices for Modern Web Applications**
   - Author: Michael Chen
   - Topics: Laravel conventions, Eloquent, Validation, Service classes

3. **The Rise of Mobile-First Design: Why It Matters**
   - Author: Emily Rodriguez
   - Topics: Mobile-first design, SEO, Performance, User Experience

4. **Understanding API Development: REST vs GraphQL**
   - Author: David Kim
   - Topics: REST APIs, GraphQL, API design, Performance

5. **Getting Started with Docker: Containerization for Developers**
   - Author: Lisa Wang
   - Topics: Docker, Containerization, DevOps, Deployment

## Factory States

### Published Posts
```php
Blog::factory()->published()->create();
```

### Draft Posts
```php
Blog::factory()->draft()->create();
```

### Recent Posts (last 30 days)
```php
Blog::factory()->recent()->create();
```

### Multiple Posts
```php
Blog::factory()->count(10)->published()->create();
```

## Database Structure

The seeder works with the following blog table structure:
- `id` - Primary key
- `title` - Blog post title
- `slug` - URL-friendly slug (auto-generated from title)
- `excerpt` - Short description
- `content` - Full blog content (HTML)
- `featured_image` - Image path
- `author` - Author name
- `status` - 'published' or 'draft'
- `published_at` - Publication timestamp
- `created_at` / `updated_at` - Timestamps

## Notes

- The seeder creates realistic content about web development topics
- Featured images are generated using Faker (requires uploads/blogs directory)
- All posts have proper slugs generated from titles
- Publication dates are spread across the last year
- Mix of published and draft posts for testing different states

## Troubleshooting

If you encounter issues:

1. **Missing uploads directory**: Create `public/uploads/blogs/` directory
2. **Database errors**: Run migrations first: `php artisan migrate`
3. **Factory errors**: Ensure Blog model has proper fillable fields
4. **Permission errors**: Check write permissions for uploads directory

## Customization

To customize the seeder:

1. Edit `BlogSeeder.php` to add more sample posts
2. Modify `BlogFactory.php` to change generated data
3. Update the custom command in `SeedBlogs.php` for different behavior
4. Add more factory states for different blog types 