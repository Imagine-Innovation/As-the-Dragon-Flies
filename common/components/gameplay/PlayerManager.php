<?php

namespace common\components\gameplay;

use common\helpers\DiceRoller;
use common\helpers\LevelHelper;
use common\helpers\LocalizeMessageHelper;
use common\models\events\EventFactory;
use common\models\Item;
use common\models\Outcome;
use common\models\Player;
use common\models\PlayerAbility;
use common\models\PlayerItem;
use common\models\Quest;
use common\models\QuestPlayer;
use common\models\Weapon;
use Yii;
use yii\helpers\ArrayHelper;

class PlayerManager extends BaseManager
{

    public const EMPTY_ABILITIES = ['STR' => [], 'DEX' => [], 'CON' => [], 'INT' => [], 'WIS' => [], 'CHA' => []];

    /**
     * Calculates ability modifier based on ability score
     *
     * @param int $abilityScore
     * @return int
     */
    public static function calcAbilityModifier(int $abilityScore): int
    {
        return $abilityScore >= 10 ? intval(floor(($abilityScore - 10) / 2)) : intval(ceil(($abilityScore - 10) / 2));
    }

    /**
     * Gathers the different ability and saving throw data into a simple associative array
     *
     * @param PlayerAbility[] $playerAbilities
     * @param int $proficiencyModifier
     * @return non-empty-array<string, array{}|array{code: string, name: string, score: int, modifier: int, savingThrow: int}>
     */
    public static function getAbilitiesAndSavingThrow(array $playerAbilities, int $proficiencyModifier): array
    {
        // set the initialization order to the common way of displaying abilities
        $abilities = self::EMPTY_ABILITIES;

        foreach ($playerAbilities as $playerAbility) {
            $ability = $playerAbility->ability;
            $savingThrow = $playerAbility->modifier + ($playerAbility->is_saving_throw ? $proficiencyModifier : 0);
            $playerData = [
                'code' => $ability->code,
                'name' => $ability->name,
                'score' => $playerAbility->score,
                'modifier' => $playerAbility->modifier,
                'savingThrow' => $savingThrow,
            ];
            $abilities[$ability->code] = $playerData;
        }

        return $abilities;
    }

    /**
     * Retrieve the player's ability modifier for a specific code
     *
     * @param int $playerId
     * @param string $abilityCode
     * @return int
     */
    public static function getAbilityModifier(int $playerId, string $abilityCode): int
    {
        $playerAbility = PlayerAbility::find()
                ->joinWith('player')
                ->joinWith('ability')
                ->where(['player.id' => $playerId, 'ability.code' => $abilityCode])
                ->one();

        return $playerAbility->modifier ?? 0;
    }

    /**
     * Get the weapon's attack modifier and damage
     *
     * @param int $playerId
     * @param int $weaponId
     * @param int $proficiencyModifier
     * @return array{
     * attackModifier: int|null,
     * damage: string|null,
     * isTwoHanded: int|null
     * }
     */
    public static function getPlayerWeaponProperties(int $playerId, int $weaponId, int $proficiencyModifier): array
    {
        $weapon = Weapon::findOne(['item_id' => $weaponId]);
        if ($weapon === null) {
            return ['attackModifier' => null, 'damage' => null, 'isTwoHanded' => null];
        }

        if ($weapon->is_finesse) {
            $strength = self::getAbilityModifier($playerId, 'STR');
            $dexterity = self::getAbilityModifier($playerId, 'DEX');
            $abilityModifier = max($dexterity, $strength);
        } else {
            $categories = ArrayHelper::getColumn($weapon->categories, 'name');
            $abilityCode = in_array('Ranged Weapon', $categories) ? 'DEX' : 'STR';
            $abilityModifier = self::getAbilityModifier($playerId, $abilityCode);
        }

        return [
            'attackModifier' => $abilityModifier + $proficiencyModifier,
            'damage' => "{$weapon->damage_dice}+{$abilityModifier}",
            'isTwoHanded' => $weapon->is_two_handed ? 1 : 0,
        ];
    }

    // Context data
    // Public facade
    public ?QuestPlayer $questPlayer = null;
    public ?Quest $quest = null;
    public ?Player $player = null;

    /**
     *  @var array{
     *      hpLoss: int,
     *      gainedXp: int,
     *      gainedGp: int,
     *      gainedItems: non-empty-array<Item>|array{},
     *      levelUp: array{previousLevelId: int, previousLevelName: string, newLevelId: int, newLevelName: string, proficiencyBonus: int}|null,
     *  } $stats
     */
    public array $stats = [
        'hpLoss' => 0,
        'gainedXp' => 0,
        'gainedGp' => 0,
        'gainedItems' => [],
        'levelUp' => null,
    ];

