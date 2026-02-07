<?php

//PHP will no longer silently convert values to match a function's type hints.
//Instead, it will throw a TypeError if the wrong type is passed.
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

//Brings in access to Email class
require __DIR__ . '/../src/Email.php';

//EmailTest derives from TestCase
final class EmailTest extends TestCase
{
    //Test that a valid email creates a valid Email object : void return type
    public function testCanBeCreatedFromvalidEmailAddress(): void
    {
        $this->assertInstanceOf(
            Email::class,
            Email::fromString('user@example.com')
        );
    }

    //An invalid email throws an exception
    //Directly tests behavior of ensureIsValidEmail()
    public function testCannotBeCreatedFromInvalidEmailAddress(): void
    {
        $this->expectException (InvalidArgumentException::class);
        Email::fromString('invalid');
    }

    //The email object can be used like a string
    //PHP calls __toString() when an object is used in a string context, or when a loose comparison (==) forces type juggling.
    //This test uses assertEequals(), which uses loose comparison, so the object gets converted to a string.
    public function testCanBeUsedAsString(): void
    {
        $this->assertEquals(
            'user@example.com',
            Email::fromString('user@example.com')
        );
    }
}