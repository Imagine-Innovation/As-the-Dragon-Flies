<?php

declare(strict_types=1);

namespace common\tests\unit\helpers;

use common\helpers\AjaxHelper;
use yii\web\Request;

class AjaxHelperTest extends \Codeception\Test\Unit
{

    /**
     * @var \common\tests\UnitTester
     */
    protected $tester;

    private function createRequestWithPost(array $postData): Request
    {
        $request = $this->createMock(Request::class);
        $request->method('post')->willReturnCallback(
            fn(?string $key = null, mixed $default = null) => $key === null ? $postData : ($postData[$key] ?? $default)
        );
        return $request;
    }

    private function createRequestWithGet(array $getData): Request
    {
        $request = $this->createMock(Request::class);
        $request->method('get')->willReturnCallback(
            fn(?string $key = null, mixed $default = null) => $key === null ? $getData : ($getData[$key] ?? $default)
        );
        return $request;
    }

    public function testGetPostedIntValidNumericString(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '42']);
        $this->assertSame(42, AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntValidInteger(): void
    {
        $request = $this->createRequestWithPost(['playerId' => 42]);
        $this->assertSame(42, AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntZeroAllowedWithMinZero(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '0']);
        $this->assertSame(0, AjaxHelper::getPostedInt($request, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsBelowMinimum(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '-1']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId', null, 0));
    }

    public function testGetPostedIntRejectsAboveMaximum(): void
    {
        $request = $this->createRequestWithPost(['n' => '11']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'n', 3, 1, 10));
    }

    public function testGetPostedIntAcceptsAtMaximum(): void
    {
        $request = $this->createRequestWithPost(['n' => '10']);
        $this->assertSame(10, AjaxHelper::getPostedInt($request, 'n', 3, 1, 10));
    }

    public function testGetPostedIntMissingReturnsDefault(): void
    {
        $request = $this->createRequestWithPost([]);
        $this->assertSame(3, AjaxHelper::getPostedInt($request, 'n', 3));
    }

    public function testGetPostedIntMissingReturnsNullWithoutDefault(): void
    {
        $request = $this->createRequestWithPost([]);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsNonNumericString(): void
    {
        $request = $this->createRequestWithPost(['playerId' => 'abc']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsArray(): void
    {
        $request = $this->createRequestWithPost(['playerId' => [1, 2, 3]]);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsFloatString(): void
    {
        $request = $this->createRequestWithPost(['playerId' => '3.14']);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedIntRejectsBooleans(): void
    {
        foreach ([true, false] as $value) {
            $request = $this->createRequestWithPost(['playerId' => $value]);
            $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'), 'Failed for value: ' . var_export($value, true));
        }
    }

    public function testGetPostedIntRejectsFloat(): void
    {
        $request = $this->createRequestWithPost(['playerId' => 3.0]);
        $this->assertNull(AjaxHelper::getPostedInt($request, 'playerId'));
    }

    public function testGetPostedBoolAcceptsTruthyValues(): void
    {
        foreach (['1', 1, true, 'true', 'on', 'yes'] as $value) {
            $request = $this->createRequestWithPost(['flag' => $value]);
            $this->assertTrue(AjaxHelper::getPostedBool($request, 'flag'), 'Failed for value: ' . var_export($value, true));
        }
    }

    public function testGetPostedBoolAcceptsFalsyValues(): void
    {
        foreach (['0', 0, false, 'false', 'off', 'no', ''] as $value) {
            $request = $this->createRequestWithPost(['flag' => $value]);
            $this->assertFalse(AjaxHelper::getPostedBool($request, 'flag'), 'Failed for value: ' . var_export($value, true));
        }
    }

    public function testGetPostedBoolMissingReturnsDefault(): void
    {
        $request = $this->createRequestWithPost([]);
        $this->assertTrue(AjaxHelper::getPostedBool($request, 'flag', true));
        $this->assertFalse(AjaxHelper::getPostedBool($request, 'flag', false));
    }

    public function testGetPostedBoolMissingReturnsNullWithoutDefault(): void
    {
        $request = $this->createRequestWithPost([]);
        $this->assertNull(AjaxHelper::getPostedBool($request, 'flag'));
    }

    public function testGetPostedBoolRejectsUnrecognizableString(): void
    {
        $request = $this->createRequestWithPost(['flag' => 'abc']);
        $this->assertNull(AjaxHelper::getPostedBool($request, 'flag'));
    }

    public function testGetPostedBoolRejectsNonBooleanNumber(): void
    {
        $request = $this->createRequestWithPost(['flag' => '2']);
        $this->assertNull(AjaxHelper::getPostedBool($request, 'flag'));
    }

    public function testGetPostedBoolRejectsArray(): void
    {
        $request = $this->createRequestWithPost(['flag' => [1]]);
        $this->assertNull(AjaxHelper::getPostedBool($request, 'flag'));
    }

    public function testGetQueryIntValidNumericString(): void
    {
        $request = $this->createRequestWithGet(['playerId' => '42']);
        $this->assertSame(42, AjaxHelper::getQueryInt($request, 'playerId'));
    }

    public function testGetQueryIntMissingReturnsDefault(): void
    {
        $request = $this->createRequestWithGet([]);
        $this->assertSame(3, AjaxHelper::getQueryInt($request, 'n', 3));
    }

    public function testGetQueryIntMissingReturnsNullWithoutDefault(): void
    {
        $request = $this->createRequestWithGet([]);
        $this->assertNull(AjaxHelper::getQueryInt($request, 'playerId'));
    }

    public function testGetQueryIntRejectsNonNumericString(): void
    {
        $request = $this->createRequestWithGet(['playerId' => 'abc']);
        $this->assertNull(AjaxHelper::getQueryInt($request, 'playerId'));
    }

    public function testGetQueryIntRejectsArray(): void
    {
        $request = $this->createRequestWithGet(['playerId' => [1, 2, 3]]);
        $this->assertNull(AjaxHelper::getQueryInt($request, 'playerId'));
    }

    public function testGetQueryIntRejectsBelowMinimum(): void
    {
        $request = $this->createRequestWithGet(['playerId' => '-1']);
        $this->assertNull(AjaxHelper::getQueryInt($request, 'playerId', null, 0));
    }

    public function testGetQueryIntRejectsAboveMaximum(): void
    {
        $request = $this->createRequestWithGet(['n' => '11']);
        $this->assertNull(AjaxHelper::getQueryInt($request, 'n', 3, 1, 10));
    }

    public function testGetQueryIntRejectsBooleansAndFloats(): void
    {
        foreach ([true, false, 3.0] as $value) {
            $request = $this->createRequestWithGet(['playerId' => $value]);
            $this->assertNull(AjaxHelper::getQueryInt($request, 'playerId'), 'Failed for value: ' . var_export($value, true));
        }
    }

    public function testGetQueryIntAcceptsAtMaximum(): void
    {
        $request = $this->createRequestWithGet(['n' => '10']);
        $this->assertSame(10, AjaxHelper::getQueryInt($request, 'n', 3, 1, 10));
    }

    public function testGetQueryBoolAcceptsTruthyValues(): void
    {
        foreach (['1', 1, true, 'true', 'on', 'yes'] as $value) {
            $request = $this->createRequestWithGet(['flag' => $value]);
            $this->assertTrue(AjaxHelper::getQueryBool($request, 'flag'), 'Failed for value: ' . var_export($value, true));
        }
    }

    public function testGetQueryBoolAcceptsFalsyValues(): void
    {
        foreach (['0', 0, false, 'false', 'off', 'no', ''] as $value) {
            $request = $this->createRequestWithGet(['flag' => $value]);
            $this->assertFalse(AjaxHelper::getQueryBool($request, 'flag'), 'Failed for value: ' . var_export($value, true));
        }
    }

    public function testGetQueryBoolMissingReturnsDefault(): void
    {
        $request = $this->createRequestWithGet([]);
        $this->assertTrue(AjaxHelper::getQueryBool($request, 'flag', true));
        $this->assertFalse(AjaxHelper::getQueryBool($request, 'flag', false));
    }

    public function testGetQueryBoolMissingReturnsNullWithoutDefault(): void
    {
        $request = $this->createRequestWithGet([]);
        $this->assertNull(AjaxHelper::getQueryBool($request, 'flag'));
    }

    public function testGetQueryBoolRejectsUnrecognizableString(): void
    {
        $request = $this->createRequestWithGet(['flag' => 'abc']);
        $this->assertNull(AjaxHelper::getQueryBool($request, 'flag'));
    }

    public function testGetQueryBoolRejectsArray(): void
    {
        $request = $this->createRequestWithGet(['flag' => [1]]);
        $this->assertNull(AjaxHelper::getQueryBool($request, 'flag'));
    }
}
