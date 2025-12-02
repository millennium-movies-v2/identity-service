<?php

namespace App\DTO;

class UpdateProfileDTO
{
    public function __construct(
        public readonly string $forename,
        public readonly string $surname,
        public readonly string $email,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            forename: $data['forename'],
            surname: $data['surname'],
            email: $data['email'],
        );
    }
}
