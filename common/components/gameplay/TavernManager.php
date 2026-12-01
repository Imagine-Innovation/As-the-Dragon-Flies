<?php

namespace common\components\gameplay;

use common\components\AppStatus;
use common\components\ContextManager;
use common\helpers\LevelTable;
use common\helpers\SaveHelper;
use common\models\CharacterClass;
use common\models\Player;
use common\models\Quest;
use common\models\QuestPlayer;
use common\models\Story;
use common\models\StoryClass;
use Exception;
use RuntimeException;
use Yii;
use yii\web\NotFoundHttpException;

class TavernManager extends BaseManager
{

    public ?Story $story = null;
    public ?Quest $quest = null;

    /**
     *
     * @param array<string, mixed> $config
     */
    public function __construct($config = [])
    {
        // Call the parent's constructor
        parent::__construct($config);

        if ($this->quest) {
            $this->story = $this->quest->story;
        }
    }

    /**
     *
     * @return Quest
     * @throws RuntimeException
     */
    private function getQuest(): Quest
    {
        if ($this->quest === null) {
            throw new RuntimeException('TavernManager context error: Quest is missing.');
        }
        return $this->quest;
    }

    /**
     *
     * @return Story
     * @throws RuntimeException
     */
    private function getStory(): Story
    {
        if ($this->story === null) {
            throw new RuntimeException('TavernManager context error: Story is missing.');
        }
        return $this->story;
    }

    /**
     * Returns a welcome message for a new joiner
     *
     * @param int $playerCount Number of already onboarded players
     * @return string Welcome message
     */
    public function welcomeMessage(int $playerCount): string
    {
        return match ($playerCount) {
            0 => Yii::t('app/game', 'Tavern0'),
            1 => Yii::t('app/game', 'Tavern1'),
            2 => Yii::t('app/game', 'Tavern2'),
            3 => Yii::t('app/game', 'Tavern3'),
            4 => Yii::t('app/game', 'Tavern4'),
            5 => Yii::t('app/game', 'Tavern5'),
            default => Yii::t('app/game', 'Tavern-many'),
        };
    }

    /**
     * Returns a message given the missing number of players before the quest can start
     *
     * @param ?int $playerCount Number of already onboarded players, null when quest is being created
     * @return string Missing player message
     */
    public function missingPlayers(?int $playerCount = null): string
    {
        $quest = $this->getQuest();
        $actualPlayerCount = $playerCount ?? 0;
        $storyMinPlayers = $quest->story->min_players;
        $missingCount = $storyMinPlayers - $actualPlayerCount;

        if ($missingCount > 1) {
            return Yii::t('app/game', '{missingCount} missing members', [
                        'missingCount' => $missingCount,
            ]);
        }

        if ($missingCount === 1) {
            return Yii::t('app/game', 'One more member to join');
        }
        return Yii::t('app/game', 'We can start');
    }

    /**
     * returns a message with the list of missing classes before the quest can start,
     * null if no class is required
     *
     * @return string|null Missing classes message, null if no class is required
     */
    public function missingClasses(): ?string
    {
        $missingClassIds = $this->getMissingClassIds();

        if ($missingClassIds === null) {
            return null;
        }

        $classNames = array_map(fn($class) => $class->name, CharacterClass::findAll(['id' => $missingClassIds]));
        $article = Yii::t('app', 'indefinite article');

        return match (count($classNames)) {
            0 => Yii::t('app/game', 'Every expected class is represented'),
            1 => Yii::t('app/game', 'We still need a {className}', ['className' => $classNames[0]]),
            2 => Yii::t('app/game', 'We still need a {className1} and a {className2}', [
                'className1' => $classNames[0],
                'className2' => $classNames[1],
            ]),
            default => Yii::t('app/game', 'We still need a {className1} and a {className2}', [
                'className1' => implode(", {$article} ", array_slice($classNames, 0, -1)),
                'className2' => end($classNames),
            ]),
        };
    }

