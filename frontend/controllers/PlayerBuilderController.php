<?php
declare(strict_types=1);

namespace frontend\controllers;

use common\components\AppStatus;
use common\components\AccessRightsManager;
use common\helpers\FindModelHelper;
use common\helpers\LevelHelper;
use common\helpers\SaveHelper;
use common\models\BackgroundItem;
use common\models\ClassEquipment;
use common\models\Image;
use common\models\Item;
use common\models\Player;
use common\models\PlayerItem;
use common\models\PlayerLanguage;
use common\components\AjaxRequest;
use common\components\gameplay\PlayerManager;
use frontend\components\BuilderComponent;
use frontend\models\PlayerBuilder;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

//use yii\behaviors\AttributeBehavior;
//use yii\db\ActiveRecord;

/**
 * PlayerBuilderController implements the CRUD actions for Player model.
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class PlayerBuilderController extends Controller
{

    private const int MYSQL_ERROR_DUPLICATE_ENTRY = 1062;

    /**
     * @inheritDoc
     */
    public function behaviors()
    {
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
                            'create',
                            'update',
                            'view',
                            'ajax-age',
                            'ajax-endowment',
                            'ajax-equipment',
                            'ajax-images',
                            'ajax-names',
                            'ajax-skills',
                            'ajax-traits',
                            'ajax-languages',
                            'ajax-item-category',
                            'ajax-update-skill',
                            'ajax-save-abilities',
                            'ajax-save-equipment',
                            'ajax-update-language',
                        ],
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            return AccessRightsManager::isRouteAllowed($action->controller);
                        },
                        'roles' => ['@'],
                    ],
                ],
            ],
        ]);
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string, ageTable?: mixed}
     */
    public function actionAjaxAge(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $raceId = $this->getPostedInt('raceId', null, 0);
        if ($raceId === null) {
            return ['error' => true, 'msg' => 'Invalid race ID'];
        }
        $age = $this->getPostedInt('age', 0, 0);

        $ageTable = BuilderComponent::loadAgeTable($raceId);

        $content = $this->renderPartial('ajax/age', [
            'age' => $age,
            'ageTable' => $ageTable,
        ]);

        return [
            'error' => false,
            'msg' => '',
            'content' => $content,
            'ageTable' => json_encode($ageTable['labels']),
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxNames(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $raceId = $this->getPostedInt('raceId', null, 0);
        if ($raceId === null) {
            return ['error' => true, 'msg' => 'Invalid race ID'];
        }
        $gender = $this->request->post('gender', 'M');
        $n = $this->getPostedInt('n', 3, 1, 10);
        if ($n === null) {
            return ['error' => true, 'msg' => 'Invalid name count (must be 1-10)'];
        }

        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/names', [
                'names' => BuilderComponent::loadRandomNames($raceId, $gender, $n),
            ]),
        ];
    }

    /**
     *
     * @param int $raceId
     * @param int $classId
     * @param string $gender
     * @param int|null $imageId
     * @return array{error: bool, msg: string, content?: string}
     */
    private function renderImages(int $raceId, int $classId, string $gender, ?int $imageId = null): array
    {
        $images = Image::find()
                ->select('image.*')
                ->innerJoin('class_image', 'image.id = class_image.image_id')
                ->innerJoin('race_group_image', 'image.id = race_group_image.image_id')
                ->innerJoin('race_group', 'race_group_image.race_group_id = race_group.id')
                ->innerJoin('race', 'race_group.id = race.race_group_id')
                ->andWhere(['class_image.class_id' => $classId])
                ->andWhere(['race.id' => $raceId])
                ->andWhere(['race_group_image.gender' => $gender])
                ->all();

        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/image', ['imageId' => $imageId, 'images' => $images]),
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxImages(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $raceId = $this->getPostedInt('raceId', 0, 0);
        $classId = $this->getPostedInt('classId', 0, 0);
        $gender = $this->request->post('gender');

        if ($raceId > 0 && $classId > 0 && $gender) {
            $imageId = $this->getPostedInt('imageId', null, 0);
            Yii::debug("*** debug *** actionAjaxImages - imageId=" . var_export($imageId, true));
            return $this->renderImages($raceId, $classId, $gender, $imageId);
        }
        return [
            'error' => true,
            'msg' =>
            'Missing argument: '
            . ($raceId ? '' : 'race ')
            . ($classId ? '' : 'class ')
            . ($gender ? '' : 'gender'),
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxSkills(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);

        $skills = BuilderComponent::initPlayerSkills($player);
        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/skills', [
                'player' => $player,
                'backgroundSkills' => $skills['BackgroundSkills'],
                'classSkills' => $skills['ClassSkills'],
                'n' => $player->class?->max_skills,
            ]),
        ];
    }

    /**
     * Player Languages handling
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxLanguages(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);

        $languages = BuilderComponent::initPlayerLanguages($player);
        $this->saveLanguages($playerId, $languages['RaceLanguages']);
        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/languages', [
                'player' => $player,
                'raceLanguages' => $languages['RaceLanguages'],
                'otherLanguages' => $languages['OtherLanguages'],
                'n' => $player->background->languages,
            ]),
            'n' => $player->background->languages,
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxUpdateLanguage(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $languageId = $this->getPostedInt('languageId', null, 1);
        if ($languageId === null) {
            return ['error' => true, 'msg' => 'Invalid language ID'];
        }
        $this->findModel($playerId);
        $selected = $this->request->post('selected');
        if ($selected) {
            $this->addLanguage($playerId, $languageId);
        } else {
            PlayerLanguage::deleteAll([
                'player_id' => $playerId,
                'language_id' => $languageId,
            ]);
        }

        return ['error' => false, 'msg' => 'Language is updated'];
    }

    /**
     *
     * @param int $playerId
     * @param array<int, array{language_id: int, name: string}>|array{} $languages
     * @return void
     */
    private function saveLanguages(int $playerId, array $languages): void
    {
        foreach ($languages as $lang) {
            $this->addLanguage($playerId, $lang['language_id']);
        }
    }

    /**
     *
     * @param int $playerId
     * @param int $languageId
     * @return void
     */
    private function addLanguage(int $playerId, int $languageId): void
    {
        $playerLanguage = new PlayerLanguage([
            'player_id' => $playerId,
            'language_id' => $languageId,
        ]);

        try {
            $playerLanguage->save(false);
        } catch (\yii\db\IntegrityException $e) {
            if (($e->errorInfo[1] ?? null) === self::MYSQL_ERROR_DUPLICATE_ENTRY) {
                return;
            }
            throw $e;
        }
    }

    /**
     * Player Traits handling
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxTraits(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);
        BuilderComponent::initTraits($player);

        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/traits', [
                'player' => $player,
            ]),
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxEndowment(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);

        $endowmentTable = $player->getInitialEndowment();
        /** @phpstan-ignore-next-line */
        $choices = max(array_keys($endowmentTable));
        Yii::debug($endowmentTable);
        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/endowment', [
                'endowments' => $endowmentTable,
                'choices' => $choices,
            ]),
            'endowments' => $endowmentTable,
            'choices' => $choices,
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: mixed}
     */
    public function actionAjaxBackgroundEquipment(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $backgroundId = $request->post('backgroundId');
        $equipments = BackgroundItem::findAll(['background_id' => $backgroundId]);

        $content = BuilderComponent::setEquipmentResponse($equipments);
        return [
            'error' => false,
            'msg' => '',
            'content' => $content,
        ];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: mixed}
     */
    public function actionAjaxEquipment(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $choice = $this->getPostedInt('choice', null, 0);
        $endowmentId = $this->request->post('endowmentId');
        $equipments = ClassEquipment::findAll(['endowment_id' => $endowmentId]);

        $content = BuilderComponent::setEquipmentResponse($equipments, $choice);
        return [
            'error' => false,
            'msg' => '',
            'content' => $content,
        ];
    }

    /**
     * Parse the json string into an associative array
     *
     * @param string[] $itemIds
     * @return list<array{itemId: int, quantity: int}> Associative array with the following structure ['itemId' => 123, 'quantity' => 1]
     */
    private function getItemQuantityFromJson(array $itemIds): array
    {
        $itemQuantity = [];
        foreach ($itemIds as $itemId) {
            $selections = explode(',', $itemId);
            foreach ($selections as $selection) {
                $data = explode('|', $selection);
                $itemQuantity[] = [
                    'itemId' => (int) $data[0],
                    'quantity' => (int) $data[1],
                ];
            }
        }
        return $itemQuantity;
    }

    /**
     * Add an item in the player's inventory
     *
     * @param Player $player
     * @param int $itemId
     * @param int $quantity
     * @return void
     * @throws \Exception
     */
    private function addItem(Player &$player, int $itemId, int $quantity): void
    {
        $item = Item::findOne(['id' => $itemId]);
        if ($item === null) {
            return;
        }

        $itemType = $item->itemType->name;
        if ($itemType === 'Pack') {
            $this->unpack($player, $item, $quantity);
        } else {
            $playerItem = PlayerItem::findOne([
                'player_id' => $player->id,
                'item_id' => $itemId,
            ]);

            if ($playerItem) {
                $item = $playerItem->item;
                $playerItem->quantity += $item->quantity * $quantity;
            } else {
                $playerItem = $this->newPlayerItem($player, $item, $quantity);
            }

            SaveHelper::save($playerItem);
        }
    }

    /**
     * Create and initialize a new instance of PlayerItem object
     *
     * @param Player $player
     * @param Item $item
     * @param int $quantity
     * @return PlayerItem
     */
    private function newPlayerItem(Player &$player, Item &$item, int $quantity): PlayerItem
    {
        $isProficient = $player->isProficient($item->id) ? 1 : 0;
        $proficiencyModifier = $isProficient ? LevelHelper::getProficiencyBonus((int) $player->level) : 0;

        $weaponProperties = PlayerManager::getPlayerWeaponProperties($player->id, $item->id, $proficiencyModifier ?? 0);
        $itemType = $item->itemType->name;

        return new PlayerItem([
            'player_id' => $player->id,
            'item_id' => $item->id,
            'item_name' => $item->name,
            'item_type' => $itemType,
            'image' => $item->image,
            'quantity' => ($item->quantity ?? 1) * $quantity,
            'is_carrying' => 1,
            'is_proficient' => $isProficient,
            'is_two_handed' => $weaponProperties['isTwoHanded'],
            'attack_modifier' => $weaponProperties['attackModifier'],
            'damage' => $weaponProperties['damage'],
        ]);
    }

    /**
     *
     * @param Player $player
     * @param Item $pack
     * @param int $quantity
     * @return void
     */
    private function unpack(Player &$player, Item &$pack, int $quantity): void
    {
        $packItems = $pack->packItems;
        foreach ($packItems as $item) {
            $this->addItem($player, $item->id, $quantity);
        }
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxSaveEquipment(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);

        $itemIds = $this->request->post('itemIds');
        $itemQuantityList = empty($itemIds) ? [] : $this->getItemQuantityFromJson($itemIds);
        if ($itemQuantityList === []) {
            return ['error' => true, 'msg' => 'Missing item ids'];
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Serialize with concurrent equip/disarm requests on the same player
            Yii::$app->db->createCommand('SELECT id FROM player WHERE id = :id FOR UPDATE')
                    ->bindValue(':id', $playerId)
                    ->execute();

            // first of all, discharge the player and delete existing items.
            // As a side effect, we must assume that the player has no other items
            // purchased or collected during the setup process.
            Player::updateAll([
                'head_item_id' => null,
                'chest_item_id' => null,
                'right_hand_item_id' => null,
                'left_hand_item_id' => null,
                'back_item_id' => null,
                    ], ['id' => $playerId]);

            PlayerItem::deleteAll(['player_id' => $playerId]);

            foreach ($itemQuantityList as $itemQuantity) {
                $this->addItem($player, $itemQuantity['itemId'], $itemQuantity['quantity']);
            }

            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();

            return ['error' => true, 'msg' => 'Initial items are not saved: ' . $e->getMessage()];
        }

        return ['error' => false, 'msg' => 'Initial items are saved'];
    }

    /**
     *
     * @param string $idList
     * @param string $choice
     * @param string $alreadySelectedItems
     * @return array<string, mixed>
     */
    private function getItemsCategoryAjaxParam(string $idList, string $choice, string $alreadySelectedItems): array
    {
        $pairs = explode(',', $idList);
        $quantity = explode('|', $pairs[0])[1];

        // Extract first elements (ids) using array_map
        $categoryIds = array_map(function ($pair) {
            return explode('|', $pair)[0];
        }, $pairs);

        $param = [
            'modelName' => 'ItemCategory',
            'render' => 'item-category',
            'with' => ['item'],
            'param' => [
                'choice' => $choice,
                'alreadySelectedItems' => $alreadySelectedItems,
                'quantity' => $quantity,
            ],
            'filter' => ['category_id' => $categoryIds],
        ];

        Yii::debug($param);

        return $param;
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxItemCategory(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $request = Yii::$app->request;
        $idList = $request->post('categoryIds');
        if (is_string($idList)) {
            if ($idList === '') {
                return ['error' => false, 'msg' => '', 'content' => ''];
            }

            $choice = $request->post('choice');
            $alreadySelectedItems = $request->post('alreadySelectedItems');
            $param = $this->getItemsCategoryAjaxParam(
                    $idList,
                    is_string($choice) ? $choice : '',
                    is_string($alreadySelectedItems) ? $alreadySelectedItems : ''
            );

            $ajaxRequest = new AjaxRequest($param);

            if ($ajaxRequest->makeResponse($request)) {
                return $ajaxRequest->response;
            }
        }
        return ['error' => true, 'msg' => 'Error encountered'];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxUpdateSkill(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);

        $skillId = $this->request->post('skillId');
        $skill = FindModelHelper::findSkill(['id' => $skillId]);
        $isProficientRaw = $this->request->post('isProficient');
        if ($isProficientRaw === null || !is_scalar($isProficientRaw) || filter_var($isProficientRaw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) === null) {
            return ['error' => true, 'msg' => 'Invalid isProficient value'];
        }
        $isProficient = (int) filter_var($isProficientRaw, FILTER_VALIDATE_BOOLEAN);

        BuilderComponent::updateSkill($player, $skill, $isProficient);

        return ['error' => false, 'msg' => 'Skill is updated'];
    }

    /**
     *
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxSaveAbilities(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        $playerId = $this->getPostedInt('playerId', null, 0);
        if ($playerId === null) {
            return ['error' => true, 'msg' => 'Invalid player ID'];
        }
        $player = $this->findModel($playerId);
        $abilities = $this->request->post('abilities', []);
        if (!is_array($abilities)) {
            return ['error' => true, 'msg' => 'Invalid abilities payload'];
        }
        foreach ($player->playerAbilities as $playerAbility) {
            $ability_id = $playerAbility->ability_id;
            if (!isset($abilities[$ability_id]) || !is_scalar($abilities[$ability_id]) || filter_var($abilities[$ability_id], FILTER_VALIDATE_INT) === false) {
                return ['error' => true, 'msg' => "Missing or invalid score for ability {$ability_id}"];
            }
        }
        foreach ($player->playerAbilities as $playerAbility) {
            $ability_id = $playerAbility->ability_id;
            $score = (int) $abilities[$ability_id];
            $playerAbility->score = $score;
            $playerAbility->modifier = PlayerManager::calcAbilityModifier($score);
            SaveHelper::save($playerAbility);
        }

        return ['error' => false, 'msg' => 'Abilities are saved'];
    }

    /**
     * Creates a new Player model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return string|\yii\web\Response
     */
    public function actionCreate(): string|Response
    {
        $playerBuilder = new PlayerBuilder();

        if ($this->request->isPost) {
            $post = (array) $this->request->post();
            if ($playerBuilder->load($post)) {
                $playerBuilder->user_id = Yii::$app->user->identity->id;
                if ($playerBuilder->save()) {
                    return $this->response->redirect(['update', 'uuid' => $playerBuilder->uuid]);
                }
            }
        } else {
            $playerBuilder->loadDefaultValues();
            $playerBuilder->user_id = Yii::$app->user->identity->id;
        }

        return $this->render('create', [
                    'model' => $playerBuilder,
        ]);
    }

    /**
     * Updates an existing Player model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param string|null $uuid UUID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate(?string $uuid = null): string|Response
    {
        $identifier = $this->resolveIdentifier($uuid);
        $model = $this->findModelByUuid($identifier);

        if ($model->status === AppStatus::ACTIVE->value) {
            return $this->response->redirect(['player/view', 'uuid' => $model->getAttribute('uuid')]);
        }

        $post = (array) $this->request->post();
        if ($this->request->isPost && $model->load($post) && $model->save()) {
            return $this->response->redirect(['update', 'uuid' => $model->getAttribute('uuid')]);
        }

        return $this->render('update', [
                    'model' => $model,
        ]);
    }

    /**
     * Displays a single ActionButton model.
     *
     * @param string|null $uuid UUID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView(?string $uuid = null): Response
    {
        $model = $this->findModelByUuid($this->resolveIdentifier($uuid));
        return $this->response->redirect(['player/view', 'uuid' => $model->getAttribute('uuid')]);
    }

    /**
     * Gets an integer POST parameter with optional validation.
     * @param string $key The POST parameter name
     * @param int|null $default Default value if parameter is missing
     * @param int|null $min Minimum allowed value (null for no minimum)
     * @param int|null $max Maximum allowed value (null for no maximum)
     * @return int|null The validated integer, or null if invalid
     */
    private function getPostedInt(string $key, ?int $default = null, ?int $min = null, ?int $max = null): ?int
    {
        $value = $this->request->post($key);
        if ($value === null) {
            return $default;
        }
        if (!is_scalar($value)) {
            return null;
        }
        $options = $this->buildIntFilterOptions($min, $max);
        if (filter_var($value, FILTER_VALIDATE_INT, $options) === false) {
            return null;
        }
        return (int) $value;
    }

    /**
     * Builds filter options for integer validation.
     * @param int|null $min Minimum allowed value
     * @param int|null $max Maximum allowed value
     * @return array<string, mixed>
     */
    private function buildIntFilterOptions(?int $min, ?int $max): array
    {
        $options = [];
        if ($min !== null) {
            $options['options']['min_range'] = $min;
        }
        if ($max !== null) {
            $options['options']['max_range'] = $max;
        }
        return $options;
    }

    /**
     * Finds the Player model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return PlayerBuilder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): PlayerBuilder
    {
        $user = Yii::$app->user->identity;

        $query = PlayerBuilder::find()
                ->where(['id' => $id, 'user_id' => $user->id])
                ->with(['race', 'class', 'background', 'playerAbilities', 'playerSkills', 'playerTraits']);

        if (($model = $query->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The player you are looking for does not exist.');
    }

    /**
     * Resolves the player identifier from the UUID route param or legacy id query param.
     *
     * @param string|null $uuid UUID route parameter
     * @return string The UUID to look up
     * @throws NotFoundHttpException if no identifier is provided or the player is not found
     */
    private function resolveIdentifier(?string $uuid): string
    {
        if ($uuid !== null) {
            return $uuid;
        }
        $id = $this->request->get('id');
        if ($id !== null && is_numeric($id)) {
            $user = Yii::$app->user->identity;
            $player = PlayerBuilder::findOne(['id' => (int) $id, 'user_id' => $user->id]);
            if ($player !== null && $player->uuid !== null) {
                return $player->uuid;
            }
        }
        throw new NotFoundHttpException('No player identifier provided.');
    }

    /**
     * Finds the Player model based on its UUID.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $uuid UUID
     * @return PlayerBuilder the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelByUuid(string $uuid): PlayerBuilder
    {
        $user = Yii::$app->user->identity;

        $query = PlayerBuilder::find()
                ->where(['uuid' => $uuid, 'user_id' => $user->id])
                ->with(['race', 'class', 'background', 'playerAbilities', 'playerSkills', 'playerTraits']);

        if (($model = $query->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The player you are looking for does not exist.');
    }
}
