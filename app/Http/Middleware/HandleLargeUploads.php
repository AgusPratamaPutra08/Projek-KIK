<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HandleLargeUploads
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Set unlimited time limit for large file uploads
        set_time_limit(0);
        
        // Increase memory limit
        ini_set('memory_limit', '1G');
        
        // Log large upload attempts
        if ($request->hasFile('media')) {
            $files = $request->file('media');
            $totalSize = 0;
            
            foreach ($files as $file) {
                $totalSize += $file->getSize();
            }
            
            if ($totalSize > 100 * 1024 * 1024) { // 100MB
                Log::info('Large file upload detected', [
                    'total_size' => $totalSize,
                    'size_mb' => round($totalSize / (1024 * 1024), 2),
                    'file_count' => count($files),
                    'user_agent' => $request->userAgent(),
                    'ip' => $request->ip()
                ]);
            }
        }
        
        return $next($request);
    }
} 