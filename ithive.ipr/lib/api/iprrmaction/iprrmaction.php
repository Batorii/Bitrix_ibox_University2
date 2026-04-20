<?php

namespace IPR\API\IprRmAction;

use Bitrix\Iblock\Elements\ElementIthiveIprCompetenceInIprTable;
use Bitrix\Iblock\Elements\ElementIthiveIprRmactionsTable;
use Bitrix\Main\Config\Option;
use Bitrix\Main\Error;
use Bitrix\Main\FileTable;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Query\Result as QueryResult;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UserTable;
use CFile;
use CSite;
use CUser;
use IPR\Helpers\Url;


/**
 * Class for entities infoblock "ipr_rmactions".
 */
class IprRmAction
{
    public static function getIblockId(): int
    {
        return intval(Option::get('ithive.ipr', 'ipr_iblock_works_development'));
    }

    /**
     * Executes the query and returns selection by parameters of the query. This function is an alias to the Query object functions
     *
     * @param array $parameters An array of query parameters, available keys are:<br>
     * 		"select" => array of fields in the SELECT part of the query, aliases are possible in the form of "alias"=>"field";<br>
     * 		"filter" => array of filters in the WHERE/HAVING part of the query in the form of "(condition)field"=>"value";
     * 			also could be an instance of Filter;<br>
     * 		"group" => array of fields in the GROUP BY part of the query;<br>
     * 		"order" => array of fields in the ORDER BY part of the query in the form of "field"=>"asc|desc";<br>
     * 		"limit" => integer indicating maximum number of rows in the selection (like LIMIT n in MySql);<br>
     * 		"offset" => integer indicating first row number in the selection (like LIMIT n, 100 in MySql);<br>
     *		"runtime" => array of entity fields created dynamically;<br>
     * 		"cache => array of cache options:<br>
     * 			"ttl" => integer indicating cache TTL;<br>
     * 			"cache_joins" => boolean enabling to cache joins, false by default.
     *
     * @param array $params
     *
     * @see \Bitrix\Main\ORM\Data\DataManager::getList()
     * @return QueryResult
     */
    public static function getList(array $parameters = []): QueryResult
    {
        return ElementIthiveIprRmactionsTable::getList($parameters);
    }

    /**
     * Gets detail info of ipr rm action.
     *
     * @param int $id
     *
     * @return array|null
     */
    public static function getById(int $id): ?array
    {
        $getListParams = [
            'runtime' => [
                'REQUIRED_VALUE' => [
                    'data_type' => 'string',
                    'expression' => [
                        '%s',
                        'REQUIRED.VALUE',
                    ],
                ],
                'RECOMMENDED_VALUE' => [
                    'data_type' => 'string',
                    'expression' => [
                        '%s',
                        'RECOMMENDED.VALUE',
                    ],
                ],
                'PRIVATE_VALUE' => [
                    'data_type' => 'string',
                    'expression' => [
                        '%s',
                        'PRIVATE.VALUE',
                    ],
                ],
            ],
            'select' => [
                'ID',
                'NAME',
                'REQUIRED_VALUE',
                'RECOMMENDED_VALUE',
                'PREVIEW_TEXT',
                'PRIVATE_VALUE',
            ],
            'filter' => [
                '=ID' => $id,
            ],
        ];

        $arItem = [];
        $dbItems = ElementIthiveIprRmactionsTable::getList($getListParams);
        while ($item = $dbItems->fetch()) {
            if (!$arItem) {
                $userId = $item['PRIVATE_VALUE'];
                $arItem = [
                    'ID' => $item['ID'],
                    'NAME' => $item['NAME'],
                    'REQUIRED_VALUE' => [],
                    'RECOMMENDED_VALUE' => [],
                    'PREVIEW_TEXT' => $item['PREVIEW_TEXT'],
                    'PRIVATE_VALUE' => $userId,
                    'PRIVATE_VALUE_USER' => $userId ? self::getUsersAdditionalInfo([$item['PRIVATE_VALUE']])[$userId] : null,
                    'EDIT_URL' => Url::ontheplaceEdit($item['ID']),
                    'REMOVE_URL' => Url::ontheplaceRemove($item['ID']),
                ];
            }

            $requiredId = intval($item['REQUIRED_VALUE']);
            if ($requiredId && !in_array($requiredId, $arItem['REQUIRED_VALUE'])) {
                $arItem['REQUIRED_VALUE'][] = $requiredId;
            }

            $recommendedId = intval($item['RECOMMENDED_VALUE']);
            if ($recommendedId && !in_array($recommendedId, $arItem['RECOMMENDED_VALUE'])) {
                $arItem['RECOMMENDED_VALUE'][] = $recommendedId;
            }
        }

        return $arItem;
    }

