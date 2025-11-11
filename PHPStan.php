<?php declare(strict_types = 1);

use function PHPStan\dumpType;
use function PHPStan\Testing\assertType;

class HelloWorld
{
    public function sayHello(\DateTimeImmutable $date): void 
    {
        echo 'Hello, ' . $date->format('j. n. Y');
    }
}