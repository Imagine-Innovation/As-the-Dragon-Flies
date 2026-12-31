<?php

declare(strict_types=1);

namespace frontend\tests\unit\controllers;

use frontend\controllers\PlayerBuilderController;
use ReflectionMethod;
use Yii;
use yii\web\Request;

class PlayerBuilderControllerTest extends \Codeception\Test\Unit
{

    /**
     * @var \frontend\tests\UnitTester
     */
    protected $tester;

    private function createControllerWithPost(array $postData): PlayerBuilderController
    {
        $reflection = new \ReflectionClass(PlayerBuilderController::class);
        $controller = $reflection->newInstanceWithoutConstructor();

        $request = $this->createMock(Request::class);
        $request->method('post')->willReturnCallback(
            fn($key = null, $default = null) => $key === null ? $postData : ($postData[$key] ?? $default)
        );

        $controller->request = $request;
        return $controller;
    }

    private function callGetPostedInt(PlayerBuilderController $controller, string $key, ?int $default = null, ?int $min = null, ?int $max = null): ?int
    {
        $method = new ReflectionMethod(PlayerBuilderController::class, 'getPostedInt');
        $method->setAccessible(true);
        return $method->invoke($controller, $key, $default, $min, $max);
    }

    public function testGetPostedIntValidNumericString(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '42']);
        $this->assertSame(42, $this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntValidInteger(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => 42]);
        $this->assertSame(42, $this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntZeroAllowedWithMinZero(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '0']);
        $this->assertSame(0, $this->callGetPostedInt($controller, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsBelowMinimum(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '-1']);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsAboveMaximum(): void
    {
        $controller = $this->createControllerWithPost(['n' => '11']);
        $this->assertNull($this->callGetPostedInt($controller, 'n', 3, 1, 10));
    }

    public function testGetPostedIntAcceptsAtMaximum(): void
    {
        $controller = $this->createControllerWithPost(['n' => '10']);
        $this->assertSame(10, $this->callGetPostedInt($controller, 'n', 3, 1, 10));
    }

    public function testGetPostedIntMissingReturnsDefault(): void
    {
        $controller = $this->createControllerWithPost([]);
        $this->assertSame(3, $this->callGetPostedInt($controller, 'n', 3));
    }

    public function testGetPostedIntMissingReturnsNullWithoutDefault(): void
    {
        $controller = $this->createControllerWithPost([]);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntRejectsNonNumericString(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => 'abc']);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntRejectsArray(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => [1, 2, 3]]);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }

    public function testGetPostedIntRejectsFloatString(): void
    {
        $controller = $this->createControllerWithPost(['playerId' => '3.14']);
        $this->assertNull($this->callGetPostedInt($controller, 'playerId'));
    }
}
