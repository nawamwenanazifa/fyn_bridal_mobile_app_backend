<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SettingsController extends Controller
{
    /**
     * Show settings page
     */
    public function index()
    {
        // Get environment variables
        $env = [
            'APP_NAME' => env('APP_NAME'),
            'APP_ENV' => env('APP_ENV'),
            'APP_DEBUG' => env('APP_DEBUG'),
            'APP_URL' => env('APP_URL'),
        ];

        // Get storage info
        $storage = [
            'total' => $this->formatBytes(disk_total_space(storage_path())),
            'free' => $this->formatBytes(disk_free_space(storage_path())),
            'used' => $this->formatBytes(disk_total_space(storage_path()) - disk_free_space(storage_path())),
        ];

        // Get cache info
        $cache = [
            'config' => File::exists(storage_path('framework/cache/config.php')),
            'route' => File::exists(storage_path('framework/cache/routes-v7.php')),
            'view' => count(File::files(storage_path('framework/views'))),
        ];

        return view('admin.settings.index', compact('env', 'storage', 'cache'));
    }

    /**
     * Update general settings
     */
    public function updateGeneral(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'app_url' => 'required|url',
        ]);

        $this->updateEnvironmentFile([
            'APP_NAME' => '"' . $request->app_name . '"',
            'APP_URL' => $request->app_url,
            'APP_DEBUG' => $request->has('app_debug') ? 'true' : 'false',
        ]);

        return back()->with('success', 'General settings updated successfully.');
    }

    /**
     * Clear application cache
     */
    public function clearCache(Request $request)
    {
        $type = $request->type;

        switch ($type) {
            case 'config':
                Artisan::call('config:clear');
                $message = 'Configuration cache cleared.';
                break;
            case 'route':
                Artisan::call('route:clear');
                $message = 'Route cache cleared.';
                break;
            case 'view':
                Artisan::call('view:clear');
                $message = 'View cache cleared.';
                break;
            case 'all':
                Artisan::call('optimize:clear');
                $message = 'All caches cleared.';
                break;
            default:
                return back()->with('error', 'Invalid cache type.');
        }

        return back()->with('success', $message);
    }

    /**
     * Update environment file
     */
    private function updateEnvironmentFile($data)
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);

        foreach ($data as $key => $value) {
            $str = preg_replace("/^{$key}=.*/m", "{$key}={$value}", $str);
        }

        file_put_contents($envFile, $str);
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}