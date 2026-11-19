<?php
// ---------- Site and database settings ----------
define('SITE_NAME', 'Student Resource Exchange Library');
 
define('DB_HOST', 'localhost');
define('DB_NAME', 'student_resource_library');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default is an empty password
 
// ---------- Upload settings ----------
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024);   // 5 MB
define('ALLOWED_EXT', ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt', 'zip', 'jpg', 'jpeg', 'png']);
 
// ---------- Drop-down lists used across the site ----------
define('SUBJECTS', [
    'Internet & Web Technology', 'Database Management Systems', 'Operating Systems',
    'Computer Networks', 'Software Engineering', 'Theory of Computation',
    'Data Structures', 'Engineering Mathematics', 'Other',
]);
define('TYPES', ['Notes', 'Question Paper', 'Book', 'Assignment', 'Lab Manual', 'Project', 'Other']);
 
// ---------- Contribution points ----------
define('POINTS_UPLOAD', 10);
define('POINTS_COMMENT', 1);
define('POINTS_FULFIL', 15);