    /**
     * Get the list of missing class IDs, null if no class is required
     *
     * @return array<int>|null Missing class IDs, null if no class is required
     */
    private function getMissingClassIds(): ?array
    {
        // Get the required classes
        $quest = $this->getQuest();
        $requiredClassIds = $this->getRequiredClassIds($quest->story_id);

        // If no specific class is required, consider that they are all present
        if (!$requiredClassIds) {
            return null;
        }

        // Fetch the actual player classes
        $actualPlayerClasses = $this->getActualPlayerClassIds($quest->id);

        return array_diff($requiredClassIds, $actualPlayerClasses);
    }

    /**
     * Check if a player can join a quest.
     *
     * @param Player|null $player
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    public function canPlayerJoinQuest(?Player &$player): array
    {
        if (!$player) {
            return $this->noPlayerSelectedDenyMessage();
        }

        if (!$this->isPlayerValid($player)) {
            return $this->invalidPlayerDenyMessage($player->name);
        }

        $questStatus = $this->isQuestValid();
        if ($questStatus['error']) {
            return $questStatus['denyMessage'];
        }

        $story = $this->story;
        if (!$this->isPlayerLevelValid($player)) {
            return $this->badPlayerLevelDenyMessage($player, $story);
        }

        $quest = $this->quest; // quest can be null. Don't call the getter getQuest()
        $playerCount = $quest?->getPlayers()->count();
        if ($playerCount >= ($story->max_players ?? 0)) {
            return $this->maxPlayerReachedDenyMessage($story->max_players ?? 0);
        }

        if (!$this->isPlayerClassValid($player)) {
            return $this->noMoreClassDenyMessage($player->class->name ?? '');
        }

        return $this->playerCanJoinAllowMessage($player->name ?? '');
    }

    /**
     *
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    private function noPlayerSelectedDenyMessage(): array
    {
        return [
            'error' => true,
            'denied' => true, 'reason' => Yii::t('app/game', 'No player is selected')
        ];
    }

    /**
     *
     * @param string|null $playerName
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    private function invalidPlayerDenyMessage(?string $playerName): array
    {
        return [
            'denied' => true,
            'reason' => Yii::t('app/game', '{playerName} in another quest', ['playerName' => $playerName ?? '']),
        ];
    }

    /**
     *
     * @param Player $player
     * @param Story|null $story
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    private function badPlayerLevelDenyMessage(Player $player, ?Story $story): array
    {
        return [
            'denied' => true,
            'reason' => Yii::t('app/game', '{playerName} level {levelName} not between {minLevel} and {maxLevel}', [
                'playerName' => $player->name,
                'levelName' => Yii::t('app', LevelTable::getLevelName((int) $player->level_id)),
                'minLevel' => $story->min_level ?? 1,
                'maxLevel' => $story->max_level ?? 99,
            ])
        ];
    }

    /**
     *
     * @param int $maxPlayerCount
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    private function maxPlayerReachedDenyMessage(int $maxPlayerCount): array
    {
        return [
            'denied' => true,
            'reason' => Yii::t('app/game', 'Max players {maxPlayers} reached', [
                'maxPlayers' => $maxPlayerCount,
            ]),
        ];
    }

    /**
     *
     * @param string $className
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    private function noMoreClassDenyMessage(string $className): array
    {
        return [
            'denied' => true,
            'reason' => Yii::t('app/game', 'No more {className}', [
                'className' => $className,
            ]),
        ];
    }

    /**
     *
     * @param string $playerName
     * @return array{
     *     denied: bool,
     *     reason: string
     * } Associative array with a deny status and the reason why
     */
    private function playerCanJoinAllowMessage(string $playerName): array
    {
        return [
            'denied' => false,
            'reason' => Yii::t('app/game', '{playerName} can join the quest', ['playerName' => $playerName])
        ];
    }

