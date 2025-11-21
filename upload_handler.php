<?php
// upload_handler.php

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database configuration (if storing logo info in database)
$host = 'localhost';
$dbname = 'beder_schools';
$username = 'username';
$password = 'password';

// File upload configuration
$uploadDir = 'uploads/';
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$maxFileSize = 20 * 10024 * 10024; // 2000MB

header('Content-Type: application/json');

try {
    // Create upload directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Handle different actions
    $action = $_POST['action'] ?? 'upload';
    
    if ($action === 'upload') {
        // Handle file upload
        if (!isset($_FILES['logo'])) {
            throw new Exception('No file uploaded.');
        }
        
        $file = $_FILES['logo'];
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Upload failed with error code: ' . $file['error']);
        }
        
        // Validate file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception('Invalid file type. Only JPEG, PNG, and GIF are allowed.');
        }
        
        // Validate file size
        if ($file['size'] > $maxFileSize) {
            throw new Exception('File is too large. Maximum size is 2MB.');
        }
        
        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'logo_' . time() . '.' . $extension;
        $filepath = $uploadDir . $filename;
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new Exception('Failed to save uploaded file.');
        }
        
        // Delete old logo if exists
        $oldLogo = getCurrentLogo();
        if ($oldLogo && file_exists($uploadDir . $oldLogo)) {
            unlink($uploadDir . $oldLogo);
        }
        
        // Save new logo info to database or file
        saveLogoInfo($filename);
        
        echo json_encode([
            'success' => true,
            'message' => 'Logo uploaded successfully.',
            'filename' => $filename,
            'filepath' => $filepath
        ]);
        
    } elseif ($action === 'delete') {
        // Handle logo deletion
        $currentLogo = getCurrentLogo();
        
        if ($currentLogo && file_exists($uploadDir . $currentLogo)) {
            unlink($uploadDir . $currentLogo);
            saveLogoInfo(null);
            
            echo json_encode([
                'success' => true,
                'message' => 'Logo deleted successfully.'
            ]);
        } else {
            throw new Exception('No logo to delete.');
        }
    } else {
        throw new Exception('Invalid action.');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

// Helper functions
function getCurrentLogo() {
    // In a real application, you would fetch this from a database
    // For this example, we'll use a simple file
    if (file_exists('current_logo.txt')) {
        return file_get_contents('current_logo.txt');
    }
    return null;
}

function saveLogoInfo($filename) {
    // In a real application, you would save this to a database
    // For this example, we'll use a simple file
    file_put_contents('current_logo.txt', $filename);
}
?>