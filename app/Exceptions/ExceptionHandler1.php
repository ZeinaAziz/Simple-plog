<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return function ($exceptions) {

    $makeErrorResponse = function ($message, $data = null, int $status = 400) {
        return response()->json([
            'success'  => false,
            'message'  => $message,
            'data'     => $data,
        ], $status);
    };

    $logException = function ($request, $e, $extra = []) {
        Log::warning('API Exception', array_merge([
            'exception' => get_class($e),
            'message'   => $e->getMessage(),
            'ip'        => $request->ip(),
            'user_id'   => optional($request->user())->id,
            'email'     => $request->email ?? null,
            'url'       => $request->fullUrl(),
            'time'      => now(),
        ], $extra));
    };


    $exceptions->renderable(function (\Throwable $e, $request) use ($makeErrorResponse, $logException) {

        $status  = 500;
        $data    = null;
        $message = 'Internal Server Error';

        switch (true) {
            case $e instanceof ModelNotFoundException:
                $status  = 404;
                $message = 'Resource not found';
                break;
            case $e instanceof AuthorizationException:
            case $e instanceof AccessDeniedHttpException:
                $status  = 403;
                $message = 'This action is unauthorized.';
                break;
            case $e instanceof MethodNotAllowedHttpException:
                $status  = 405;
                $message = 'Method not allowed';
                break;
            case $e instanceof ValidationException:
                $status  = 422;
                $message = 'Validation failed';
                $data    = $e->errors();
                break;
            case $e instanceof AuthenticationException:
                $status  = 401;
                $message = 'Unauthenticated';
                break;
            case $e instanceof QueryException:
                $status  = 422;
                $message = 'Database error occurred. Check your inputs or relations.';
                $data    = ['error' => $e->getMessage()];
                break;
            case $e instanceof NotFoundHttpException:
                $status  = 404;
                $message = 'Endpoint not found';
                break;
            case $e instanceof ThrottleRequestsException:
                $status  = 429;
                $message  = 'Too many requests. Please try again later.';
                break;
        }

        $logException($request, $e, ['status' => $status]);

        return $makeErrorResponse($message, $data, $status);
    });
};


/**
 *    ModelNotFoundException
 *    AuthorizationException
 *    AccessDeniedHttpException
 *    NotFoundHttpException
 *    MethodNotAllowedHttpException
 *    ValidationException
 *    AuthenticationException
 */