    /**
     * Check if a quest is valid
     *
     * @return array{error: bool, denyMessage: array{denied: bool, reason: string}}
     */
    private function isQuestValid(): array
    {
        // Check if quest exists
        if (!$this->quest) {
            return ['error' => true,
                'denyMessage' => [
                    'denied' => false,
                    'reason' => Yii::t('app/game', 'You can create a new quest')
                ]
            ];
        }

        if ($this->quest->status !== AppStatus::WAITING->value) {
            return [
                'error' => true,
                'denyMessage' => [
                    'denied' => true,
                    'reason' => Yii::t('app/game', 'Quest is not waiting'),
                ]
            ];
        }

        return ['error' => false, 'denyMessage' => ['denied' => false, 'reason' => '']];
    }

    /**
     * Check if a player is valid to join a new quest
     *
     * @param Player $player
     * @return bool
     */
    private function isPlayerValid(Player $player): bool
    {
        // Check if player is in another quest
        if ($this->quest === null) {
            if ($player->quest_id) {
                Yii::debug("*** Debug *** isPlayerValid - quest is null and player->quest_id is {$player->quest_id}");
                return false;
            }
        } elseif ($player->quest_id && $player->quest_id !== $this->quest->id) {
            Yii::debug(
                    "*** Debug *** isPlayerValid - quest is not null but player->quest_id is {$player->quest_id} <> quest->id {$this->quest->id}",
            );
            return false;
        }

        return true;
    }

    /**
     * Check is the player's level is compatible with the story requirements
     *
     * @param Player $player reference to a Player object
     * @return bool
     */
    private function isPlayerLevelValid(Player &$player): bool
    {
        $story = $this->getStory();
        return $story->min_level <= $player->level_id && $player->level_id <= $story->max_level;
    }

    /**
     * Check is the player's class is allowed and fulfills the story requirements.
     * If nothing is specified, every class can join.
     *
     * @param Player $player reference to a Player object
     * @return bool
     */
    private function isPlayerClassValid(Player &$player): bool
    {
        $quest = $this->getQuest();
        $requiredClassIds = $this->getRequiredClassIds($quest->story_id);

        // If no specific class is required, consider that they are all present
        if (count($requiredClassIds) === 0) {
            return true;
        }

        $actualPlayerClasses = $this->getActualPlayerClassIds($quest->id);

        // If player's class is required and not yet present
        if (in_array($player->class_id, $requiredClassIds) && !in_array($player->class_id, $actualPlayerClasses)) {
            return true;
        }

        // Check if we need to reserve slots for missing required classes
        $remainingSlots = $quest->story->max_players - $this->getCurrentPlayerCount();
        $missingClassesCount = count(array_diff($requiredClassIds, $actualPlayerClasses));

        return $remainingSlots > $missingClassesCount;
    }

    /**
     * Check of every required classes defined in the story
     * have onboarded in the quest
     *
     * @return bool
     */
    public function areRequiredClassesPresent(): bool
    {
        // Get the missing classes
        $missingClassIds = $this->getMissingClassIds();

        // If no specific class is required, consider that they are all present
        if ($missingClassIds === null) {
            return true;
        }
        // If every required classes is present within the selected players, return true
        return empty($missingClassIds);
    }

    /**
     * Returns an array of class IDs defined in the story used to create a quest
     *
     * @param int $storyId
     * @return array<int>
     */
    private function getRequiredClassIds(int $storyId): array
    {
        // Get the required classes
        $classes = StoryClass::find()
                ->select('class_id')
                ->where(['story_id' => $storyId])
                ->all();

        $classIds = [];

        foreach ($classes as $class) {
            $classIds[] = $class->class_id;
        }

        return $classIds;
    }

    /**
     * Returns an array of class IDs that are already present in the quest
     *
     * @param int $questId
     * @return array<int>
     */
    private function getActualPlayerClassIds(int $questId): array
    {
        // Fetch the actual player classes
        $classes = Player::find()
                ->select('class_id')
                ->where(['quest_id' => $questId])
                ->all();

        $classIds = [];

        foreach ($classes as $class) {
            $classIds[] = $class->class_id;
        }

        return $classIds;
    }

    /**
     * Returns the number of players that are actually onboarded on the quest
     *
     * @return int
     */
    private function getCurrentPlayerCount(): int
    {
        $quest = $this->getQuest();
        $playerCount = Player::find()->where(['quest_id' => $quest->id])->count();

        /** @phpstan-ignore-next-line */
        return $playerCount;
    }

