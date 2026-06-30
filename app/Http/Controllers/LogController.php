<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class LogController extends Controller
{
    /**
     * Show current logged-in user's own login activity page
     */
    public function myLoginActivity()
    {
        return view('logs.my-login-activity');
    }

    /**
     * Return only current logged-in user's latest 10 login logs
     */
    public function myLoginActivityData()
    {
        $path = storage_path('logs/audit.log');

        if (!File::exists($path)) {
            return response()->json([]);
        }

        $currentUserId = Auth::id();
        $currentUserEmail = Auth::user()->email;

        $logs = [];

        /*
         * Read file safely.
         * FILE_IGNORE_NEW_LINES removes line breaks.
         * FILE_SKIP_EMPTY_LINES removes empty lines.
         */
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        // Reverse because latest logs are usually at bottom
        $lines = array_reverse($lines);

        foreach ($lines as $line) {
            // Only USER_LOGIN logs
            if (!str_contains($line, 'USER_LOGIN')) {
                continue;
            }

            $jsonStart = strpos($line, '{');

            if ($jsonStart === false) {
                continue;
            }

            $jsonString = substr($line, $jsonStart);
            $data = json_decode($jsonString, true);

            if (!is_array($data)) {
                continue;
            }

            /*
             * Security filter:
             * Show only logs of currently logged-in user.
             * We check user_id first, email second as fallback.
             */
            $logUserId = $data['user_id'] ?? null;
            $logEmail = $data['email'] ?? null;

            if ((string) $logUserId !== (string) $currentUserId && $logEmail !== $currentUserEmail) {
                continue;
            }

            $logs[] = [
                'user_id' => $data['user_id'] ?? '',
                'email' => $data['email'] ?? '',
                'ip' => $data['ip'] ?? '',
                'city' => $data['city'] ?? 'Unknown',
                'country' => $data['country'] ?? 'Unknown',
                'port' => $data['port'] ?? '',
                'browser' => $data['browser'] ?? '',
                'time' => $data['time'] ?? '',
            ];

            // Only latest 10
            if (count($logs) >= 10) {
                break;
            }
        }

        return response()->json($logs);
    }

    /**
     * Optional: Admin old log page if you still want all logs only for admin
     */
    public function index()
    {
        $files = File::files(storage_path('logs'));
        return view('logs.logs', compact('files'));
    }

    /**
     * Optional: Admin all logs data
     */
    public function getLogs(Request $request)
    {
        $file = $request->file ?? 'audit.log';

        // Security: prevent path traversal
        $file = basename($file);

        $path = storage_path('logs/' . $file);

        if (!File::exists($path)) {
            return response()->json([]);
        }

        $lines = array_reverse(array_slice(file($path), -100));

        return response()->json($lines);
    }
}