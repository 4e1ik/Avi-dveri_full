<?php

namespace App\DTO\Api;

class GetAdminProductsDTO
{
    public function __construct(
        public string   $category,
        public ?string  $type,
    ) {}
}
