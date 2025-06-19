<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Handler extends ExceptionHandler
{
    protected $dontReport = [
        // Add the exception types that you do not want to report
    ];

    public function render($request, Exception $exception)
    {
        // Handle specific exceptions
        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
            return response()->view('errors.404', [], Response::HTTP_NOT_FOUND);
        }

        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException) {
            return response()->view('errors.401', [], Response::HTTP_UNAUTHORIZED);
        }

        if ($exception instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
            return response()->view('errors.403', [], Response::HTTP_FORBIDDEN);
        }

        // Redirect to main page for all other exceptions
        return redirect()->route('home'); // Ensure you have a named route 'home' for the main page
    }
}