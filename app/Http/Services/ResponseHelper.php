<?php

namespace App\Http\Services;

use App\Domains\Support\Services\OperationResult;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ResponseHelper
{
    public function successResponse(
        mixed $data = [],
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        $message ??= __('global.response_messages.success');

        return $this->jsonResponse(
            [
                'success' => true,
                'code' => Response::HTTP_OK,
                'message' => 'OK',
                'direct' => null,
                'data' => $data,
            ],
            Response::HTTP_OK,
            $headers
        );
    }

    public function createdResponse(
        mixed $data = [],
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            [
                'success' => true,
                'code' => Response::HTTP_CREATED,
                'message' => $message,
                'direct' => null,
                'data' => $data,
            ],
            Response::HTTP_CREATED,
            $headers
        );
    }

    public function deletedResponse(
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            [
                'message' => $message,
            ],
            Response::HTTP_NO_CONTENT,
            $headers
        );
    }

    public function failedResponse(
        ?string $message = null,
        int $statusCode = Response::HTTP_BAD_REQUEST,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            [
                'success' => false,
                'code' => Response::HTTP_BAD_REQUEST,
                'message' => $message,
                'direct' => null,
            ],
            $statusCode,
            $headers
        );
    }

    public function unprocessableResponse(
        mixed $errors = [],
        ?string $message = null,
        int $statusCode = Response::HTTP_UNPROCESSABLE_ENTITY,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            [
                'message' => $message,
                'errors' => $errors,
            ],
            $statusCode,
            $headers
        );
    }

    public function notFoundResponse(
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            ['message' => $message],
            Response::HTTP_NOT_FOUND,
            $headers
        );
    }

    public function unauthorizedResponse(
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            [
                'success' => false,
                'code' => Response::HTTP_UNAUTHORIZED,
                'message' => $message,
                'direct' => null,
            ],
            Response::HTTP_UNAUTHORIZED,
            $headers
        );
    }

    public function forbiddenResponse(
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            ['message' => $message],
            Response::HTTP_FORBIDDEN,
            $headers
        );
    }

    public function serverErrorResponse(
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            ['message' => $message],
            Response::HTTP_INTERNAL_SERVER_ERROR,
            $headers
        );
    }

    public function notAcceptAbleResponse(
        ?string $message = null,
        array $headers = []
    ): JsonResponse {
        return $this->jsonResponse(
            ['message' => $message],
            Response::HTTP_NOT_ACCEPTABLE,
            $headers
        );
    }
    private function jsonResponse(array $data, int $code = Response::HTTP_OK, $headers = []): JsonResponse
    {
        return response()->json($data, $code, $headers);
    }
}
