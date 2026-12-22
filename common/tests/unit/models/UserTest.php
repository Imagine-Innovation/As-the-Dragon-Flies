<?php

declare(strict_types=1);

namespace common\tests\unit\models;

use Codeception\Test\Unit;
use common\models\Quest;
use common\models\User;

class UserTest extends Unit
{
    private const UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';

    public function testNewUserGetsUuidV7(): void
    {
        $user = new User();

        $user->beforeValidate();
        $secondUser = new User();
        $secondUser->beforeValidate();

        $this->assertMatchesRegularExpression(self::UUID_PATTERN, $user->uuid);
        $this->assertMatchesRegularExpression(self::UUID_PATTERN, $secondUser->uuid);
        $this->assertNotSame($user->uuid, $secondUser->uuid);
    }

    public function testExistingUserKeepsUuid(): void
    {
        $uuid = '017daf89-1b50-7090-ba6e-f4825ec5be24';
        $user = new User();
        $user->uuid = $uuid;
        $user->setIsNewRecord(false);

        $user->beforeValidate();

        $this->assertSame($uuid, $user->uuid);
    }

    public function testNewQuestGetsUuidV7(): void
    {
        $quest = new Quest();

        $quest->beforeValidate();
        $secondQuest = new Quest();
        $secondQuest->beforeValidate();

        $this->assertMatchesRegularExpression(self::UUID_PATTERN, $quest->uuid);
        $this->assertMatchesRegularExpression(self::UUID_PATTERN, $secondQuest->uuid);
        $this->assertNotSame($quest->uuid, $secondQuest->uuid);
    }

    public function testExistingQuestKeepsUuid(): void
    {
        $uuid = '01a24c44-bd18-786b-a8a4-ea9b0a461bcc';
        $quest = new Quest();
        $quest->uuid = $uuid;
        $quest->setIsNewRecord(false);

        $quest->beforeValidate();

        $this->assertSame($uuid, $quest->uuid);
    }
}