    /**
     * Update the player's quest_id
     *
     * @param Player $player reference to a Player object
     * @param int|null $questId ID of the quest in which the player is engaged. Null if he leaves the quest
     * @return array{error: bool, message: string}
     */
    private function updatePlayerQuestId(Player &$player, ?int $questId = null): array
    {
        $player->quest_id = $questId;
        $successfullySaved = $player->save();
        if (!$successfullySaved) {
            return [
                'error' => true,
                'message' => 'Could not save Player : '
                . implode('\n', \yii\helpers\ArrayHelper::getColumn($player->errors, 0, false)),
            ];
        }
        ContextManager::updatePlayerContext($player->id);
        return ['error' => false, 'message' => "Player's quest_id updated to {$questId}"];
    }

    /**
     *
     * @param int $questId
     * @return int
     */
    private function getNextPlayerTurn(int $questId): int
    {
        $nextTurn = QuestPlayer::find()->where(['quest_id' => $questId])->max('player_turn');
        return is_scalar($nextTurn) ? (int) $nextTurn + 1 : 1;
    }

    /**
     * Update or Insert a new QuestPlayer entry
     *
     * @param int $questId ID of the quest
     * @param int $playerId ID of the player
     * @param int $status Status of the player in the quest
     * @param string|null $reasonWhyPlayerQuit Reason why the player left the quest, null when inserting a new entry
     * @return array{error: bool, message: string}
     */
    private function upsertQuestPlayer(
            int $questId,
            int $playerId,
            int $status,
            ?string $reasonWhyPlayerQuit = null,
    ): array
    {
        $questPlayer = QuestPlayer::findOne(['quest_id' => $questId, 'player_id' => $playerId]);

        if (!$questPlayer) {
            // If no record is previously existing, create a new entry
            $questPlayer = new QuestPlayer([
                'quest_id' => $questId,
                'player_id' => $playerId,
                'onboarded_at' => time(),
                'player_turn' => $this->getNextPlayerTurn($questId),
                'status' => $status,
            ]);
        } else {
            // If the player is re-joining after having left, assign a new turn
            if ($questPlayer->status === AppStatus::LEFT->value && $status === AppStatus::ONLINE->value) {
                $questPlayer->player_turn = $this->getNextPlayerTurn($questId);
            }
            $questPlayer->status = $status;
        }

        $questPlayer->left_at = $reasonWhyPlayerQuit ? time() : null;
        $questPlayer->reason = $reasonWhyPlayerQuit;

        $successfullySaved = $questPlayer->save();
        if ($successfullySaved) {
            return [
                'error' => false,
                'message' => 'Player successfully ' . ($reasonWhyPlayerQuit ? 'left' : 'joined') . ' on the quest',
            ];
        }
        return [
            'error' => true,
            'message' =>
            'Could not save QuestPlayer : '
            . implode("\n", \yii\helpers\ArrayHelper::getColumn($questPlayer->errors, 0, false)),
        ];
    }

    /**
     * Add a player to a quest
     *
     * @param Player|null $player reference to a Player object
     * @return array{error: bool, message: string}
     */
    public function addPlayerToQuest(?Player &$player): array
    {
        if ($player === null) {
            return ['error' => true, 'message' => 'No player is selected'];
        }

        $quest = $this->getQuest();

        if ($player->quest_id === $quest->id) {
            return ['error' => false, 'message' => 'Player is already onboarded in the quest'];
        }

        $playerUpdate = $this->updatePlayerQuestId($player, $quest->id);
        if ($playerUpdate['error']) {
            return $playerUpdate;
        }

        $result = $this->upsertQuestPlayer($quest->id, $player->id, AppStatus::ONLINE->value);
        if ($result['error']) {
            return $result;
        }

        return $result;
    }

