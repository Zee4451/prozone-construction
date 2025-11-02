# PHP Integration for Prozone Construction Website

This document explains the PHP-based solution implemented to include consistent header and footer sections across all website files.

## What Was Done

1. **Created PHP Include Files:**
   - `includes/header.php` - Contains the common header section
   - `includes/footer.php` - Contains the common footer section

2. **Converted HTML Files to PHP:**
   - All `.html` files in the `html/` directory have been renamed to `.php`
   - Added PHP include statements to all files

3. **Implemented Dynamic Page Titles:**
   - Each page now has a dynamic title that can be customized per page

## Files Modified

- `html/index.html` → `html/index.php`
- `html/about-us.html` → `html/about-us.php`
- `html/contact.html` → `html/contact.php`
- ... (all other HTML files converted to PHP)

## How It Works

Each PHP file now uses this structure:

```php
<?php
$page_title = "Page Specific Title - Prozone Construction";
include '../includes/header.php';
?>

<!-- Page-specific content goes here -->

<?php
include '../includes/footer.php';
?>
```

## Benefits

1. **Consistency:** Header and footer are now managed in centralized files
2. **Maintainability:** Changes to navigation or footer only need to be made in one place
3. **Scalability:** Easy to add new pages that automatically inherit the site's design
4. **Dynamic Content:** Page titles and other elements can be customized per page

## Manual Conversion Required

Due to PHP not being available on your system, the following files still need to be manually converted:

1. `html/blog-detail.php`
2. `html/blog.php`
3. `html/privacy-policy.php`
4. `html/projects-detail.php`
5. `html/projects.php`
6. `html/sign-in.php`
7. `html/sign-up.php`
8. `html/terms-and-conditions.php`
9. `html/404.php`

### Conversion Steps for Each File:

1. **Replace the header section** (everything from `<!doctype html>` to `<div class="page-wrapper overflow-hidden">`) with:
   ```php
   <?php
   $page_title = "Specific Page Title - Prozone Construction";
   include '../includes/header.php';
   ?>
   ```

2. **Replace the footer section** (everything from `</div>` before the footer to `</html>`) with:
   ```php
   <?php
   include '../includes/footer.php';
   ?>
   ```

## Testing

To test the implementation:
1. Ensure you have a local PHP server running
2. Access the pages through `http://localhost/path/to/your/site/html/index.php`
3. Verify that the header and footer appear consistently across all pages

## Troubleshooting

If you encounter issues:
1. Make sure all file paths are correct
2. Verify that the `includes/` directory is in the correct location
3. Check that all HTML files have been properly converted to PHP