    /**
     * @param int $iprActionId
     * @return array
     */
    public static function getDependedIprs(int $iprActionId): array
    {
        $arAction = self::getById($iprActionId);

        if (!$arAction) {
            return [];
        }

        $competencyIds = array_merge(
            $arAction['REQUIRED_VALUE'],
            $arAction['RECOMMENDED_VALUE']
        );

        if (!$competencyIds) {
            return [];
        }

        $dbIds = ElementIthiveIprCompetenceInIprTable::getList([
            'runtime' => [
                'DIS_ID' => [
                    'data_type' => 'integer',
                    'expression' => [
                        'DISTINCT(%s)',
                        'IPR.ELEMENT.ID',
                    ],
                ],
            ],
            'select' => ['DIS_ID'],
            'filter' => [
                '=COMPETENCY.VALUE' => $competencyIds,
            ],
            'order' => [
                'IPR.ELEMENT.DATE_CREATE' => 'desc',
            ],
            'limit' => 5,
        ]);
        $arIds = [-1];
        while ($item = $dbIds->fetch()) {
            $arIds[] = $item['DIS_ID'];
        }
        $arItems = [];
        $dbItems = ElementIthiveIprCompetenceInIprTable::getList([
            'select' => [
                'IPR_ID' => 'IPR.ELEMENT.ID',
                'IPR_NAME' => 'IPR.ELEMENT.NAME',
                'IPR_SOTRUDNIK_VALUE' => 'IPR.ELEMENT.SOTRUDNIK.VALUE',
                'IPR_STATUS_VALUE' => 'IPR.ELEMENT.STATUS.ITEM.VALUE',
                'IPR_STATUS_VALUE_XML_ID' => 'IPR.ELEMENT.STATUS.ITEM.XML_ID',
            ],
            'filter' => [
                '=IPR_ID' => $arIds,
            ],
            'order' => [
                'IPR.ELEMENT.DATE_CREATE' => 'desc',
            ],
        ]);
        $userIds = [-1];
        while ($item = $dbItems->fetch()) {
            if (isset($arItems[$item['IPR_ID']])) {
                continue;
            }
            $arItems[$item['IPR_ID']] = [
                'id' => $item['IPR_ID'],
                'name' => $item['IPR_NAME'],
                'detailUrl' => Url::iprDetail([
                    '#ID#' => $item['IPR_ID'],
                    '#USER_ID#' => $item['IPR_SOTRUDNIK_VALUE'],
                ]),
                'user' => [
                    'id' => $item['IPR_SOTRUDNIK_VALUE'],
                    'name' => '',
                    'position' => '',
                    'icon' => '',
                    'detailUrl' => Url::userDetail($item['IPR_SOTRUDNIK_VALUE']),
                ],
                'status' => [
                    'xmlId' => $item['IPR_STATUS_VALUE_XML_ID'],
                    'name' => $item['IPR_STATUS_VALUE'],
                ],
            ];

            $userIds[] = $item['IPR_SOTRUDNIK_VALUE'];
        }

        $arUsers = self::getUsersAdditionalInfo($userIds);

        foreach ($arItems as &$item) {
            $user = $arUsers[$item['user']['id']];

            $item['user']['name'] = $user['FULL_NAME'];
            $item['user']['position'] = $user['WORK_POSITION'];
            $item['user']['icon'] = $user['PERSONAL_PHOTO_SRC'];
        }

        return $arItems;
    }

