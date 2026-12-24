<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rejects any uploaded file that is not an allowed image, PDF or CSV.
 *
 * Controllers save uploads under their original name inside the web root
 * (public/upload, public/uploads), so a .php file - or a name such as
 * "shell.php.jpg" that Apache's AddHandler would still execute - must never
 * get through. This checks every file in every request, whichever controller
 * handles it.
 */
class ValidateUploadedFiles
{
    // Allowed extension => MIME types detected from the file contents.
    protected const ALLOWED = [
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png'  => ['image/png'],
        'gif'  => ['image/gif'],
        'webp' => ['image/webp'],
        'avif' => ['image/avif', 'image/heif', 'application/octet-stream'],
        'pdf'  => ['application/pdf'],
        'csv'  => ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel'],
    ];

    // Executable / server-config fragments anywhere in the filename.
    protected const DANGEROUS_NAME = '/\.(php\d*|phtml|phar|pht|phps|shtml|cgi|pl|py|asp|aspx|jsp|sh|exe|htaccess|htpasswd|ini|svg|html?|js)(\.|$)/i';

    public function handle(Request $request, Closure $next): Response
    {
        foreach ($this->flatten($request->allFiles()) as $file) {
            if ($error = $this->check($file)) {
                $message = 'Upload rejected: ' . $error . ' Allowed types: ' . implode(', ', array_keys(self::ALLOWED)) . '.';

                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['success' => false, 'message' => $message], 422);
                }
                return redirect()->back()->withInput($request->except(array_keys($request->allFiles())))->withErrors($message);
            }
        }

        return $next($request);
    }

    protected function check(UploadedFile $file): ?string
    {
        if (!$file->isValid()) {
            return null; // let the controller's own handling deal with failed uploads
        }

        $name = $file->getClientOriginalName();
        $ext = strtolower($file->getClientOriginalExtension());

        if ($name === '' || str_starts_with($name, '.') || preg_match(self::DANGEROUS_NAME, $name)) {
            return '"' . e($name) . '" is not an allowed file name.';
        }
        if (!isset(self::ALLOWED[$ext])) {
            return '".' . e($ext) . '" files are not allowed.';
        }

        $mime = strtolower((string) $file->getMimeType()); // detected from contents, not the client header
        if (!in_array($mime, self::ALLOWED[$ext], true)) {
            return '"' . e($name) . '" does not match its file type.';
        }

        return null;
    }

    /** @return UploadedFile[] */
    protected function flatten(array $files): array
    {
        $out = [];
        array_walk_recursive($files, function ($file) use (&$out) {
            if ($file instanceof UploadedFile) {
                $out[] = $file;
            }
        });
        return $out;
    }
}
