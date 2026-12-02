<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

        /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function render($request, Throwable $e)
    {
        // Handle 503 Service Unavailable
        if ($this->isHttpException($e) && $e->getStatusCode() === 503) {
            return $this->render503Error($request, $e);
        }

        return parent::render($request, $e);
    }

    /**
     * Render custom 503 error page
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Illuminate\Http\Response
     */
    protected function render503Error($request, Throwable $e)
    {
        // Log the 503 error
        Log::warning('503 Service Unavailable', [
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => Carbon::now()->toDateTimeString()
        ]);

        // Check if it's an API request
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Service temporarily unavailable. Please try again later.',
                'error' => 'Service Unavailable',
                'status_code' => 503,
                'retry_after' => config('app.503_retry_after', 30)
            ], 503);
        }

        // Get maintenance mode data if available
        $maintenanceData = $this->getMaintenanceModeData();

        // Prepare view data
        $data = [
            'retry_after' => $maintenanceData['retry_after'] ?? config('app.503_retry_after', 30),
            'maintenance_message' => $maintenanceData['message'] ?? null,
            'expected_resolution' => $maintenanceData['expected_resolution'] ?? 'Within 30 minutes',
            'support_email' => config('app.support_email', 'support@example.com'),
            'app_name' => config('app.name', 'Application'),
            'maintenance_started_at' => $maintenanceData['started_at'] ?? null,
            'social_links' => config('app.social_links', [
                'facebook' => '#',
                'twitter' => '#',
                'instagram' => '#',
                'linkedin' => '#'
            ])
        ];

        // Return custom 503 view
        return response()->view('errors.503', $data, 503);
    }

    /**
     * Get maintenance mode data from cache or config
     *
     * @return array
     */
    protected function getMaintenanceModeData()
    {
        $data = [];

        // Check if Laravel's built-in maintenance mode is active
        if (app()->isDownForMaintenance()) {
            $maintenancePayload = $this->getMaintenancePayload();
            if ($maintenancePayload) {
                $data['retry_after'] = $maintenancePayload['retryAfter'] ?? 30;
                $data['message'] = $maintenancePayload['message'] ?? null;
                $data['started_at'] = $maintenancePayload['time'] ?? null;
            }
        }

        return $data;
    }

    /**
     * Get maintenance mode payload from storage
     *
     * @return array|null
     */
    protected function getMaintenancePayload()
    {
        $maintenancePath = storage_path('framework/down');
        
        if (file_exists($maintenancePath)) {
            $payload = json_decode(file_get_contents($maintenancePath), true);
            return $payload;
        }
        
        return null;
    }

    /**
     * Report or log an exception.
     *
     * @param  \Throwable  $e
     * @return void
     */
    public function report(Throwable $e)
    {
        // Send 503 alerts to monitoring service
        if ($this->isHttpException($e) && $e->getStatusCode() === 503) {
            $this->send503Alert($e);
        }

        parent::report($e);
    }

    /**
     * Send alert for 503 errors
     *
     * @param  \Throwable  $e
     * @return void
     */
    protected function send503Alert($e)
    {
        // Send to monitoring service (Slack, Discord, etc.)
        if (config('services.503_alerts.enabled', false)) {
            // Example: Send to Slack webhook
            // You can implement this based on your needs
            Log::critical('503 ERROR ALERT', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'timestamp' => Carbon::now()->toDateTimeString()
            ]);
        }
    }
}
