<?php

declare(strict_types=1);

use Codeception\Stub;
use Codeception\Stub\Expected;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class MockListenerTest extends TestCase
{
    /** @var list<MockObject> */
    private array $received = [];

    public function setUp(): void
    {
        require_once __DIR__ . '/_data/DummyClass.php';

        $this->received = [];
        Stub::setMockListener(function (MockObject $mock): void {
            $this->received[] = $mock;
        });
    }

    public function tearDown(): void
    {
        Stub::setMockListener(null);
    }

    public function testListenerReceivesMockWithExpectation()
    {
        $mock = Stub::make('DummyClass', ['targetMethod' => Expected::once()]);

        $this->assertSame([$mock], $this->received);
    }

    public function testListenerReceivesMockOnceForMultipleExpectations()
    {
        $mock = Stub::makeEmpty('DummyClass', [
            'targetMethod' => Expected::once(),
            'helloWorld' => Expected::never(),
        ]);

        $this->assertSame([$mock], $this->received);
    }

    public function testListenerIgnoresStubsWithoutExpectations()
    {
        Stub::make('DummyClass', [
            'helloWorld' => 'hello',
            'goodByeWorld' => fn(): string => 'bye',
            'getCheckMe' => Stub::consecutive(1, 2),
            'checkMe' => 'property',
        ]);
        Stub::makeEmpty('DummyClass');

        $this->assertSame([], $this->received);
    }

    public function testListenerIgnoresMocksRegisteredWithTestCase()
    {
        $mock = Stub::make('DummyClass', ['targetMethod' => Expected::once()], $this);
        $mock->targetMethod();

        $this->assertSame([], $this->received);
    }

    public function testListenerReceivesMockWhenExpectationIsAddedByUpdate()
    {
        $mock = Stub::makeEmpty('DummyClass', ['helloWorld' => 'hello']);
        $this->assertSame([], $this->received);

        Stub::update($mock, ['targetMethod' => Expected::once()]);

        $this->assertSame([$mock], $this->received);
    }

    public function testListenerReceivesCopyOfMockRegisteredWithTestCase()
    {
        $mock = Stub::makeEmpty('DummyClass', ['helloWorld' => 'hello'], $this);

        $copy = Stub::copy($mock, ['targetMethod' => Expected::once()]);

        $this->assertNotSame($mock, $copy);
        $this->assertSame([$copy], $this->received);
    }

    public function testReceivedMockFailsVerificationWhenExpectationIsNotMet()
    {
        Stub::make('DummyClass', ['targetMethod' => Expected::once()]);
        $this->assertCount(1, $this->received);

        $this->expectException(ExpectationFailedException::class);
        $this->received[0]->__phpunit_verify();
    }

    public function testRemovedListenerIsNotCalled()
    {
        Stub::setMockListener(null);

        Stub::make('DummyClass', ['targetMethod' => Expected::once()]);

        $this->assertSame([], $this->received);
    }
}
