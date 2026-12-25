<?php

declare(strict_types=1);

namespace App\Notifying\Tests\Service;

use App\Notifying\Service\NotificationService;
use PHPUnit\Framework\TestCase;

final class NotificationIntentValidationTest extends TestCase
{
    public function testBlankRecipientOrTitleIsRejectedBeforeDispatch(): void
    {
        $this->assertRejected(
            ['recipientKey' => '   ', 'title' => 'Ready', 'eventName' => 'order.placed'],
            'recipientKey is required.',
        );
        $this->assertRejected(
            ['recipientKey' => 'user-1', 'title' => '   ', 'eventName' => 'order.placed'],
            'title is required.',
        );
    }

    /** @param array<string, mixed> $payload */
    private function assertRejected(array $payload, string $message): void
    {
        $service = (new \ReflectionClass(NotificationService::class))->newInstanceWithoutConstructor();
        $intent = $service->createIntent($payload);
        $validate = new \ReflectionMethod(NotificationService::class, 'assertIntentIsValid');

        try {
            $validate->invoke(null, $intent);
            self::fail($message);
        } catch (\InvalidArgumentException $exception) {
            self::assertSame($message, $exception->getMessage());
        }
    }
}
