<?php
// Script to create required upload directories
$directories = [
    'uploads/',
    'uploads/study_materials/',
    'uploads/profile_pictures/',
    'uploads/temp/'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "Created directory: $dir<br>";
            // Create .htaccess for security
            file_put_contents($dir . '.htaccess', "Deny from all\n");
            echo "Created .htaccess in: $dir<br>";
        } else {
            echo "Failed to create directory: $dir<br>";
        }
    } else {
        echo "Directory already exists: $dir<br>";
    }
}

echo "<br>All directories created successfully!";
?>