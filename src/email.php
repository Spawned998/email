<?php

declare(strict_types=1);

// Final means we cannot subclass
final class Email
{
    private $email;

    //Constructor taking 1 argument (string: email)
    private function __construct(string $email)
    {
        $this->ensureIsValidEmail($email);
        $this->email = $email;
    }

    //Converts a raw string into a structured Email class object
    public static function fromString(string $email): self
    {
        return new self($email);
    }

    //Outputs desired string whenever toString() is called on the class object.
    public function __toString(): string
    {
        return $this->email;
    }

    private function ensureIsValidEmail(string $email): void
    {
        //filter_var returns the validated value OR false if it's invalid.
        //uses PHP's email validation rules
        //Essentially: "If this is not a valid email...."
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException (
                sprintf('"%s" is not a valid email address', $email)
            );
        }
    }

}