<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Response;
class ResponseMacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        Response::macro('success', function ($data) {
            return Response::json([
                'errors'      => false,
                'data'        => $data,
                'status_code' => 200,
            ]);
        });
        Response::macro('warning', function ($message, $status = 204 ) {
            return Response::json([
                'errors'      => false,
                'data'        => $message,
                'status_code' => $status,
            ]);
        });
        Response::macro('error', function ($message, $status = 400) {
            return Response::json([
                'errors'      => true,
                'data'        => $message,
                'status_code' => $status,
            ], $status);
        });

        Response::macro('exception', function ($message, $status = 400) {
            return Response::json([
                'message'     => $status . ' error',
                'errors'      => [
                    'message' => [$message],
                ],
                'status_code' => $status,
            ], $status);
        });

        Response::macro('notFound', function ($message, $status = 404) {
            return Response::json([
                'message'     => $status . ' error',
                'data'        => $message,
                'status_code' => $status,
            ], $status);
        });

        Response::macro('validationError', function ($errors) {
            return Response::json([
                'status_code' => 422,
                'errors'      => $errors,
                'message'     => 'Invalid data given',
            ], 422);
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
