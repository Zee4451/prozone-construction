<?php
// Script to convert all HTML files to use PHP includes for header and footer

$files = [
    'blog-detail.php',
    'blog.php',
    'contact.php',
    'privacy-policy.php',
    'projects-detail.php',
    'projects.php',
    'sign-in.php',
    'sign-up.php',
    'terms-and-conditions.php',
    '404.php'
];

$page_titles = [
    'blog-detail.php' => 'Blog Detail - Prozone Construction',
    'blog.php' => 'Blog - Prozone Construction',
    'contact.php' => 'Contact Us - Prozone Construction',
    'privacy-policy.php' => 'Privacy Policy - Prozone Construction',
    'projects-detail.php' => 'Project Detail - Prozone Construction',
    'projects.php' => 'Projects - Prozone Construction',
    'sign-in.php' => 'Sign In - Prozone Construction',
    'sign-up.php' => 'Sign Up - Prozone Construction',
    'terms-and-conditions.php' => 'Terms and Conditions - Prozone Construction',
    '404.php' => 'Page Not Found - Prozone Construction'
];

foreach ($files as $file) {
    $file_path = "html/$file";
    
    if (file_exists($file_path)) {
        $content = file_get_contents($file_path);
        
        // Add PHP include for header
        $page_title = $page_titles[$file];
        $header_include = "<?php\n\$page_title = \"$page_title\";\ninclude '../includes/header.php';\n?>";
        $content = preg_replace('/<!doctype html>.*?<div class="page-wrapper overflow-hidden">/s', $header_include, $content);
        
        // Add PHP include for footer
        $footer_include = "<?php\ninclude '../includes/footer.php';\n?>";
        $content = preg_replace('/<\/div>\s*<footer.*?<\/html>/s', $footer_include, $content);
        
        // Save the updated file
        file_put_contents($file_path, $content);
        
        echo "Updated $file\n";
    } else {
        echo "File $file not found\n";
    }
}

echo "Conversion complete!\n";
?>