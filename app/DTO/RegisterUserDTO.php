<?php

namespace App\DTO;

class RegisterUserDTO
{
    public string $forename;
    public string $surname;
    public string $email;
    public string $password;

    public function __construct(array $data)
    {
        $this->forename = $data['forename'];
        $this->surname = $data['surname'];
        $this->email = $data['email'];
        $this->password = $data['password'];
    }

    public function toArray(): array
    {
        return [
            'forename' => $this->forename,
            'surname' => $this->surname,
            'email' => $this->email,
            'password' => $this->password,
        ];
    }
}
