<?php
/**
 * Safe image uploads. Files land in  uploads/<folder>/  under a random name;
 * only that file name is stored in the database.
 */
final class Uploads
{
    const MAX_BYTES = 5242880; // 5 MB

    /** detected image type => safe extension (the user supplied name is never trusted) */
    private static $types = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];

    /**
     * @param array  $file   one entry of $_FILES
     * @param string $folder avatars | posts | stories
     * @return string|null   stored file name, or null if the upload is missing/invalid
     */
    public static function saveImage($file, $folder)
    {
        if (!in_array($folder, ['avatars', 'posts', 'stories'], true)) {
            return null;
        }
        if (!is_array($file) || !isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        if ($file['size'] > self::MAX_BYTES || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false || !isset(self::$types[$info[2]])) {
            return null;
        }

        $dir = APP_ROOT . '/uploads/' . $folder;
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
            return null;
        }

        $name = bin2hex(random_bytes(8)) . '.' . self::$types[$info[2]];
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            return null;
        }
        return $name;
    }

    /** True if the form field contained an upload attempt at all. */
    public static function wasSent($file)
    {
        return is_array($file) && isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE;
    }
}
