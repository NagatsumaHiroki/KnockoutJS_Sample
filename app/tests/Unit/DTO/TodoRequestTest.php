<?php

namespace App\Tests\Unit\DTO;

use App\DTO\TodoRequest;
use PHPUnit\Framework\TestCase;

class TodoRequestTest extends TestCase
{
    public function testFromArrayCreatesRequest(): void
    {
        $request = TodoRequest::fromArray(['title' => 'テストタスク']);

        $this->assertSame('テストタスク', $request->title);
    }

    public function testFromArrayWithMissingTitleUsesEmptyString(): void
    {
        $request = TodoRequest::fromArray([]);

        $this->assertSame('', $request->title);
    }
}
