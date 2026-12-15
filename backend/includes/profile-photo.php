<?php
// Task E: secure profile photo upload.

require_once __DIR__ . '/users.php';

/**
 * Process a profile photo upload.
 */
function handleProfilePhotoUpload($user)
{
    $messages = [];

    if (!isset($_FILES['profile_photo'])) {
        return $messages;
    }

    $file = $_FILES['profile_photo'];

    if (!is_array($file) || !isset($file['error'])) {
        return ['Invalid upload request.'];
    }

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return $messages;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['Photo upload failed. Please try again.'];
    }

    if (
        !isset($file['tmp_name'], $file['size']) ||
        !is_uploaded_file($file['tmp_name'])
    ) {
        return ['Invalid uploaded file.'];
    }

    // Maximum size: 2 MB.
    $maxSize = 2 * 1024 * 1024;

    if ($file['size'] > $maxSize || $file['size'] <= 0) {
        return ['The photo must not exceed 2 MB.'];
    }

    // Verify that the uploaded file is a real image.
    $imageInfo = getimagesize($file['tmp_name']);

    if ($imageInfo === false) {
        return ['Please upload a valid JPEG or PNG image.'];
    }

    // Accept JPEG and PNG only.
    $allowedTypes = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG => 'png'
    ];

    $imageType = $imageInfo[2];

    if (!isset($allowedTypes[$imageType])) {
        return ['Only JPEG and PNG images are allowed.'];
    }

    $extension = $allowedTypes[$imageType];

    // Generate a random filename.
    try {
        $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    } catch (Throwable $e) {
        return ['Could not generate a secure filename.'];
    }

    // Store photos in frontend/uploads/.
    $uploadDir = dirname(__DIR__, 2) . '/frontend/uploads/';
    $destination = $uploadDir . $filename;

    if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
        return ['The upload folder is not available.'];
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['Could not save your photo. Please try again.'];
    }

    // Save only the filename in the user's record.
    $oldPhoto = $user['photo'] ?? '';

    if (!updateUser($user['id'], ['photo' => $filename])) {
        unlink($destination);
        return ['Could not update your profile. Please try again.'];
    }

    // Delete the previous photo after successfully saving the new one.
    if (
        $oldPhoto !== '' &&
        basename($oldPhoto) === $oldPhoto &&
        in_array(
            strtolower(pathinfo($oldPhoto, PATHINFO_EXTENSION)),
            ['jpg', 'jpeg', 'png'],
            true
        )
    ) {
        $oldPath = $uploadDir . $oldPhoto;

        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }

    return ['Your profile photo was updated successfully.'];
}
