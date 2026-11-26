<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;

class FileHelper
{
    /**
     * Upload file ke direktori tertentu
     * 
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $path
     * @return string filename
     */
    public static function uploadFile($file, $path)
    {
        $filename = time() . '.' . $file->extension();
        $file->move(public_path($path), $filename);
        return $filename;
    }

    /**
     * Hapus file dari direktori
     * 
     * @param string $path
     * @param string $filename
     * @return bool
     */
    public static function deleteFile($path, $filename)
    {
        if ($filename && File::exists(public_path($path . $filename))) {
            return File::delete(public_path($path . $filename));
        }
        return false;
    }

    /**
     * Cek apakah file exists
     * 
     * @param string $path
     * @param string $filename
     * @return bool
     */
    public static function fileExists($path, $filename)
    {
        return File::exists(public_path($path . $filename));
    }
}
