<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateHttpRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ambil header Content-Length dan Transfer-Encoding
        $contentLength = $request->header('Content-Length');
        $transferEncoding = $request->header('Transfer-Encoding');
        
        // 2. Tolak jika KEDUA header ada bersamaan (mencegah HTTP Request Smuggling)
        if ($contentLength && $transferEncoding) {
            abort(400, 'Request tidak valid: Content-Length dan Transfer-Encoding tidak boleh dipakai bersamaan.');
        }
        
        // 3. Validasi Content-Length harus angka
        if ($contentLength && !is_numeric($contentLength)) {
            abort(400, 'Content-Length harus berupa angka.');
        }
        
        // 4. Validasi Transfer-Encoding hanya boleh nilai yang diizinkan
        if ($transferEncoding) {
            $allowedEncodings = ['chunked', 'gzip', 'deflate', 'compress'];
            $encoding = strtolower(trim($transferEncoding));
            
            if (!in_array($encoding, $allowedEncodings)) {
                abort(400, 'Transfer-Encoding tidak valid.');
            }
        }
        
        // 5. Tolak HTTP/1.0 (optional, tapi recommended untuk security)
        $protocol = $request->server('SERVER_PROTOCOL');
        if ($protocol === 'HTTP/1.0') {
            abort(426, 'HTTP/1.0 tidak didukung. Silakan gunakan HTTP/1.1 atau lebih tinggi.');
        }
        
        // 6. Lanjutkan request jika semua validasi lolos
        return $next($request);
    }
}