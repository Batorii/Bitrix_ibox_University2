<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

foreach ($arResult['DEPARTMENT'] as $depId => $arDep) {
    if ($_REQUEST['DEP'] == $depId) {
        $tdCount = 1;
        $userCount = 0;
        $showMore = true;

        foreach ($arDep['USERS'] as $userId) {
            $userCount++;

            if ($userCount <= $arParams['USER_COUNT'] * ($_REQUEST['PAGE'] - 1)) {
                continue;
            }

            if ($userCount > $arParams['USER_COUNT'] * $_REQUEST['PAGE']) {
                break;
            }
            ?>
            <tr data-dep="<?= $arDep['ID'] ?>">
                <td class="user-title">
                    <span class="group_owner" id="user_<?= $userId ?>"></span>
                    <?= $arResult['USERS'][$userId]['LAST_NAME'] . ' ' . $arResult['USERS'][$userId]['NAME'] ?>
                    <?= ($arDep['UF_HEAD'] == $userId) ? Loc::getMessage("SUM_TBL_RUK") : '' ?>
                    <? if (!empty($arResult['USERS'][$userId]['WORK_POSITION'])) { ?>
                        <br>
                        <small><?= $arResult['USERS'][$userId]['WORK_POSITION'] ?></small>
                        <?
                    } ?>
                    <script type="text/javascript">BX.tooltip('<?=$userId?>', "user_<?=$userId?>", '/');</script>
                </td>
                <? foreach ($arResult['COURSES'] as $arCourse) {
                    foreach ($arCourse['TESTS'] as $arTest) {
                        $tdCount++;
                        ?>
                        <? if (!empty($arResult['GRADE_BOOK'][$userId][$arTest['ID']])) { ?>
                            <?
                            $gb = $arResult['GRADE_BOOK'][$userId][$arTest['ID']];

                            if ($gb['SCORE'] > 0 && $gb['MAX_SCORE'] > 0)
                                $result = round($gb['SCORE'] / $gb['MAX_SCORE'] * 100);
                            else
                                $result = 0;

                            $className = ($gb['COMPLETED'] === 'Y') ? 'test-approved' : 'test-unapproved';
                            ?>
                            <td class="<?= $className ?>">
                                <?= $result ?>%
                                <br>
                                <?= $gb['DATE_END'] ?>
                            </td>
                            <?
                        } else { ?>
                            <td> - </td>
                            <?
                        }
                    }
                } ?>
            </tr>
            <?
            if (count($arDep['USERS']) == $userCount) {
                $showMore = false;
            }
        }
        if ($showMore): ?>
            <tr class="show-more" data-dep="<?= $arDep['ID'] ?>" data-page="<?= $_REQUEST['PAGE'] + 1 ?>">
                <td colspan="<?= $tdCount ?>"><?= Loc::getMessage("SUM_TBL_SHOW_MORE") ?></td>
            </tr>
        <? endif;
    }
}
