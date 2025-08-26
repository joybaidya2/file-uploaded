<?php
 
function uploadFile($fileInputName, $uploadDir = "uploads/", $allowedTypes = [], $maxSizeMB = 5)
{
    // Check if file was uploaded without errors
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
        return ["success" => false, "message" => "No file uploaded or an error occurred."];
    }
 
    $file = $_FILES[$fileInputName];
    $fileName = basename($file['name']);
    $fileSize = $file['size'];
    $fileTmpPath = $file['tmp_name'];
    $fileType = mime_content_type($fileTmpPath);
 
    // Check file size
    if ($fileSize > ($maxSizeMB * 1024 * 1024)) {
        return ["success" => false, "message" => "File exceeds maximum size of {$maxSizeMB} MB."];
    }
 
    // Check file type if restriction is given
    if (!empty($allowedTypes) && !in_array($fileType, $allowedTypes)) {
        return ["success" => false, "message" => "Invalid file type: {$fileType}."];
    }
 
    // Ensure upload directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
 
    // Create a unique file name to prevent overwriting
    $newFileName = uniqid("", true) . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $fileName);
    $destination = $uploadDir . $newFileName;
 
    // Move file from temp location to upload directory
    if (move_uploaded_file($fileTmpPath, $destination)) {
        return ["success" => true, "message" => "File uploaded successfully.", "filePath" => $destination,"filename"=>$newFileName];
    } else {
        return ["success" => false, "message" => "Failed to move uploaded file."];
    }
}
 
// Example usage
$result = uploadFile("profile_picture", "images/", ["image/jpeg", "image/png", "application/pdf"], 10);
 
if ($result["success"]) {
    // echo '<img src="images/'.$result["filename"].'"/>"';
} else {
    echo "Error: " . $result["message"];
}
