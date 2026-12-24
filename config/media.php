<?php

/*
 * Where uploaded images, videos and PDFs live (public/upload/*, public/uploads).
 *
 * MEDIA_DISK=s3 : files are stored in the S3 bucket (AWS_BUCKET) under the same paths
 *                 ("uploads/x.jpg", "upload/banner/y.jpg"); every media_url() points there and
 *                 new uploads are moved to S3 automatically after each request (OffloadMediaToS3).
 * MEDIA_DISK=local (default, also in tests): files stay in public/ as before.
 */
return [
    'disk' => env('MEDIA_DISK', 'local'),

    // Public base address of the bucket, e.g. https://s3.ap-south-1.amazonaws.com/archive.orat.in
    // (later CloudFront: https://archive.orat.in). No trailing slash.
    'url' => rtrim((string) env('MEDIA_URL', ''), '/'),

    // Browsers / CDNs may cache files for a year: names are unique per upload.
    'cache_control' => 'public, max-age=31536000',
];