    /**
     *
     * @param array<string, mixed> $config
     */
    public function __construct($config = [])
    {
        // Call the parent's constructor
        parent::__construct($config);

        // Align the context data from QuestAction
        if ($this->questPlayer) {
            $this->quest = $this->questPlayer->quest;
        }

        $this->player ??= $this->quest?->currentPlayer;
    }

    /**
     *
     * @return void
     */
    private function initStats(): void
    {
        $this->stats = [
            'hpLoss' => 0,
            'gainedXp' => 0,
            'gainedGp' => 0,
            'gainedItems' => [],
            'levelUp' => null,
        ];
    }

    /**
     *
     * @param Player $player
     * @param int|null $gainedXp
     * @return array<string, int>
     */
    private function updateXp(Player &$player, ?int $gainedXp = 0): array
    {
        Yii::debug("*** debug *** updateXp - gainedXp={$gainedXp}");
        $updateSetStatement = [];

        $this->stats['gainedXp'] += $gainedXp;

        $newXP = $player->experience_points + $gainedXp;
        $updateSetStatement['experience_points'] = $newXP;

        // Keep the in-memory player in sync so that a further XP gain within
        // the same action is evaluated against the new total
        $player->experience_points = $newXP;

        $newLevelId = null;
        $levelId = 1;
        while ($newLevelId === null && $levelId <= LevelHelper::MAX_LEVEL) {
            $level = LevelHelper::getLevel($levelId);
            if ($level !== null && $newXP >= $level['xpMin'] && $newXP < $level['xpMax']) {
                $newLevelId = $levelId;
            }
            $levelId++;
        }

        // Beyond the maximum XP threshold the player stays at the maximum level
        if ($newLevelId === null) {
            $maxLevel = LevelHelper::getLevel(LevelHelper::MAX_LEVEL);
            if ($maxLevel !== null && $newXP >= $maxLevel['xpMin']) {
                $newLevelId = LevelHelper::MAX_LEVEL;
            }
        }

        if (($newLevelId ?? 1) <> $player->level) {
            $previousLevelId = (int) $player->level;
            $updateSetStatement['level'] = $newLevelId ?? 1;
            $this->processLevelUp($player, $previousLevelId, $newLevelId ?? 1);
        }

        return $updateSetStatement;
    }

    /**
     * Handles a level change: keeps the in-memory player consistent for the
     * subsequent XP evaluations and recalculates the derived bonuses and
     * modifiers.
     *
     * @param Player $player
     * @param int $previousLevelId
     * @param int $newLevelId
     * @return void
     */
    private function processLevelUp(Player &$player, int $previousLevelId, int $newLevelId): void
    {
        Yii::debug("*** debug *** processLevelUp - playerId={$player->id}, previousLevelId={$previousLevelId}, newLevelId={$newLevelId}");

        $newLevel = LevelHelper::getLevel($newLevelId);

        // Keep the in-memory player in sync so that a further XP gain within
        // the same action is evaluated against the new level
        $player->level = $newLevelId;

        if ($newLevel === null) {
            return;
        }

        $this->recalculateBonusesAndModifiers($player, $newLevel['proficiencyBonus']);
    }

    /**
     * Recalculates the bonuses and modifiers that depend on the level: the
     * attack modifiers and damages of the carried weapons (they embed the
     * proficiency bonus) and the armor class.
     *
     * @param Player $player
     * @param int $proficiencyBonus
     * @return void
     */
    private function recalculateBonusesAndModifiers(Player $player, int $proficiencyBonus): void
    {
        Yii::debug("*** debug *** recalculateBonusesAndModifiers - playerId={$player->id}, proficiencyBonus={$proficiencyBonus}");

        $this->updateArmorClass($player);

        $playerItems = PlayerItem::findAll(['player_id' => $player->id]);
        foreach ($playerItems as $playerItem) {
            $itemProficiencyBonus = $playerItem->is_proficient ? $proficiencyBonus : 0;
            $weaponProperties = self::getPlayerWeaponProperties($player->id, $playerItem->item_id, $itemProficiencyBonus);

            if ($weaponProperties['attackModifier'] === null) {
                continue;
            }

            if ($playerItem->attack_modifier == $weaponProperties['attackModifier'] && $playerItem->damage == $weaponProperties['damage']) {
                continue;
            }

            $playerItem->attack_modifier = $weaponProperties['attackModifier'];
            $playerItem->damage = $weaponProperties['damage'];
            $playerItem->save(false, ['attack_modifier', 'damage']);
        }
    }

