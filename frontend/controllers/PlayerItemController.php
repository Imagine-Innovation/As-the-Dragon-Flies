<?php

namespace frontend\controllers;

use common\components\AccessRightsManager;
use common\components\gameplay\PlayerManager;
use common\helpers\AjaxHelper;
use common\helpers\FindModelHelper;
use common\helpers\SaveHelper;
use common\models\Item;
use common\models\Player;
use common\models\PlayerItem;
use frontend\components\Inventory;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * PlayerItemController implements the CRUD actions for PlayerItem model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class PlayerItemController extends Controller
{

    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        /** @phpstan-ignore-next-line */
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['*'],
                        'allow' => false,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => [
                            'index',
                            'see-package',
                            'ajax-equipment',
                            'ajax-toggle',
                            'ajax-equip-player',
                            'ajax-disarm-player',
                        ],
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            return AccessRightsManager::isRouteAllowed($action->controller);
                        },
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]);
    }

    /**
     * Action for displaying the index page.
     * This action initializes a data provider with a query to fetch player packs.
     *
     * @return string The rendered index view.
     */
    public function actionIndex(): string
    {
        // Find the PlayerItem model
        /**/
        $playerId = Yii::$app->session->get('playerId');

        $models = PlayerItem::find()
                ->select('player_item.*')
                ->innerJoin('item', 'player_item.item_id = item.id')
                ->innerJoin('item_type', 'item.item_type_id = item_type.id')
                ->where(['player_item.player_id' => $playerId])
                ->orderBy(['item_type.sort_order' => SORT_ASC, 'item.name' => SORT_ASC])
                ->all();

        return $this->render('index', [
                    'models' => $models,
        ]);
    }

    /**
     * Displays the shopping pack.
     *
     * This action renders the 'pack' view, which displays the shopping pack
     * containing PlayerItem models.
     * If the specified model cannot be found, it throws a NotFoundHttpException.
     *
     * @return string The rendered pack view.
     * @throws NotFoundHttpException if the model cannot be found.
     */
    public function actionSeePackage(): string
    {
        // Find the PlayerItem model based on its primary key value
        $playerId = Yii::$app->session->get('playerId');
        $player = FindModelHelper::findPlayer(['id' => $playerId]);

        // If a player is found, return the player's packs
        $package = PlayerItem::findAll([
            'player_id' => $player->id,
            'is_carrying' => 1,
        ]);

        // Render the pack view with the found model
        return $this->render('pack', [
                    'models' => $package,
        ]);
    }

    /**
     *
     * @param PlayerItem[] $playerItems
     * @return array{
     * playerItems: array<string, non-empty-list<array{itemId: int, name: string, image: string|null, quantity: int, isProficient: int, isTwoHanded: int, buttonId: non-falsy-string}>>,
     * items: list<array{itemId: int, name: string, image: string|null, quantity: int, isProficient: int, isTwoHanded: int, buttonId: non-falsy-string}>
     * }
     */
    private function getEquipmentData(array &$playerItems): array
    {
        $playerItemData = [];
        $items = [];

        foreach ($playerItems as $playerItem) {
            $itemType = $playerItem->item_type;

            $itemData = [
                'itemId' => $playerItem->item_id,
                'name' => $playerItem->item_name,
                'image' => $playerItem->image,
                'quantity' => $playerItem->quantity,
                'isProficient' => $playerItem->is_proficient,
                'isTwoHanded' => $playerItem->is_two_handed,
                'buttonId' => "equipButton-{$playerItem->item_id}",
            ];
            $playerItemData[$itemType][] = $itemData;
            $items[] = $itemData;
        }
        return ['playerItems' => $playerItemData, 'items' => $items];
    }

    /**
     *
     * @return array{error: false, msg: '', content: string, contentModal: string, contentAside: string, contentOffcanvas: string, items: list<array{itemId: int, name: string, image: string|null, quantity: int, isProficient: int, isTwoHanded: int, buttonId: non-falsy-string}>, data: array<string, array{itemId: int|null, itemName: string|null, image: string|null}>}|array{error: true, msg: string}
     */
    public function actionAjaxEquipment(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isGet || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax GET request'];
        }

        $request = Yii::$app->request;
        $playerId = (int) $request->get('playerId');
        $player = FindModelHelper::findPlayer(['id' => $playerId]);

        $playerManager = new PlayerManager(['player' => $player]);
        $playerManager->updateArmorClass();

        // If a player is found, return the player's packs
        $playerItems = PlayerItem::findAll(['player_id' => $playerId, 'is_carrying' => 1]);
        $playerBodyData = $this->getPlayerBodyData($player);
        $equipmentData = $this->getEquipmentData($playerItems);

        // Render the pack view with the found model
        $content = $this->renderPartial('ajax\package', ['playerItems' => $equipmentData['playerItems']]);
        $contentModal = $this->renderPartial('ajax\svg', [
            'playerBodyData' => $playerBodyData,
            'withId' => true,
            'withOffcanvas' => false,
        ]);
        $contentAside = $this->renderPartial('ajax\svg', [
            'playerBodyData' => $playerBodyData,
            'withId' => false,
            'withOffcanvas' => false,
        ]);
        $contentOffcanvas = $this->renderPartial('ajax\svg', [
            'playerBodyData' => $playerBodyData,
            'withId' => false,
            'withOffcanvas' => true,
        ]);

        return [
            'error' => false,
            'msg' => '',
            'content' => $content,
            'contentModal' => $contentModal,
            'contentAside' => $contentAside,
            'contentOffcanvas' => $contentOffcanvas,
            'items' => $equipmentData['items'],
            'data' => $playerBodyData,
        ];
    }

    /**
     *
     * @param Player $player
     * @return array<string, array{itemId: int|null, itemName: string|null, image: string|null}>
     */
    private function getPlayerBodyData(Player &$player): array
    {
        $data = [];

        foreach (PlayerItem::BODY_ZONE as $property => $zone) {
            if ($player->hasProperty($property)) {
                $playerItem = $player->$property;
                $data[$zone] = [
                    /** @phpstan-ignore-next-line */
                    'itemId' => $playerItem?->item_id,
                    /** @phpstan-ignore-next-line */
                    'itemName' => $playerItem?->item_name,
                    /** @phpstan-ignore-next-line */
                    'image' => $playerItem?->image,
                ];
            } else {
                $data[$zone] = [
                    'itemId' => null,
                    'itemName' => null,
                    'image' => null,
                ];
            }
        }
        return $data;
    }

    /**
     *
     * @param array<string, array{itemId: int|null, itemName: string|null, image: string|null}> $playerBodyData
     * @param string $zone
     * @return string
     */
    private function getPlayerBodyRender(array $playerBodyData, string $zone): string
    {
        $snippet = 'ajax\svg';
        return match ($zone) {
            'modal' => $this->renderPartial($snippet, [
                'playerBodyData' => $playerBodyData,
                'withId' => true,
                'withOffcanvas' => false,
            ]),
            'aside' => $this->renderPartial($snippet, [
                'playerBodyData' => $playerBodyData,
                'withId' => false,
                'withOffcanvas' => false,
            ]),
            default => $this->renderPartial($snippet, [
                'playerBodyData' => $playerBodyData,
                'withId' => false,
                'withOffcanvas' => true,
            ])
        };
    }

    /**
     *
     * @param Player $player
     * @param string $itemName
     * @param bool $equiped
     * @return array<string, mixed>
     */
    private function savePlayerBody(Player &$player, string $itemName, bool $equiped = true): array
    {
        Yii::debug("*** debug *** savePlayerBody - itemName={$itemName}");

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Serialize with concurrent setup resets and equip/disarm requests on the same player
            Yii::$app->db->createCommand('SELECT id FROM player WHERE id = :id FOR UPDATE')
                ->bindValue(':id', $player->id)
                ->execute();

            $successfullySaved = SaveHelper::save($player, false);
            if (!$successfullySaved) {
                $transaction->rollBack();

                return [
                    'error' => true,
                    'msg' => 'Player equipment failed: ' . ArrayHelper::getColumn($player->errors, 0, false)[0],
                ];
            }
            $playerManager = new PlayerManager(['player' => $player]);
            $playerManager->updateArmorClass();
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            return [
                'error' => true,
                'msg' => 'Player equipment failed: ' . $e->getMessage(),
            ];
        }

        $playerBodyData = $this->getPlayerBodyData($player);

        return [
            'error' => false,
            'msg' => "{$itemName} is " . ($equiped ? 'equiped' : 'disarmed'),
            'contentModal' => $this->getPlayerBodyRender($playerBodyData, 'modal'),
            'contentAside' => $this->getPlayerBodyRender($playerBodyData, 'aside'),
            'contentOffcanvas' => $this->getPlayerBodyRender($playerBodyData, 'offcanvas'),
            'data' => $playerBodyData,
        ];
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function equipPlayerWithArmor(PlayerItem &$playerItem, Player &$player, string $bodyZone): array
    {
        if ($bodyZone !== PlayerItem::BODY_CHEST_ZONE) {
            return [
                'error' => true,
                'msg' => 'Invalid body zone',
            ];
        }
        // disarm the previous item prior to equip the player with the new one
        $this->disarmPreviousItem($player, $bodyZone);

        $player->chest_item_id = $playerItem->item_id;

        return $this->savePlayerBody($player, $playerItem->item_name);
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function equipPlayerWithHelmet(PlayerItem &$playerItem, Player &$player, string $bodyZone): array
    {
        if ($bodyZone !== PlayerItem::BODY_HEAD_ZONE) {
            return [
                'error' => true,
                'msg' => 'Invalid body zone',
            ];
        }
        // disarm the previous item prior to equip the player with the new one
        $this->disarmPreviousItem($player, $bodyZone);

        $player->head_item_id = $playerItem->item_id;
        return $this->savePlayerBody($player, $playerItem->item_name);
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function equipPlayerWithShield(PlayerItem &$playerItem, Player &$player, string $bodyZone): array
    {
        if ($bodyZone !== PlayerItem::BODY_LEFT_HAND_ZONE) {
            return [
                'error' => true,
                'msg' => 'Invalid body zone',
            ];
        }

        // disarm the previous item prior to equip the player with the new one
        $this->disarmPreviousItem($player, $bodyZone);

        $player->left_hand_item_id = $playerItem->item_id;

        return $this->savePlayerBody($player, $playerItem->item_name);
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function equipPlayerWithTool(PlayerItem &$playerItem, Player &$player, string $bodyZone): array
    {
        if ($bodyZone !== PlayerItem::BODY_RIGHT_HAND_ZONE) {
            return [
                'error' => true,
                'msg' => 'Invalid body zone',
            ];
        }

        // disarm the previous item prior to equip the player with the new one
        $this->disarmPreviousItem($player, $bodyZone);

        $player->right_hand_item_id = $playerItem->item_id;
        return $this->savePlayerBody($player, $playerItem->item_name);
    }

    /**
     *
     * @param Player $player
     * @param Item $weapon
     * @return void
     */
    private function equipWithQuiver(Player &$player, Item &$weapon): void
    {
        Yii::debug("*** debug *** equipWithQuiver - weapon={$weapon->name}");
        $weaponName = $weapon->name;

        $haystack = strtolower($weaponName);

        if (str_contains($haystack, 'bow')) {
            // Special treatment for weapons that use arrows:
            // carry arrows in a quiver on the player's back.
            $bow = $weapon->weapon;
            if ($bow === null) {
                return;
            }
            $amunitionId = $bow->amunition_id;
            if (empty($bow->amunition_id)) {
                return;
            }
            $playerAmunition = PlayerItem::findOne([
                'player_id' => $player->id,
                'item_id' => $amunitionId,
            ]);
            $player->back_item_id = ($playerAmunition !== null && $playerAmunition->quantity > 0)
                ? $amunitionId
                : null;
        }
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param Item $weapon
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function equipPlayerWithWeapon(
            PlayerItem &$playerItem,
            Item &$weapon,
            Player &$player,
            string $bodyZone,
    ): array
    {
        $weaponName = $weapon->name;
        if ($bodyZone !== PlayerItem::BODY_RIGHT_HAND_ZONE && $bodyZone !== PlayerItem::BODY_LEFT_HAND_ZONE) {
            return [
                'error' => true,
                'msg' => 'Invalid body zone',
            ];
        }
        // disarm the previous item prior to equip the player with the new one
        $this->disarmPreviousItem($player, $bodyZone);

        // If the weapon is two-handed, simply use both hands.
        if ($playerItem->is_two_handed) {
            $player->right_hand_item_id = $playerItem->item_id;
            $player->left_hand_item_id = $playerItem->item_id;

            // Special treatment for weapons that use arrows
            $this->equipWithQuiver($player, $weapon);

            return $this->savePlayerBody($player, $weaponName);
        }

        return $this->holdWeapon($weapon, $player, $bodyZone);
    }

    /**
     * Test if the player was previously holding a two-handed weapon.
     * If so, disarm the other hand before picking up the one-handed weapon.
     * This function is made generic and relies on the properties array
     * to manage hand laterality.
     *
     * @param Player $player
     * @param array<string, mixed> $handProperties
     * @return void
     */
    private function disarmTheOtherHand(Player &$player, array $handProperties): void
    {
        Yii::debug('*** debug *** disarmTheOtherHand - handProperties: ' . print_r($handProperties, true));
        $otherHandItemIdField = $handProperties['otherHandItemIdField'];
        if ($player->$otherHandItemIdField) {
            // check if the other hand is not holding a two-handed weapon
            $property = $handProperties['otherHandProperty'];
            $otherHand = $player->$property;
            if ($otherHand->is_two_handed) {
                // The player has a two-handed weapon in his hand.
                // It is therefore also in the other hand.
                // Disarm it!
                $player->$otherHandItemIdField = null;
            }
        }
    }

    /**
     * Before allowing the player to hold the weapon, check that he is not
     * holding an identical weapon in the other hand.
     * If this is the case, check that they have at least two.
     * If they only have one, disarm the other hand.
     *
     * @param Item $weapon
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function holdWeapon(Item &$weapon, Player &$player, string $bodyZone): array
    {

        $handProperties = PlayerItem::HAND_PROPERTIES[$bodyZone];

        $otherHandItemIdField = $handProperties['otherHandItemIdField'];
        if ($player->$otherHandItemIdField) {
            // check if the other hand is not holding the same one-handed weapon
            $property = $handProperties['otherHandProperty'];
            $otherHand = $player->$property;
            $itemId = $player->$otherHandItemIdField;
            if (
                    $otherHand->is_two_handed === 0 // The Weapon is not two-handed AND
                    && $itemId === $weapon->id // The player holds the same weapon in the other hand AND
                    && $otherHand->quantity < 2 // He does not have mode than one weapon of this sort
            ) {
                // The player does not have 2 or more identical weapon => Disarm the other hand.
                $otherHandBodyZone = PlayerItem::HAND_PROPERTIES[$bodyZone]['otherHandBodyZone'];
                $this->disarmPreviousItem($player, $otherHandBodyZone);
            }
        }
        $itemIdField = $handProperties['itemIdField'];
        $player->$itemIdField = $weapon->id;

        // Special treatment for weapons that use arrows
        $this->equipWithQuiver($player, $weapon);

        return $this->savePlayerBody($player, $weapon->name);
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function equipPlayer(PlayerItem &$playerItem, string $bodyZone): array
    {
        $player = FindModelHelper::findPlayer(['id' => $playerItem->player_id]);
        $item = $playerItem->item;
        $itemType = $playerItem->item_type;

        return match ($itemType) {
            'Armor' => $this->equipPlayerWithArmor($playerItem, $player, $bodyZone),
            'Helmet' => $this->equipPlayerWithHelmet($playerItem, $player, $bodyZone),
            'Shield' => $this->equipPlayerWithShield($playerItem, $player, $bodyZone),
            'Tool' => $this->equipPlayerWithTool($playerItem, $player, $bodyZone),
            'Weapon' => $this->equipPlayerWithWeapon($playerItem, $item, $player, $bodyZone),
            default => throw new \InvalidArgumentException("Unknown item type: {$itemType}"),
        };
    }

    /**
     *
     * @return array<string, mixed>
     */
    public function actionAjaxEquipPlayer(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $playerId = AjaxHelper::getPostedInt($request, 'playerId', null, 0);
        $itemId = AjaxHelper::getPostedInt($request, 'itemId', null, 0);
        if ($playerId === null || $itemId === null) {
            return ['error' => true, 'msg' => 'Invalid player or item ID'];
        }

        $playerItem = FindModelHelper::findPlayerItem(['player_id' => $playerId, 'item_id' => $itemId]);

        $bodyZone = $request->post('bodyZone') ?? '';

        return $this->equipPlayer($playerItem, $bodyZone);
    }

    /**
     *
     * @param PlayerItem $playerItem
     * @param Player $player
     * @param string $bodyZone
     * @param string $weaponName
     * @return void
     */
    private function disarmWeapon(
            PlayerItem &$playerItem,
            Player &$player,
            string $bodyZone,
            string $weaponName,
    ): void
    {

        $haystack = strtolower($weaponName);

        if (str_contains($haystack, 'bow')) {
            // Special treatment for weapons that use arrows:
            // remove the quiver from the player's back.
            $player->back_item_id = null;
        }

        $handProperties = PlayerItem::HAND_PROPERTIES[$bodyZone];

        if ($playerItem->is_two_handed === 1) {
            $this->disarmTheOtherHand($player, $handProperties);
        }
    }

    /**
     *
     * @param Player $player
     * @param string $bodyZone
     * @return void
     */
    private function clearBodyZone(Player &$player, string $bodyZone): void
    {
        $bodyProperties = PlayerItem::BODY_PROPERTIES[$bodyZone];

        $itemIdField = $bodyProperties['itemIdField'];
        $player->$itemIdField = null;
    }

    /**
     *
     * @param Player $player
     * @param string $bodyZone
     * @return void
     */
    private function disarmPreviousItem(Player &$player, string $bodyZone): void
    {
        $bodyProperties = PlayerItem::BODY_PROPERTIES[$bodyZone];
        $property = $bodyProperties['property'];
        $field = $bodyProperties['itemIdField'];

        if ($player->$field === null) {
            return;
        }
        $playerItem = $player->$property;

        $previousItemName = $playerItem->item_name;
        if ($playerItem->item_type === 'Weapon') {
            $this->disarmWeapon($playerItem, $player, $bodyZone, $previousItemName);
        }

        $this->clearBodyZone($player, $bodyZone);
    }

    /**
     *
     * @param Player $player
     * @param string $bodyZone
     * @return array<string, mixed>
     */
    private function disarmPlayer(Player &$player, string $bodyZone): array
    {
        $bodyProperties = PlayerItem::BODY_PROPERTIES[$bodyZone];

        $property = $bodyProperties['property'];
        $field = $bodyProperties['itemIdField'];

        if ($player->$field === null) {
            return [
                'error' => true,
                'msg' => "Body zone {$bodyZone} has no attached item",
            ];
        }
        $playerItem = $player->$property;
        $previousItem = $playerItem->item;

        $this->disarmPreviousItem($player, $bodyZone);

        return $this->savePlayerBody($player, $previousItem->name, false);
    }

    /**
     *
     * @return array<string, mixed>
     */
    public function actionAjaxDisarmPlayer(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $playerId = AjaxHelper::getPostedInt($request, 'playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $bodyZone = $request->post('bodyZone') ?? '';

        $player = FindModelHelper::findPlayer(['id' => $playerId]);

        return $this->disarmPlayer($player, $bodyZone);
    }

    /**
     *
     * @param \yii\web\Request $request
     * @return array{error: bool, msg: string, player?: Player, playerItem?: PlayerItem, status?: int}
     */
    private function prepareAjax(\yii\web\Request $request): array
    {
        if (!$request->isPost || !$request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = Yii::$app->session->get('playerId');
        $player = FindModelHelper::findPlayer(['id' => $playerId]);
        $itemId = AjaxHelper::getPostedInt($request, 'item_id', null, 0);
        $status = AjaxHelper::getPostedInt($request, 'status', 0);
        if ($itemId === null) {
            return ['error' => true, 'msg' => 'Invalid item ID'];
        }
        if ($status === null) {
            return ['error' => true, 'msg' => 'Invalid status'];
        }
        $playerItem = FindModelHelper::findPlayerItem(['player_id' => $playerId, 'item_id' => $itemId]);
        return ['error' => false, 'msg' => '', 'player' => $player, 'playerItem' => $playerItem, 'status' => $status];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxToggle(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $checkAjax = $this->prepareAjax($this->request);

        if ($checkAjax['error']) {
            return ['error' => $checkAjax['error'], 'msg' => $checkAjax['msg']];
        }

        if (!($player = $checkAjax['player'] ?? null)) {
            return ['error' => true, 'msg' => 'Missing Player'];
        }
        $inventory = new Inventory();
        $container = $inventory->getContainer($player);
        if (!$container) {
            return ['error' => true, 'msg' => 'You cannot pack anything. Buy a container before you pack.'];
        }

        if (!($playerItem = $checkAjax['playerItem'] ?? null)) {
            return ['error' => true, 'msg' => 'Missing PlayerItem'];
        }

        $status = $checkAjax['status'] ?? 0;

        Yii::debug("*** debug *** - actionAjaxToggle - status={$status}");
        if ($status === 1) {
            return $inventory->addToPack($playerItem, $container);
        } else {
            return $inventory->removeFromPack($playerItem, $container);
        }
    }
}
