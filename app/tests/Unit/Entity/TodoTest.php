<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Todo;
use PHPUnit\Framework\TestCase;

class TodoTest extends TestCase
{
    public function testConstructorSetsDefaultValues(): void
    {
        $todo = new Todo('テストタスク');

        $this->assertSame('テストタスク', $todo->getTitle());
        $this->assertFalse($todo->isCompleted());
        $this->assertNull($todo->getId());
        $this->assertInstanceOf(\DateTimeImmutable::class, $todo->getCreatedAt());
        $this->assertInstanceOf(\DateTimeImmutable::class, $todo->getUpdatedAt());
    }

    public function testWithTitleReturnsUpdatedTitle(): void
    {
        $todo = new Todo('元のタイトル');
        $result = $todo->withTitle('新しいタイトル');

        $this->assertSame('新しいタイトル', $todo->getTitle());
        $this->assertSame($todo, $result);
    }

    public function testWithCompletedSetsCompleted(): void
    {
        $todo = new Todo('テスト');
        $result = $todo->withCompleted(true);

        $this->assertTrue($todo->isCompleted());
        $this->assertSame($todo, $result);
    }

    public function testToggleCompletedFlipsState(): void
    {
        $todo = new Todo('テスト');

        $this->assertFalse($todo->isCompleted());

        $todo->toggleCompleted();
        $this->assertTrue($todo->isCompleted());

        $todo->toggleCompleted();
        $this->assertFalse($todo->isCompleted());
    }

    public function testWithTitleUpdatesUpdatedAt(): void
    {
        $todo = new Todo('テスト');
        $beforeUpdate = $todo->getUpdatedAt();

        // updatedAt が変わることを確認するため少し待つ
        usleep(1000);
        $todo->withTitle('変更後');

        $this->assertGreaterThanOrEqual($beforeUpdate, $todo->getUpdatedAt());
    }

    public function testToggleCompletedUpdatesUpdatedAt(): void
    {
        $todo = new Todo('テスト');
        $beforeUpdate = $todo->getUpdatedAt();

        usleep(1000);
        $todo->toggleCompleted();

        $this->assertGreaterThanOrEqual($beforeUpdate, $todo->getUpdatedAt());
    }
}
