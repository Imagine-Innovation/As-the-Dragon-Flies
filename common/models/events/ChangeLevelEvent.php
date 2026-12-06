<?php

declare(strict_types=1);

namespace common\models\events;

use common\helpers\LevelHelper;
use common\models\Player;
use common\models\Quest;
use Yii;

/**
 * Event raised when a player reaches a new level: the other players are
 * notified so that they can refresh their VTT data, and the dungeon master
 * announces the change in the chat.
 */

/**
 * @phpstan-type T array{
 *     playerId: int,
 *     playerName: string,
 *     previousLevelId: int,
 *     newLevelId: int,
 *     previousLevelName: string,
 *     newLevelName: string,
 *     proficiencyBonus: int,
 *     toastHeader: string,
 *     toastMessage: array{current: string, other: string},
 *     timestamp: int
 * }
 */
class ChangeLevelEvent extends Event
{

    /** @var T|array{} $detail Additional event data */
    public $detail;

    /**
     * Constructor
     *
     * @param Player $player The player who reached the new level
     * @param Quest $quest The quest context
     * @param T|array{} $detail Additional event data
     */
    public function __construct(Player $player, Quest $quest, array $detail = [])
    {
        parent::__construct($player, $quest);
        $this->detail = $detail;
    }

    /**
     * {@inheritdoc}
     *
     * @return string
     */
    public function getType(): string
    {
        return 'change-level';
    }

    /**
     * {@inheritdoc}
     *
     * @return string
     */
    public function getTitle(): string
    {
        return 'Level up';
    }

    /**
     * {@inheritdoc}
     *
     * @return string
     */
    public function getMessage(): string
    {
        $playerName = $this->detail['playerName'] ?? $this->player->name;
        $levelName = LevelHelper::getLevelName((int) ($this->detail['newLevelId'] ?? 0), $this->language);

        $message = Yii::t('app/game', '{playerName} reached level {levelName}',
                        [
                            'playerName' => $playerName,
                            'levelName' => $levelName,
                        ],
                        $this->language
                );
        Yii::debug($message);
        return $message;
    }

    /**
     * {@inheritdoc}
     *
     * @return array<string, mixed>
     */
    public function getPayload(): array
    {
        $detail = $this->detail;
        $detail['timestamp'] = $this->timestamp;
        return [
            'detail' => $detail,
        ];
    }

    /**
     * {@inheritdoc}
     *
     * @return void
     */
    public function process(): void
    {
        Yii::debug('*** Debug *** ChangeLevelEvent - process');
        $this->createNotification();

        // The dungeon master announces the new level in the chat
        $dungeonMaster = Player::findOne(1);
        if ($dungeonMaster) {
            $message = $this->getMessage();
            $sendingMessageEvent = new SendingMessageEvent($dungeonMaster, $this->quest, $message);
            $sendingMessageEvent->process();
        }
    }
}
