<?php

declare(strict_types=1);

namespace frontend\tests\unit\controllers;

use common\models\Outcome;
use frontend\controllers\GameController;
use ReflectionMethod;
use yii\web\Request;

class GameControllerTest extends \Codeception\Test\Unit
{

    /**
     * @var \frontend\tests\UnitTester
     */
    protected $tester;

    /**
     * The helper under test is private: it only serves the Ajax response of
     * the controller, and its unitary detection logic is what the response
     * `hasItemOutcome` field relies on.
     *
     * @param list<Outcome> $outcomes
     * @return bool
     */
    private function hasItemOutcome(array $outcomes): bool
    {
        $method = new ReflectionMethod(GameController::class, 'hasItemOutcome');
        $method->setAccessible(true);
        $result = $method->invoke(null, $outcomes);
        $this->assertIsBool($result);
        return $result;
    }

    /**
     *
     * @param non-negative-int $itemId
     * @return Outcome
     */
    private function outcomeWithItem(int $itemId): Outcome
    {
        return new Outcome(['item_id' => $itemId]);
    }

    /**
     *
     * @return Outcome
     */
    private function outcomeWithoutItem(): Outcome
    {
        $outcome = new Outcome();
        $this->assertNull($outcome->item_id);
        return $outcome;
    }

    public function testSuccessOutcomeGrantingAnItemIsDetected(): void
    {
        $outcomes = [$this->outcomeWithItem(218)];
        $this->assertTrue($this->hasItemOutcome($outcomes));
    }

    public function testSuccessOutcomeWithoutItemIsNotDetected(): void
    {
        $outcomes = [$this->outcomeWithoutItem()];
        $this->assertFalse($this->hasItemOutcome($outcomes));
    }

    public function testSuccessOutcomeWithUnsetItemIdIsNotDetected(): void
    {
        $outcomes = [new Outcome()];
        $this->assertFalse($this->hasItemOutcome($outcomes));
    }

    public function testEmptyOutcomeListIsNotDetected(): void
    {
        $outcomes = [];
        $this->assertFalse($this->hasItemOutcome($outcomes));
    }

    public function testItemIsDetectedAmongMixedOutcomes(): void
    {
        $outcomes = [
            $this->outcomeWithoutItem(),
            $this->outcomeWithItem(218),
            $this->outcomeWithoutItem(),
            $this->outcomeWithItem(92),
        ];
        $this->assertTrue($this->hasItemOutcome($outcomes));
    }

    /**
     * Invokes the private static validateMissionIds() helper with a mocked
     * request carrying the given POST data.
     *
     * @param array<string, mixed> $postData
     * @return array{error: bool, msg: string, nextMissionId: int|null, currentMissionId: int}
     */
    private function validateMissionIds(array $postData): array
    {
        $request = $this->createMock(Request::class);
        $request->method('post')->willReturnCallback(
            fn(?string $key = null, mixed $default = null) => $key === null ? $postData : ($postData[$key] ?? $default)
        );
        $method = new ReflectionMethod(GameController::class, 'validateMissionIds');
        $method->setAccessible(true);
        $result = $method->invoke(null, $request);
        $this->assertIsArray($result);
        return $result;
    }

    public function testValidateMissionIdsTreatsEmptyStringsAsOmitted(): void
    {
        // jQuery serializes null form values as empty strings: the client
        // sends nextMissionId='' when no mission transition is pending.
        $result = $this->validateMissionIds(['nextMissionId' => '', 'missionId' => '']);
        $this->assertFalse($result['error']);
        $this->assertNull($result['nextMissionId']);
        $this->assertSame(0, $result['currentMissionId']);
    }

    public function testValidateMissionIdsAcceptsOmittedIds(): void
    {
        $result = $this->validateMissionIds([]);
        $this->assertFalse($result['error']);
        $this->assertNull($result['nextMissionId']);
        $this->assertSame(0, $result['currentMissionId']);
    }

    public function testValidateMissionIdsRejectsMalformedNextMissionId(): void
    {
        $result = $this->validateMissionIds(['nextMissionId' => 'abc']);
        $this->assertTrue($result['error']);
        $this->assertSame('Invalid next mission ID', $result['msg']);
    }

    public function testValidateMissionIdsRejectsMalformedMissionId(): void
    {
        $result = $this->validateMissionIds(['missionId' => 'abc']);
        $this->assertTrue($result['error']);
        $this->assertSame('Invalid mission ID', $result['msg']);
    }

    public function testValidateMissionIdsAcceptsValidIds(): void
    {
        $result = $this->validateMissionIds(['nextMissionId' => '5', 'missionId' => '3']);
        $this->assertFalse($result['error']);
        $this->assertSame(5, $result['nextMissionId']);
        $this->assertSame(3, $result['currentMissionId']);
    }
}
