<?php
/**
 * File Upload Utility
 * Handles secure file uploads
 */

class FileUpload {
    /**
     * Upload event flyer image
     * @param array $file $_FILES array element
     * @param int $eventId Event ID for unique naming
     * @return string|false File path on success, false on failure
     */
    public static function uploadFlyer($file, $eventId = null) {
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Validate file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
            return false;
        }

        // Validate file size
        if ($file['size'] > MAX_FILE_SIZE) {
            return false;
        }

        // Create upload directory if it doesn't exist
        $uploadDir = UPLOAD_DIR . 'flyers/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $extension = strtolower($extension);
        
        // Map mime types to extensions
        $mimeToExt = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        
        if (isset($mimeToExt[$mimeType])) {
            $extension = $mimeToExt[$mimeType];
        }

        $filename = 'flyer_' . ($eventId ? $eventId . '_' : '') . time() . '_' . uniqid() . '.' . $extension;
        $filepath = $uploadDir . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return 'flyers/' . $filename;
        }

        return false;
    }

    /**
     * Delete file
     * @param string $filepath Relative path from uploads directory
     * @return bool
     */
    public static function deleteFile($filepath) {
        if (empty($filepath)) {
            return false;
        }

        $fullPath = UPLOAD_DIR . $filepath;
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }

        return false;
    }
}
?>



