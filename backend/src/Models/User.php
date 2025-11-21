<?php

namespace App\Models;

class User
{
    public ?int $id = null;
    public string $firstName;
    public string $lastName;
    public string $email;
    public string $password;
    public ?string $phone = null;
    public ?string $imageProfile = null;

    public function __construct(
        string $firstName,
        string $lastName,
        string $email,
        string $password,
        ?string $phone = null,
        ?string $imageProfile = null
    ) {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
        $this->imageProfile = $imageProfile;
    }
}
