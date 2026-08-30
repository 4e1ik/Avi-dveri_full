<?php

namespace App\DTO\Api;

class GetAdminProductDTO
{
    public function __construct(
        public int $productId,
    ) {}
}
