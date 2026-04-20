<?php
namespace IPR\Install;

use Bitrix\Main\EventManager;

class Dependencies
    implements InstallInterface
{
    /**
     * constants
     */
    const MODULE_ID = 'ithive.ipr';
    private const DEFAULT_SORT = 99999;

    /**
     * Array of processing to be created
     * @return \string[][]
     */
    private static function getHandlers()
    {
        return [
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnBeforeProlog',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'OnBeforeProlog'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnBuildGlobalMenu',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'OnBuildGlobalMenu'
            ],
            [
                'fromModuleId' => 'mobile',
                'eventType'    => 'onMobileMenuStructureBuilt',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onMobileMenuStructureBuilt'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnEndBufferContent',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'replacemobileurl'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnEpilog',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'OnEpilog'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnBeforeProlog',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'includeJS'
            ],
            [
                'fromModuleId' => 'calendar',
                'eventType'    => 'OnAfterCalendarEventEdit',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'updateEventsDate'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'onAdminListDisplay',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAdminListDisplay'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'onAdminTabControlBegin',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAdminTabControlBegin'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'onAfterTestAdd',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAfterTestAdd'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'onAfterTestUpdate',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAfterTestUpdate'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'onAfterTestDelete',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAfterTestDelete'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'onAfterQuestionAdd',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAfterQuestionAdd'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'onAfterQuestionUpdate',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAfterQuestionUpdate'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'onAfterQuestionDelete',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onAfterQuestionDelete'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'onBeforeLocalRedirect',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onBeforeLocalRedirect',
                'sort'         => 0
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnBeforeUserUpdate',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'checkCompetenciesAddedToUser'
            ],
            [
                'fromModuleId' => 'main',
                'eventType'    => 'OnAfterUserAdd',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'onAfterUserAdd',
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementDelete',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'blockingDeletionOfElementCorpComp'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementDelete',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'blockingDeletionOfElementSelfeducation'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementUpdate',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'blockingUpdateOfElementSelfeducation'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'OnAfterAttemptFinished',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'updatingCourseDataAfterPassingTest'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementDelete',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'deleteActionTypeEvent'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementAdd',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'addActionTypeEvent'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementUpdate',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'updateActionTypeEvent'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementUpdate',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'addUserToIprEvent'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'OnBeforeLessonDelete',
                'toClass'      => '\IPR\Handlers\Learning',
                'toMethod'     => 'onBeforeDeleteLearnEntity'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'OnBeforeLessonAdd',
                'toClass'      => '\IPR\Handlers\Learning',
                'toMethod'     => 'OnBeforeLessonAdd'
            ],
            [
                'fromModuleId' => 'learning',
                'eventType'    => 'OnBeforeLessonUpdate',
                'toClass'      => '\IPR\Handlers\Learning',
                'toMethod'     => 'OnBeforeLessonUpdate'
            ],
            [
                'fromModuleId' => 'im',
                'eventType'    => 'OnBeforeConfirmNotify',
                'toClass'      => '\Ipr\API\Ipr\Provider\Notification',
                'toMethod'     => 'OnBeforeConfirmManagerNotify'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnAfterIBlockElementSetPropertyValues',
                'toClass'      => '\Ipr\Handlers\IblockElementProperty',
                'toMethod'     => 'OnAfterIprActionUpdate'
            ],
            [
                'fromModuleId' => 'tasks',
                'eventType'    => 'OnTaskUpdate',
                'toClass'      => '\Ipr\Handlers\Tasks',
                'toMethod'     => 'onTaskFinish'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnIBlockElementDelete',
                'toClass'      => '\Ipr\API\Ipr\Ipr',
                'toMethod'     => 'onProgramDelete'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementDelete',
                'toClass'      => '\Ipr\API\Ipr\Ipr',
                'toMethod'     => 'onProgramDelete'
            ],
            [
                'fromModuleId' => 'fileman',
                'eventType'    => 'onBeforeHTMLEditorScriptRuns',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'onBeforeHTMLEditorScriptRuns'
            ],
            [
                'fromModuleId' => 'iblock',
                'eventType'    => 'OnBeforeIBlockElementUpdate',
                'toClass'      => 'IthiveiprInclude',
                'toMethod'     => 'syncObserversRights'
            ],
            [
                'fromModuleId' => 'rest',
                'eventType'    => 'onRestApplicationConfigurationGetManifest',
                'toClass'      => '\IPR\RestConfiguration',
                'toMethod'     => 'onRestManifestHandler'
            ],
            [
                'fromModuleId' => 'rest',
                'eventType'    => 'onRestApplicationConfigurationExport',
                'toClass'      => '\IPR\RestConfiguration',
                'toMethod'     => 'onRestExportHandler'
            ],
            [
                'fromModuleId' => 'rest',
                'eventType'    => 'onRestApplicationConfigurationGetManifestSetting',
                'toClass'      => '\IPR\RestConfiguration',
                'toMethod'     => 'onRestSettingHandler'
            ],
            [
                'fromModuleId' => 'pull',
                'eventType'    => 'OnGetDependentModule',
                'toClass'      => '\IPR\EventHandler',
                'toMethod'     => 'onGetDependentModule'
            ]
        ];
    }

    /**
     * Registering our handlers
     */
    public static function install()
    {
        $eManager = EventManager::getInstance();

        foreach (self::getHandlers() as $handler) {
            $sort = (isset($handler['sort'])) ? $handler['sort'] : self::DEFAULT_SORT;
            $eManager->registerEventHandler($handler['fromModuleId'], $handler['eventType'], self::MODULE_ID, $handler['toClass'], $handler['toMethod'], $sort);
        }
    }

    /**
     * Removing our handlers
     */
    public static function uninstall()
    {
        $eManager = EventManager::getInstance();

        foreach (self::getHandlers() as $handler) {
            $eManager->unRegisterEventHandler($handler['fromModuleId'], $handler['eventType'], self::MODULE_ID, $handler['toClass'], $handler['toMethod']);
        }
    }
}