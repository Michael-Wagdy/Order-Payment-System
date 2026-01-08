<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, $request) {

            // Check if this 404 was actually a missing Model
            if ($e->getPrevious() instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                // Get the class name of the model that was not found
                $modelClass = $e->getPrevious()->getModel();

                // Map the model class to a friendly name
                $friendlyNames = [
                    \App\Models\Order::class => 'Order',
                    \App\Models\User::class  => 'Customer',
                    \App\Models\Product::class => 'Product',
                ];

                $resource = $friendlyNames[$modelClass] ?? 'Resource';

                return response()->json([
                    'success' => false,
                    'message' => "{$resource} not found.",
                    'error_code' => 'RESOURCE_NOT_FOUND'
                ], 404);
            }

            // Standard 404 for routes that don't exist
            return response()->json([
                'success' => false,
                'message' => 'Route not found.'
            ], 404);
        });
    })->create();
