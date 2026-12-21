<?php

declare(strict_types=1);

namespace backend\controllers;

use backend\components\DbRestoreManager;
use common\components\AccessRightsManager;
use common\helpers\Utilities;
use common\models\LoginForm;
use common\models\Quest;
use Throwable;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;

/**
 * Site controller
 * @extends \yii\web\Controller<\yii\base\Module>
 */
class SiteController extends Controller
{

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => [
                            'logout',
                            'index',
                            'colors',
                            'fonts',
                            'icons',
                            'action-type',
                            'ajax-toast',
                            'ajax-active-quests',
                            'reset-db',
                            'reset-db-report',
                            'reset-db-continue',
                            'reset-db-rollback',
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
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'reset-db' => ['post'],
                    'reset-db-continue' => ['post'],
                    'reset-db-rollback' => ['post'],
                    'layout' => 'blank',
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
        ];
    }

    /**
     * @return array{error: bool, msg: string, content?: string}
     */
    public function actionAjaxActiveQuests(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!Yii::$app->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax request'];
        }

        return [
            'error' => false,
            'msg' => '',
            'content' => $this->renderPartial('ajax/active-quests', [
                'activeQuests' => Quest::getActiveQuests(),
            ]),
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index', [
                    'activeQuests' => Quest::getActiveQuests(),
                    'topPlayers' => PlayerController::getTop10Players(),
        ]);
    }

    /**
     * Backs up the current database, drops and recreates it from the `db.sql`
     * dump file stored at the project root, then verifies the restored
     * tables. On discrepancy, the user is asked to continue or roll back; a
     * crash rolls the database back to the backup automatically.
     *
     * @return Response
     */
    public function actionResetDb(): Response
    {
        @set_time_limit(600);

        $manager = new DbRestoreManager();
        if (!$manager->getDriver()->acquireLock()) {
            Yii::$app->session->setFlash('error', 'A database restore is already in progress.');
            return $this->goHome();
        }

        $backupDatabase = null;

        try {
            $backupDatabase = $manager->backupCurrentDatabase();
            $expectedCounts = $manager->getDriver()->getTableCounts($backupDatabase);
            $this->persistRestoreState($backupDatabase, 0, [
                'missing' => [],
                'unexpectedlyEmpty' => [],
                'extra' => [],
            ]);

            $statements = $manager->restoreFromDump();

            $verification = $manager->verifyRestore($expectedCounts);

            if ($verification['missing'] === [] && $verification['unexpectedlyEmpty'] === []) {
                $manager->dropBackup($backupDatabase);
                Yii::$app->session->remove('dbRestoreState');
                Yii::$app->session->setFlash('success', "Database restored from db.sql ({$statements} statements"
                    . ' executed, ' . count($expectedCounts) . ' tables verified).');

                return $this->goHome();
            }

            $this->persistRestoreState($backupDatabase, $statements, $verification);

            return $this->response->redirect(['site/reset-db-report']);
        } catch (Throwable $exception) {
            $recovery = $this->recoverFromFailure($manager, $backupDatabase);
            if ($recovery['ok']) {
                Yii::$app->session->remove('dbRestoreState');
            }
            Yii::error('Database restore failed: ' . $exception->getMessage());
            Yii::$app->session->setFlash('error', 'Database restore failed: ' . $exception->getMessage()
                . $recovery['message']);

            return $this->goHome();
        } finally {
            $manager->getDriver()->releaseLock();
        }
    }

    /**
     * Persists the restore state in the session as soon as the backup exists,
     * so the rollback action is available even if a later phase fails. The
     * backup name is additionally written to the restore log file before the
     * destructive step, enabling manual recovery if the process is killed.
     *
     * @param string $backupDatabase name of the backup database
     * @param int $statements statements executed so far
     * @param array{missing: list<string>, unexpectedlyEmpty: list<string>, extra: list<string>} $verification
     */
    private function persistRestoreState(string $backupDatabase, int $statements, array $verification): void
    {
        Yii::$app->session->set('dbRestoreState', [
            'backupDatabase' => $backupDatabase,
            'statements' => $statements,
            'verification' => $verification,
            'logFile' => Yii::getAlias(DbRestoreManager::LOG_FILE_ALIAS),
        ]);
    }

    /**
     * Best-effort recovery after a restore failure: when the failure happened
     * before the current database drop was attempted, the database is
     * untouched and only the backup is deleted; an incomplete backup is
     * dropped, a failed or unverifiable import is rolled back to the backup.
     *
     * @param DbRestoreManager $manager
     * @param string|null $backupDatabase name of the backup database, null when the backup never started
     * @return array{ok: bool, message: string} ok is true when the recovery
     * completed (or nothing needed recovery), message is the status suffix
     * for the error flash
     */
    private function recoverFromFailure(
            DbRestoreManager $manager,
            ?string $backupDatabase,
    ): array {
        if ($backupDatabase === null) {
            return ['ok' => true, 'message' => ''];
        }

        $databaseUntouched = !$manager->isCurrentDatabaseDropAttempted();

        try {
            if ($databaseUntouched) {
                $manager->dropBackup($backupDatabase);
            } else {
                $manager->restoreBackup($backupDatabase);
            }
        } catch (Throwable $rollbackException) {
            return ['ok' => false,
                'message' => ' Automatic rollback also failed: ' . $rollbackException->getMessage()];
        }

        return [
            'ok' => true,
            'message' => $databaseUntouched
                ? ' The database was not modified; the backup was deleted.'
                : ' Database rolled back to the pre-reset backup.',
        ];
    }

    /**
     * Renders the restore report asking the user to keep the restored
     * database or roll back to the pre-reset backup.
     *
     * @return string|Response
     */
    public function actionResetDbReport(): string|Response
    {
        $state = Yii::$app->session->get('dbRestoreState');
        if (!is_array($state)) {
            return $this->goHome();
        }

        $verification = $state['verification'] ?? [];
        $verification = is_array($verification) ? $verification : [];

        return $this->render('reset-db-report', [
            'backupDatabase' => is_string($state['backupDatabase'] ?? null) ? $state['backupDatabase'] : '',
            'statements' => is_int($state['statements'] ?? null) ? $state['statements'] : 0,
            'logFile' => is_string($state['logFile'] ?? null) ? $state['logFile'] : '',
            'missingTables' => self::stringList($verification['missing'] ?? []),
            'unexpectedlyEmptyTables' => self::stringList($verification['unexpectedlyEmpty'] ?? []),
        ]);
    }

    /**
     * Keeps the restored database and drops the pre-reset backup, holding the
     * restore mutex so the drop cannot interleave with another restore.
     *
     * @return Response
     */
    public function actionResetDbContinue(): Response
    {
        $state = Yii::$app->session->get('dbRestoreState');
        if (!is_array($state) || !is_string($state['backupDatabase'] ?? null)) {
            return $this->goHome();
        }

        $backupDatabase = $state['backupDatabase'];

        $manager = new DbRestoreManager();
        if (!$manager->getDriver()->acquireLock()) {
            Yii::$app->session->setFlash('error', 'A database restore is already in progress. Try again later.');
            return $this->goHome();
        }

        try {
            $manager->dropBackup($backupDatabase);
            Yii::$app->session->remove('dbRestoreState');
            Yii::$app->session->setFlash('success', "Restored database kept, backup {$backupDatabase} dropped.");
        } catch (Throwable $exception) {
            Yii::error('Backup drop failed: ' . $exception->getMessage());
            Yii::$app->session->setFlash('warning', "Restored database kept, but dropping backup "
                . "{$backupDatabase} failed: {$exception->getMessage()}. The drop can be retried from the report.");
        } finally {
            $manager->getDriver()->releaseLock();
        }

        return $this->goHome();
    }

    /**
     * Drops the restored database and restores the pre-reset backup, holding
     * the restore mutex so the rollback cannot interleave with another
     * restore.
     *
     * @return Response
     */
    public function actionResetDbRollback(): Response
    {
        $state = Yii::$app->session->get('dbRestoreState');
        if (!is_array($state) || !is_string($state['backupDatabase'] ?? null)) {
            return $this->goHome();
        }

        $backupDatabase = $state['backupDatabase'];

        $manager = new DbRestoreManager();
        if (!$manager->getDriver()->acquireLock()) {
            Yii::$app->session->setFlash('error', 'A database restore is already in progress. Try again later.');
            return $this->goHome();
        }

        try {
            $manager->restoreBackup($backupDatabase);
            Yii::$app->session->remove('dbRestoreState');
            Yii::$app->session->setFlash('warning', "Database rolled back to the pre-reset backup, "
                . "backup {$backupDatabase} removed.");
        } catch (Throwable $exception) {
            Yii::error('Database rollback failed: ' . $exception->getMessage());
            Yii::$app->session->setFlash('error', 'Database rollback failed: ' . $exception->getMessage()
                . " The rollback can be retried from the report.");
        } finally {
            $manager->getDriver()->releaseLock();
        }

        return $this->goHome();
    }

    /**
     * @param mixed $values
     * @return list<string>
     */
    private static function stringList(mixed $values): array
    {
        if (!is_array($values)) {
            return [];
        }

        $result = [];
        foreach ($values as $value) {
            if (is_string($value)) {
                $result[] = $value;
            }
        }

        return $result;
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            $user = Yii::$app->user->identity;
            if ($user && ($user->is_admin || $user->is_designer)) {
                return $this->goHome();
            }

            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'You do not have permission to access the backend.');
        }
        $this->layout = 'blank';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;
            if ($user && ($user->is_admin || $user->is_designer)) {
                return $this->goBack();
            }

            Yii::$app->user->logout();
            Yii::$app->session->setFlash('error', 'You do not have permission to access the backend.');
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     *
     * @return array{error: bool, msg: string, UUID?: string, content?: string}
     */
    public function actionAjaxToast(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if (!$this->request->isPost || !$this->request->isAjax) {
            return ['error' => true, 'msg' => 'Not an Ajax POST request'];
        }

        // Retrieve the item ID from the POST data and find the item
        $messageHeader = Yii::$app->request->post('messageHeader');
        $message = Yii::$app->request->post('message');
        $severity = Yii::$app->request->post('severity');

        $UUID = Utilities::newUUID();
        return [
            'error' => false,
            'msg' => '',
            'UUID' => $UUID,
            'content' => $this->renderPartial('ajax/toast', [
                'UUID' => $UUID,
                'messageHeader' => $messageHeader,
                'message' => $message,
                'severity' => $severity,
            ]),
        ];
    }

    /**
     * render adhoc icons. site/icons&mode=dev will render WIP icons
     *
     * @param string|null $mode
     * @return string
     */
    public function actionIcons(?string $mode = null): string
    {
        return $this->render('icons', ['devMode' => ($mode === 'dev')]);
    }

    /**
     *
     * @return string
     */
    public function actionFonts(): string
    {
        return $this->render('fonts');
    }

    /**
     *
     * @return string
     */
    public function actionColors(): string
    {
        return $this->render('colors');
    }

    /**
     *
     * @return string
     */
    public function actionActionType(): string
    {
        return $this->render('action-type');
    }
}
