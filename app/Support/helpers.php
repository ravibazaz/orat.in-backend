<?php

use App\Support\MediaUrl;

if (!function_exists('media_url')) {
    /**
     * Public address of an uploaded file, given its path under public/
     * ("uploads/x.jpg", "upload/banner/y.jpg", also "public/uploads/x.jpg" or "/public/...").
     * Local disk: https://admin…/public/uploads/x.jpg (as before). S3: the bucket address, using the
     * optimized WebP copy when one exists.
     */
    function media_url(string $path = ''): string
    {
        return MediaUrl::to($path);
    }
}

if (!function_exists('media_original_url')) {
    /**
     * Like media_url(), but always the original file (JPG/PNG), never the WebP copy – for emails
     * (Outlook can't show WebP) and PDFs.
     */
    function media_original_url(string $path = ''): string
    {
        return MediaUrl::original($path);
    }
}
