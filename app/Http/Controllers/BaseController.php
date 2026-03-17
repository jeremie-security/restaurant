<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

abstract class BaseController extends Controller
{
    protected function success(mixed $data, string $message = 'Succès', int $code = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    protected function info(string $message = 'Succès', int $code = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
        ], $code);
    }

    protected function error(string $message = 'Erreur', mixed $errors = null, int $code = 400): \Illuminate\Http\JsonResponse
    {
        Log::error($message, ['errors' => $errors]);

        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }

    protected function autorisation(string $message = 'Accès refusé', int $code = 403): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $code);
    }
}
