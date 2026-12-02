<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\Response;

/**
 * PHP secara bawaan hanya mengisi $_POST dan $_FILES untuk request POST.
 * Middleware ini mem-parsing multipart/form-data pada request PUT/PATCH
 * agar endpoint Retrofit @Multipart @PUT("services") dan @PUT("users/photo")
 * berjalan mulus langsung di Laravel.
 */
class ParseMultipartPut
{
    public function handle(Request $request, Closure $next): Response
    {
        $method = strtoupper($request->getMethod());
        $contentType = (string) $request->header('Content-Type', '');

        if (
            in_array($method, ['PUT', 'PATCH'], true)
            && str_contains(strtolower($contentType), 'multipart/form-data')
        ) {
            $this->parseMultipartBody($request, $contentType);
        }

        return $next($request);
    }

    private function parseMultipartBody(Request $request, string $contentType): void
    {
        if (!preg_match('/boundary=(?:"([^"]+)"|([^;\s]+))/i', $contentType, $matches)) {
            return;
        }

        $boundary = $matches[1] !== '' ? $matches[1] : $matches[2];
        $rawContent = $request->getContent();
        if ($rawContent === '') {
            return;
        }

        $delimiter = '--'.$boundary;
        $parts = explode($delimiter, $rawContent);
        $fields = [];
        $files = [];

        foreach ($parts as $part) {
            if ($part === '' || str_starts_with($part, '--')) {
                continue;
            }

            $part = ltrim($part, "\r\n");
            $sepPos = strpos($part, "\r\n\r\n");
            if ($sepPos === false) {
                continue;
            }

            $rawHeaders = substr($part, 0, $sepPos);
            $body = substr($part, $sepPos + 4);
            // Hapus trailing CRLF sebelum boundary berikutnya
            if (str_ends_with($body, "\r\n")) {
                $body = substr($body, 0, -2);
            }

            if (!preg_match('/Content-Disposition:\s*form-data;\s*(.+)/i', $rawHeaders, $dispMatch)) {
                continue;
            }

            $disposition = $dispMatch[1];
            if (!preg_match('/name="([^"]+)"/i', $disposition, $nameMatch)) {
                continue;
            }
            $fieldName = $nameMatch[1];

            if (preg_match('/filename="([^"]*)"/i', $disposition, $fileMatch) && $fileMatch[1] !== '') {
                $originalName = $fileMatch[1];
                $mimeType = 'application/octet-stream';
                if (preg_match('/Content-Type:\s*([^\r\n]+)/i', $rawHeaders, $typeMatch)) {
                    $mimeType = trim($typeMatch[1]);
                }

                $tmpFile = tempnam(sys_get_temp_dir(), 'ks_put_');
                if ($tmpFile !== false) {
                    file_put_contents($tmpFile, $body);
                    $files[$fieldName] = new UploadedFile(
                        $tmpFile,
                        $originalName,
                        $mimeType,
                        UPLOAD_ERR_OK,
                        true
                    );
                }
            } else {
                $fields[$fieldName] = trim($body);
            }
        }

        if (!empty($fields)) {
            $request->request->add($fields);
        }
        if (!empty($files)) {
            foreach ($files as $key => $uploadedFile) {
                $request->files->set($key, $uploadedFile);
            }
        }
    }
}