    private static function getUsersAdditionalInfo(array $userIds): array
    {
        $fileIds = [-1];
        $dbUsers = UserTable::getList([
            'select' => [
                'ID',
                'NAME',
                'LAST_NAME',
                'SECOND_NAME',
                'LOGIN',
                'WORK_POSITION',
                'PERSONAL_GENDER',
                'PERSONAL_PHOTO',
            ],
            'filter' => [
                '=ID' => $userIds,
            ],
        ]);
        $arUsers = [];
        while ($user = $dbUsers->fetch()) {
            $user['FULL_NAME'] = CUser::FormatName(CSite::GetNameFormat(), $user, true, false);
            if (!$user['PERSONAL_PHOTO']) {
                switch ($user['PERSONAL_GENDER']) {
                    case 'M':
                        $suffix = 'male';
                        break;
                    case 'F':
                        $suffix = 'female';
                        break;
                    default:
                        $suffix = 'unknown';
                }
                $user['PERSONAL_PHOTO'] = Option::get(
                    'socialnetwork',
                    'default_user_picture_' . $suffix,
                    false,
                    SITE_ID
                );
            }
            $fileIds[] = $user['PERSONAL_PHOTO'];

            $arUsers[$user['ID']] = $user;
        }
        $uploadDir = Option::get('main', 'upload_dir', 'upload');
        $dbFiles = FileTable::getList([
            'runtime' => [
                'SRC' => [
                    'data_type' => 'string',
                    'expression' => [
                        "CONCAT('/{$uploadDir}/', %s, '/', %s)",
                        'SUBDIR',
                        'FILE_NAME',
                    ],
                ],
            ],
            'select' => [
                'ID',
                'SRC',
                'FILE_NAME',
                'SUBDIR',
                'HEIGHT',
                'WIDTH',
                'FILE_SIZE',
                'CONTENT_TYPE',
            ],
            'filter' => [
                '=ID' => $fileIds,
            ],
        ]);
        $arFiles = [];
        while ($item = $dbFiles->fetch()) {
            $arFileTmp = CFile::ResizeImageGet(
                $item,
                ['width' => 100, 'height' => 100],
                BX_RESIZE_IMAGE_EXACT,
                true
            );
            $arFiles[$item['ID']] = $arFileTmp['src'];
        }

        foreach ($arUsers as &$user) {
            $user['PERSONAL_PHOTO_SRC'] = $arFiles[$user['PERSONAL_PHOTO']];
        }

        return $arUsers;
    }

    /**
     * Specified keys of $arFields are available:
     *
     *      ['name']
     *      ['description']
     *      ['userId']
     *      ['requiredIds']
     *      ['recommendedIds']
     *
     * @param array $arFields
     * @return Result
     */
    public static function add(array $arFields): Result
    {
        $result = new Result();

        if (!$arFields['name']) {
            $result->addError(new Error(Loc::getMessage('IMA_NAME_REQUIRED'), 'name'));
        }

        if (!$result->isSuccess()) {
            return $result;
        }

        $fields = [
            'NAME' => $arFields['name'],
            'IBLOCK_ID' => ElementIthiveIprRmactionsTable::getEntity()->getIblock()->getId(),
            'PREVIEW_TEXT' => $arFields['description'],
            'PROPERTY_VALUES' => [
                'REQUIRED' => $arFields['requiredIds'],
                'RECOMMENDED' => $arFields['recommendedIds'],
                'PRIVATE' => $arFields['userId'],
            ],
        ];
        $iElement = new \CIBlockElement();
        if ($id = $iElement->Add($fields)) {
            $result->setData(['id' => $id]);
        } else {
            $result->addError(
                new Error(Loc::getMessage($iElement->LAST_ERROR), 'add_error', $fields)
            );
        }

        return $result;
    }

    /**
     * Specified keys of $arFields are available:
     *
     *      ['name']
     *      ['description']
     *      ['userId']
     *      ['requiredIds']
     *      ['recommendedIds']
     *
     * @param int $id
     * @param array $arFields
     * @return Result
     */
    public static function update(int $id, array $arFields): Result
    {
        $result = new Result();

        if (!$arFields['name']) {
            $result->addError(
                new Error(Loc::getMessage('IMA_NAME_REQUIRED'), 'name')
            );
        }

        if (!$result->isSuccess()) {
            return $result;
        }

        $iElement = new \CIBlockElement();
        $iElement->Update($id, [
            'NAME' => $arFields['name'],
            'PREVIEW_TEXT' => $arFields['description'],
        ]);

        if ($iElement->LAST_ERROR) {
            $result->addError(
                new Error($iElement->LAST_ERROR, 'add_error')
            );

            return $result;
        }

        \CIBlockElement::SetPropertyValuesEx($id, self::getIblockId(), [
            'REQUIRED' => $arFields['requiredIds'],
            'RECOMMENDED' => $arFields['recommendedIds'],
            'PRIVATE' => $arFields['userId'],
        ]);

        return $result;
    }

    public static function delete($id): void
    {
        ElementIthiveIprCompetenceInIprTable::delete($id);
    }
}