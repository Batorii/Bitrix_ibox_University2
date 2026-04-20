<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {
    die();
}
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */

/** @var CBitrixComponent $component */

use Bitrix\Main\Localization\Loc;
use IPR\TestTable;

?>

<div class="ithive_test_result_list">

    <?php if ($arResult['MODE'] === 'TESTS_RESULTS'): ?>

        <?php if (!empty($arResult['RECORDS'])): ?>

            <?php foreach ($arResult['RECORDS'] as $record): ?>

                <?php
                if (($record['APPROVED'] === 'N') && ($record['COMPLETED'] !== 'Y')) {
                    $strQuickInfoPrefix = ' <span href="javascript:void(0);" 
                        style="text-decoration:none; border-bottom:1px dashed #2067B0;"
                        title="'
                        . Loc::getMessage('LEARNING_TEST_CHECKED_MANUALLY_SO_NOT_ALL_RESULTS_CAN_BE_ACTUAL')
                        . '">';

                    $strQuickInfoPostfix = '</span>';
                } else {
                    $strQuickInfoPrefix = '';
                    $strQuickInfoPostfix = '';
                }
                ?>

                <div class="title">
                    <?= $record['TEST_NAME'] ?>
                </div>

                <table class="ithive_test_result">
                    <tbody>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_LAST_SCORE') ?>
                        </td>
                        <td>
                            <?= $strQuickInfoPrefix . $arResult['LAST_TEST_INFO'][$record['TEST_ID']]['LAST_SCORE'] . $strQuickInfoPostfix ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_LAST_RESULT') ?>
                        </td>
                        <td>
                            <?php if ($arResult['LAST_TEST_INFO'][$record['TEST_ID']]['LAST_COMPLETED'] === 'Y'): ?>
                                <?= Loc::getMessage('LEARNING_PROFILE_YES') ?>
                            <?php else: ?>
                                <?= $strQuickInfoPrefix . Loc::getMessage('LEARNING_PROFILE_NO') . $strQuickInfoPostfix ?>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_BEST_SCORE') ?>
                        </td>
                        <td>
                            <?= $record['RESULT'] ?><?= ((int)($record['MAX_RESULT']) > 0 ? ' / ' . (int)($record['MAX_RESULT']) : '') ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_RESULT') ?>
                        </td>
                        <td>
                            <?php if ($record['COMPLETED'] === 'Y'): ?>
                                <?= Loc::getMessage('LEARNING_PROFILE_YES') ?>
                            <?php else: ?>
                                <?= $strQuickInfoPrefix . Loc::getMessage('LEARNING_PROFILE_NO') . $strQuickInfoPostfix ?>
                            <?php endif; ?>

                            <?php if ($record['MARK']): ?>
                                (<?= Loc::getMessage('LEARNING_PROFILE_MARK') ?> : <?= $record['MARK'] ?>)
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_ATTEMPTS') ?>
                        </td>
                        <td>
                            <a title="<?= Loc::getMessage('LEARNING_PROFILE_TEST_DETAIL') ?>"
                               href="<?= $record['ATTEMPT_DETAIL_URL'] ?>">
                                <?= $record['ATTEMPTS'] ?>
                            </a>
                            <?php if ($record['ATTEMPT_LIMIT'] > 0): ?>
                                &nbsp;/&nbsp;<?= $record['ATTEMPT_LIMIT'] ?>
                            <?php endif ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_ACTION') ?>
                        </td>
                        <td>
                            <a href="<?= $record['TEST_DETAIL_URL'] ?>&PAGE=1"><?= Loc::getMessage('LEARNING_PROFILE_TRY') ?></a>
                        </td>
                    </tr>

                    </tbody>
                </table>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="title">
                <?= Loc::getMessage('LEARNING_PROFILE_NO_DATA') ?>
            </div>

        <?php endif; ?>

    <?php else: ?>

        <?php if (!empty($arResult['ATTEMPTS'])): ?>

            <div class="title">
                <?= Loc::getMessage('LEARNING_ATTEMPTS_TITLE') ?>
            </div>

            <?php foreach ($arResult['ATTEMPTS'] as $attempt): ?>

                <table class="ithive_test_result">
                    <tbody>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_DATE_END') ?>
                        </td>
                        <td>
                            <?php if (strlen($attempt['DATE_END']) > 0): ?>
                                <?php
                                $dateTimeParts = explode(':', $attempt['DATE_END']);
                                if ($dateTimeParts > 1) {
                                    echo $dateTimeParts[0].':'.$dateTimeParts[1];
                                } else {
                                    echo $attempt['DATE_END'];
                                }
                                ?>
                            <?php else: ?>
                                <?= Loc::getMessage('LEARNING_ATTEMPT_NOT_FINISHED') ?>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_TIME_DURATION') ?>
                        </td>
                        <td>
                            <?php if (strlen($attempt['DATE_END']) > 0): ?>
                                <?= CCourse::TimeToStr((MakeTimeStamp($attempt['DATE_END']) - MakeTimeStamp($attempt['DATE_START']))) ?>
                            <?php else: ?>
                                <?= Loc::getMessage('LEARNING_ATTEMPT_NOT_FINISHED') ?>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_QUESTIONS') ?>
                        </td>
                        <td>
                            <?= $attempt['QUESTIONS'] ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_SCORE') ?>
                        </td>
                        <td>
                            <?= $attempt['SCORE'] ?> / <?= $attempt['MAX_SCORE']?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_RESULT') ?>
                        </td>
                        <td>
                            <?= $attempt['COMPLETED'] === 'Y' ? GetMessage('LEARNING_PROFILE_YES') : Loc::getMessage('LEARNING_PROFILE_NO') ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <?= Loc::getMessage('LEARNING_PROFILE_MARK') ?>
                        </td>
                        <td>
                            <?= $attempt['MARK'] ? : '' ?>
                        </td>
                    </tr>

                    </tbody>
                </table>

            <?php endforeach; ?>

        <?php endif; ?>

    <?php endif; ?>

</div>

<script>
if (BX.browser.IsMobile()) {
    <?php if ($arResult['MODE'] === 'TESTS_RESULTS'): ?>
    BXMobileApp.UI.Page.TopBar.title.setText('<?=Loc::getMessage('LEARNING_ATTEMPTS_TITLE')?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=TestTable::getById($arResult['ATTEMPTS_TEST_ID'])->fetch()['NAME']?>');
    <?php else: ?>
    BXMobileApp.UI.Page.TopBar.title.setText('<?=Loc::getMessage('LEARNING_TESTS_RESULTS')?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=Loc::getMessage('LEARNING_TESTS_LIST')?>');
    <?php endif; ?>
    BXMobileApp.UI.Page.TopBar.title.show();
}
</script>