    /**
     * Broadcasts a 'change-level' event so that the other players refresh
     * their VTT data and the change is displayed in the chat.
     *
     * @param Player $player
     * @param int $previousLevelId
     * @param int $newLevelId
     * @return void
     */
    private function raiseChangeLevelEvent(Player $player, int $previousLevelId, int $newLevelId): void
    {
        $quest = $this->quest ?? $player->quest;

        try {
            $event = EventFactory::createEvent('change-level', $player, $quest, [
                'detail' => [
                    'playerId' => $player->id,
                    'playerName' => $player->name ?? '',
                    'previousLevelId' => $previousLevelId,
                    'previousLevelName' => LevelHelper::getLevelName($previousLevelId),
                    'newLevelId' => $newLevelId,
                    'newLevelName' => LevelHelper::getLevelName($newLevelId),
                    'proficiencyBonus' => LevelHelper::getProficiencyBonus($newLevelId),
                    'toastHeader' => LocalizeMessageHelper::changeLevelToastHeader(),
                    'toastMessage' => LocalizeMessageHelper::changeLevelToastMessage(
                            $player->name,
                            LevelHelper::getLevelName($newLevelId)
                    ),
                ],
            ]);
            $event->process();
        } catch (\Exception $e) {
            Yii::error("Failed to broadcast 'change-level' event: {$e->getMessage()}");
        }
    }

    /**
     *
     * @param Player $player
     * @param string $hpLossDice
     * @return array<string, int>
     */
    private function updateHp(Player &$player, string $hpLossDice): array
    {
        Yii::debug("*** debug *** updateHp - hpLossDice={$hpLossDice}");
        $hpLoss = DiceRoller::roll($hpLossDice);

        $this->stats['hpLoss'] += $hpLoss;

        // Ensure that hit points are always positive
        $newHP = max($player->hit_points - $hpLoss, 0);

        return ['hit_points' => $newHP];
    }

    /**
     *
     * @param Outcome $outcome
     * @return void
     */
    public function updatePlayerStats(Outcome &$outcome): void
    {
        Yii::debug(
                "*** debug *** updatePlayerStats - player={$this->player?->name}, outcome=" . print_r($outcome->attributes, true),
        );
        if ($this->player === null) {
            return;
        }

        $updateSetStatement = [];
        if ($outcome->gained_xp > 0) {
            $updateSetStatement = $this->updateXp($this->player, $outcome->gained_xp);
        }

        if ($outcome->hp_loss_dice) {
            $updateSetStatement = [...$updateSetStatement, ...$this->updateHp($this->player, $outcome->hp_loss_dice)];
        }

        if (!empty($updateSetStatement)) {
            Yii::debug('*** debug *** updatePlayerStats - update set=' . print_r($updateSetStatement, true));
            Player::updateAll($updateSetStatement, ['id' => $this->player->id]);
        }

        if (isset($updateSetStatement['level'])) {
            $previousLevelId = (int) $this->player->level;
            $newLevelId = (int) $updateSetStatement['level'];
            $this->stats['levelUp'] = $this->setLevelUpStat($previousLevelId, $newLevelId);
            $this->raiseChangeLevelEvent($this->player, $previousLevelId, $newLevelId);
        }

        $this->stats['gainedGp'] += $outcome->gained_gp ?? 0;
        if ($outcome->item === null) {
            return;
        }
        $this->stats['gainedItems'][] = $outcome->item;
    }

    /**
     *
     * @param int $previousLevelId
     * @param int $newLevelId
     * @return array{previousLevelId: int, previousLevelName: string, newLevelId: int, newLevelName: string, proficiencyBonus: int}
     */
    private function setLevelUpStat(int $previousLevelId, int $newLevelId): array
    {
        return [
            'previousLevelId' => $previousLevelId,
            'previousLevelName' => LevelHelper::getLevelName($previousLevelId),
            'newLevelId' => $newLevelId,
            'newLevelName' => LevelHelper::getLevelName($newLevelId),
            'proficiencyBonus' => LevelHelper::getProficiencyBonus($newLevelId),
        ];
    }