    /**
     *
     * @param Player $player reference to a Player object
     * @param string|null $reason
     * @return array{error: bool, message: string}
     */
    public function withdrawPlayerFromQuest(Player &$player, ?string $reason = null): array
    {
        $quest = $this->getQuest();

        // Player is already onboarded on a different quest => error
        if ($player->quest_id === null || $player->quest_id !== $quest->id) {
            return [
                'error' => true,
                'message' =>
                "player {$player->name} (id {$player->id}) is not in quest={$quest->id}, player->quest_id="
                . ($player->quest_id ?? 'null'),
            ];
        }

        $playerUpdate = $this->updatePlayerQuestId($player, null);
        if ($playerUpdate['error']) {
            return $playerUpdate;
        }
        return $this->upsertQuestPlayer($quest->id, $player->id, AppStatus::LEFT->value, $reason);
    }

    /**
     *
     * @return Quest
     * @throws Exception
     */
    private function newTavern(): Quest
    {
        Yii::debug('*** Debug *** findTavern  ===>  Create a new Tavern');
        $story = $this->getStory();
        $newTavern = new Quest([
            'story_id' => $story->id,
            'initiator_id' => Yii::$app->session->get('playerId'),
            'current_chapter_id' => $story->firstChapter?->id,
            'name' => $story->name,
            'description' => $story->description,
            'image' => $story->image,
            'language' => $story->language,
            'status' => AppStatus::WAITING->value,
            'created_at' => time(),
        ]);

        SaveHelper::save($newTavern);

        return $newTavern;
    }

    /**
     *
     * @return Quest
     * @throws NotFoundHttpException
     */
    public function findTavern(): Quest
    {
        // Serialize concurrent tavern lookups with a pessimistic lock on the
        // story row: without it, two players joining at the same time both
        // miss the (not yet committed) waiting tavern and each create their
        // own, splitting the group into two separate taverns.
        $story = $this->getStory();
        $foundTavern = $story->getDb()->transaction(function () use ($story): ?Quest {
            $story->getDb()
                    ->createCommand('SELECT id FROM story WHERE id = :id FOR UPDATE', [':id' => $story->id])
                    ->queryScalar();

            $foundTavern = $story->tavern;

            // Create the tavern INSIDE the transaction: releasing the story
            // row lock before the insert would let a concurrent join miss
            // the (not yet visible) waiting tavern and create a second one,
            // splitting the party in two.
            if ($foundTavern === null) {
                $foundTavern = $this->newTavern();
            }

            return $foundTavern;
        });

        $questId = Yii::$app->session->get('questId');

        if ($questId && (!$foundTavern || $foundTavern->id !== $questId)) {
            throw new NotFoundHttpException("Tavern is not the current quest for story {$this->story?->name}");
        }

        // Update the current context
        $this->quest = $foundTavern;
        return $foundTavern;
    }

    /**
     *
     * @param int $playerId
     * @return array{canStart: bool, msg: string}
     */
    public function questCanStart(int $playerId): array
    {
        $quest = $this->getQuest();
        Yii::debug(
                "*** debug *** - questCanStart - questId={$quest->id}, initiatorId={$quest->initiator_id}, playerId={$playerId}",
        );
        if ($playerId !== $quest->initiator_id) {
            return ['canStart' => false, 'msg' => Yii::t('app/game', 'You are not the quest initiator')];
        }

        if ($quest->status !== AppStatus::WAITING->value) {
            return ['canStart' => false, 'msg' => Yii::t('app/game', '{questName} not in waiting state', ['questName' => $quest->name])];
        }

        $playersCount = $this->getCurrentPlayerCount();
        $story = $this->getStory();

        if ($playersCount < $story->min_players) {
            return [
                'canStart' => false,
                'msg' => Yii::t('app/game', '{minPlayers} to start, current count is {currentCount}', [
                    'minPlayers' => $story->min_players,
                    'currentCount' => $playersCount,
                ]),
            ];
        }

        if (!$this->areRequiredClassesPresent()) {
            return ['canStart' => false, 'msg' => Yii::t('app/game', 'Missing required player classes')];
        }

        return ['canStart' => true, 'msg' => Yii::t('app/game', 'Quest can start'), 'questName' => $quest->name, 'questId' => $quest->id];
    }
}
