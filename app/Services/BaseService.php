<?php

namespace App\Services;

abstract class BaseService
{
    protected function successResponse(string $message, array $data = []): array
    {
        return array_merge(["success" => true, "message" => $message], $data);
    }

    protected function errorResponse(string $message, array $data = []): array
    {
        return array_merge(["success" => false, "message" => $message], $data);
    }
}