    /**
     *
     * @param Outcome[] $outcomes
     * @return void
     */
    public function registerGainsAndLosses(array &$outcomes): void
    {
        Yii::debug('*** debug *** registerGainsAndLosses - outcomes=' . count($outcomes));

        if (empty($outcomes) || $this->player === null) {
            return;
        }
        $player = $this->player;

        $this->initStats();
        foreach ($outcomes as $outcome) {
            $this->updatePlayerStats($outcome);

            $player->addCoins($outcome->gained_gp, 'gp');
            if ($outcome->item_id) {
                $player->addItems($outcome->item_id);
            }
        }
        return;
    }

    /**
     * Retrieves the player's Dexterity modifier.
     *
     * @param Player $player
     * @return int
     */
    private function getDexterityModifier(Player $player): int
    {
        $dexAbility = PlayerAbility::find()
                ->alias('pa')
                ->innerJoin(['a' => 'ability'], 'a.id = pa.ability_id')
                ->where(['pa.player_id' => $player->id, 'a.code' => 'DEX'])
                ->one();

        return $dexAbility ? (int) $dexAbility->modifier : 0;
    }

    /**
     * Calculates base Armor Class contributed by chest armor or unarmored defense.
     *
     * @param Player $player
     * @param int $dexModifier
     * @return int
     */
    private function getChestBaseArmorClass(Player $player, int $dexModifier): int
    {
        if (!$player->chest_item_id) {
            return 10 + $dexModifier;
        }

        $chestItem = Item::findOne($player->chest_item_id);
        if (!$chestItem || !$chestItem->armor || $chestItem->armor->armor_class <= 0) {
            return 10 + $dexModifier;
        }

        $armor = $chestItem->armor;
        $chestAc = $armor->armor_class;
        $chestDexMod = $dexModifier;

        if ($armor->dex_modifier) {
            if ($armor->max_modifier > 0) {
                $chestDexMod = min($dexModifier, $armor->max_modifier);
            }
        } else {
            $chestDexMod = 0;
        }

        return $chestAc + $chestDexMod + $armor->armor_bonus;
    }

    /**
     * Computes additional AC bonus for an equipped non-chest item.
     *
     * @param int|null $itemId
     * @return int
     */
    private function getSlotItemArmorBonus(?int $itemId): int
    {
        if (!$itemId) {
            return 0;
        }

        $item = Item::findOne($itemId);
        if (!$item) {
            return 0;
        }

        if ($item->armor) {
            $armor = $item->armor;
            if ($armor->armor_bonus > 0) {
                return $armor->armor_bonus;
            }
            if ($armor->armor_class > 0) {
                return $armor->armor_class;
            }
        } elseif ($item->itemType && $item->itemType->name === 'Helmet') {
            return 1;
        }

        return 0;
    }

    /**
     * Calculates additional AC bonuses from non-chest equipped slots.
     *
     * @param Player $player
     * @return int
     */
    private function getAdditionalSlotsArmorClass(Player $player): int
    {
        $chestItemId = $player->chest_item_id;
        $otherSlotIds = array_filter([
            'head' => $player->head_item_id,
            'left_hand' => ($player->left_hand_item_id !== $chestItemId) ? $player->left_hand_item_id : null,
            'right_hand' => ($player->right_hand_item_id !== $chestItemId) ? $player->right_hand_item_id : null,
            'back' => $player->back_item_id,
        ]);

        $additionalAc = 0;
        $processedItemIds = [];

        /** @var int|null $itemId */
        foreach ($otherSlotIds as $itemId) {
            if ($itemId === null || in_array($itemId, $processedItemIds, true)) {
                continue;
            }
            $processedItemIds[] = $itemId;
            $additionalAc += $this->getSlotItemArmorBonus($itemId);
        }

        return $additionalAc;
    }

    /**
     * Recalculates and updates the player's Armor Class (AC) based on equipped items and DEX modifier.
     *
     * @param Player|null $player
     * @return int The updated Armor Class value.
     */
    public function updateArmorClass(?Player $player = null): int
    {
        $targetPlayer = $player ?? $this->player;
        if (!$targetPlayer) {
            return 10;
        }

        $dexModifier = $this->getDexterityModifier($targetPlayer);
        $baseAc = $this->getChestBaseArmorClass($targetPlayer, $dexModifier);
        $additionalAc = $this->getAdditionalSlotsArmorClass($targetPlayer);
        $totalAc = $baseAc + $additionalAc;

        if ($targetPlayer->armor_class !== $totalAc) {
            $targetPlayer->armor_class = $totalAc;
            $targetPlayer->save(false, ['armor_class', 'updated_at']);
        }

        return $totalAc;
    }
}
