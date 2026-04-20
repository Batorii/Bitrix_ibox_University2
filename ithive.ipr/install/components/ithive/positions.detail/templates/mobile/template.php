<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
$this->addExternalCss("/bitrix/js/tasks/css/tasks.css");
$this->addExternalCss("/bitrix/components/bitrix/tasks.task/templates/.default/style.css");
$this->addExternalCss("/bitrix/css/main/bootstrap.css");
$this->addExternalCss("/bitrix/assets/ithive.ipr/fontawesome6/css/all.css");

use Bitrix\Main\UI\Extension;
use Bitrix\Main\Localization\Loc;

Extension::load("ui.buttons");

// ?????? ?????? ????????? ??? ????? ? ?????????? ?>
<style>
    .page-header {
        padding-bottom: 0;
        margin: 0;
        border-bottom: none;
    }
</style>
<?
$isBitrix24Template = (SITE_TEMPLATE_ID == "bitrix24");
$pagetitleFlexibleSpace = "lists-pagetitle-flexible-space";
$pagetitleAlignRightContainer = "lists-align-right-container";
if ($isBitrix24Template) {
	$bodyClass = $APPLICATION->GetPageProperty("BodyClass");
	$APPLICATION->SetPageProperty("BodyClass", "pagetitle-toolbar-field-view");
	$this->SetViewTarget("inside_pagetitle");
	$pagetitleFlexibleSpace = "";
	$pagetitleAlignRightContainer = "";
} elseif (!IsModuleInstalled("intranet")) {
	$APPLICATION->SetAdditionalCSS("/bitrix/js/lists/css/intranet-common.css");
} ?>
<div class="pagetitle-container pagetitle-flexible-space <?= $pagetitleFlexibleSpace ?>">

</div>
<?
if ($isBitrix24Template) {
	$this->EndViewTarget();
}
?>
<div class="position-page">
	<?php if (!empty($arResult['POSITION'])): ?>
        <!--???? ???????? ???????-->
        <div class="position-detail-description">
            <div class="position-picture"><img
                        src="<?= ($arResult['POSITION']['DETAIL_PICTURE']) ? CFile::GetPath($arResult['POSITION']['DETAIL_PICTURE']) : (($arResult['POSITION']['PREVIEW_PICTURE']) ? CFile::GetPath($arResult['POSITION']['PREVIEW_PICTURE']) : ''); ?>"
                        alt="position_pic">
            </div>
            <div class="position-content">
                <div class="position-detail-description-icon"></div>
                <div class="position-details">
                    <div class="position-description">
						<?= ($arResult['POSITION']['DETAIL_TEXT']) ?: (($arResult['POSITION']['PREVIEW_TEXT'])); ?>
                    </div>
                    <div class="position-users">
						<?php foreach ($arResult['USERS'] as $name => $type): ?>
							<?php if ($type['COUNT'] > 0): ?>
                                <div><?= $type['LABEL'] ?>
                                    <a href='/mobile/university/ipr_positions_users.php?position_id=<?=$arResult['POSITION']['ID']?>&type=<?=$name?>'><?= $type['COUNT'] ?></a></span>
                                </div>
							<?php endif; ?>
						<?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
	<?php endif; ?>
    <!--???? ???????????-->
	<?php if (!empty($arResult['COMPETENCIES'])) : ?>
        <div class="position-competencies" id="position-competencies">
            <div class="position-competencies-header">
                <div class="position-competencies-detail-description-icon"></div>
                <div class="position-title"><?= Loc::getMessage('COMPETENCIES') ?></div>
                <div class="reference"
                     title="<?= Loc::getMessage('COMPETENCIES_REFERENCE') ?>">
                </div>
            </div>
            <div class="filters-need" id="competencies-filters">
				<?php if ($arResult['COMPETENCIES_FILTER_NEED']['REQUIRED']): ?>
                    <div class="competency-filter-required filter-baloon _active_baloon"
                         data-parent="position-competencies"
                         data-need="required"><?= Loc::getMessage('REQUIRED'); ?>
                    </div>
				<?php endif; ?>
				<?php if ($arResult['COMPETENCIES_FILTER_NEED']['RECOMMENDED']): ?>
                    <div class="competency-filter-recommended filter-baloon _active_baloon"
                         data-parent="position-competencies"
                         data-need="recommended"><?= Loc::getMessage('RECOMMENDED'); ?>
                    </div>
				<?php endif; ?>
            </div>
            <div class="competencies-list" id="competencies-list">
				<?php foreach ($arResult['COMPETENCIES'] as $COMPETENCY): ?>
                    <div class="competency-block"
                         data-type-required="<?= ($COMPETENCY['REQUIRED']) ? 'Y' : 'N' ?>"
                         data-type-recommended="<?= ($COMPETENCY['RECOMMENDED']) ? 'Y' : 'N' ?>"
                         data-type-section="<?= $COMPETENCY['SECTION'] ?: '' ?>">
                        <div class="competency-header">
                            <div class="_left">
                                <div class="marks-block">
                                    <div class="competency-icon"></div>
	                                <?php if ($arResult['ASSESSMENT_360']): ?>
                                    <div class="marks">
                                        <div class="user-marks"
                                             data-user-mark="<?= $COMPETENCY['MARKS']['USER'] ?>">
		                                    <?php if ($COMPETENCY['MARKS']['USER'] != 0): ?>
			                                    <?= $COMPETENCY['MARKS']['USER'] ?>
		                                    <?php elseif ($COMPETENCY['MARKS']['REQUIRED'] != 0): ?>
			                                    <?= '-'?>
		                                    <?php else: ?>
			                                    <?= ''?>
		                                    <?php endif; ?>
                                        </div>
                                        <span>
                                            <?= ($COMPETENCY['MARKS']['USER'] != 0 || $COMPETENCY['MARKS']['REQUIRED'] != 0) ? '/' : '' ?>
                                        </span>
                                        <div class="required-marks"
                                             data-required-mark="<?= ($COMPETENCY['MARKS']['REQUIRED']) ?>">
		                                    <?php if ($COMPETENCY['MARKS']['REQUIRED'] != 0): ?>
			                                    <?= $COMPETENCY['MARKS']['REQUIRED'] ?>
		                                    <?php elseif ($COMPETENCY['MARKS']['USER'] != 0): ?>
			                                    <?= '-'?>
		                                    <?php else: ?>
			                                    <?= ''?>
		                                    <?php endif; ?>
                                        </div>
	                                    <?php endif; ?>
                                    </div>
                                </div>
                                <div class="competency-title"><?= $COMPETENCY['NAME'] ?></div>
                            </div>
                            <div class="_right">
                                <a href="<?= $COMPETENCY['DETAIL_PAGE_URL'] ?>">
                                    <div class="competency-link"></div>
                                </a>
                                <div class="competency-arrow"
                                     style="<?= (empty($COMPETENCY['INDICATORS'])) ? 'visibility: hidden;' : '' ?>"></div>
                            </div>
                        </div>
						<?php if ($COMPETENCY['INDICATORS']): ?>
                            <div class="competency-indicators">
                                <div class="competency-indicators-list">
									<?php foreach ($COMPETENCY['INDICATORS'] as $INDICATOR): ?>
                                        <div class="competency-indicator">
                                            <div class="competency-indicator-mark">
                                                <div class="competency-indicator-icon"></div>
                                                <div class="competency-indicator-marks">
                                                <span class="indicator-user"
                                                      data-user-mark="<?= ($INDICATOR['WEIGHT']['USER']) ?: 0 ?>"><?= ($INDICATOR['WEIGHT']['USER']) ?: '-' ?></span>
                                                    <span>/</span>
                                                    <span class="indicator-assessment"
                                                          data-required-mark="<?= ($INDICATOR['WEIGHT']['REQUIRED']) ?: 0 ?>"><?= ($INDICATOR['WEIGHT']['REQUIRED']) ?: '-' ?></span>
                                                </div>
                                            </div>
                                            <div class="competency-indicator-description">
												<?php if ($INDICATOR['NAME']): ?>
                                                    <div class="competency-indicator-title"><?= $INDICATOR['NAME'] ?></div>
												<?php endif; ?>
                                            </div>
                                        </div>
									<?php endforeach; ?>
                                </div>
                            </div>
						<?php endif; ?>
                    </div>
				<?php endforeach; ?>
            </div>
        </div>
	<?php endif; ?>
	<?php if (!empty($arResult['DEVELOPING_ACTIONS'])): ?>
        <div class="developing-actions" id="developing-actions">
            <div class="developing-actions-header">
                <div class="developing-actions-icon"></div>
                <div class="position-title"><?= Loc::getMessage('DEVELOPING_ACTIONS') ?></div>
                <div class="reference"
                     title="<?= Loc::getMessage('DEVELOPING_ACTIONS_REFERENCE') ?>">
                </div>
            </div>
            <div class="developing-actions-filters">
                <div class="developing-actions-necessity">
					<?php if ($arResult['DEVELOPING_ACTIONS_FILTER_NEED']['REQUIRED']): ?>
                        <div class="developing-actions-required filter-baloon _active_baloon"
                             data-parent="developing-actions"
                             data-need="required"><?= Loc::getMessage('REQUIRED'); ?>
                        </div>
					<?php endif; ?>
					<?php if ($arResult['DEVELOPING_ACTIONS_FILTER_NEED']['RECOMMENDED']): ?>
                        <div class="developing-actions-recommended filter-baloon _active_baloon"
                             data-parent="developing-actions"
                             data-need="recommended"><?= Loc::getMessage('RECOMMENDED'); ?>
                        </div>
					<?php endif; ?>
                </div>
                <span class="actions-filters-line"></span>
                <div class="developing-actions-type">
                    <div class="developing-actions-all filter-baloon _active_baloon" data-parent="developing-actions"
                         data-type="all"><?= Loc::getMessage('ALL_COMP') ?>
                    </div>
					<?php if ($arResult['DEVELOPING_ACTIONS_FILTER_TYPE']['COURSES']): ?>
                        <div class="developing-actions-courses filter-baloon _active_baloon"
                             data-parent="developing-actions"
                             data-type="COURSE"><?= Loc::getMessage('COURSES') ?>
                        </div>
					<?php endif; ?>
					<?php if ($arResult['DEVELOPING_ACTIONS_FILTER_TYPE']['BOOKS']): ?>
                        <div class="developing-actions-books filter-baloon _active_baloon"
                             data-parent="developing-actions"
                             data-type="BOOK"><?= Loc::getMessage('BOOKS') ?>
                        </div>
					<?php endif; ?>
                </div>
            </div>
            <div class="developing-actions-list">
				<?php foreach ($arResult['DEVELOPING_ACTIONS'] as $DEVELOPING_ACTION): ?>
                    <div class="developing-action-block <?=($DEVELOPING_ACTION['OUT_OF_TIME']?'action-out-of-time':'')?>"
                         data-type-required="<?= ($DEVELOPING_ACTION['REQUIRED']) ? 'Y' : 'N' ?>"
                         data-type-recommended="<?= ($DEVELOPING_ACTION['RECOMMENDED']) ? 'Y' : 'N' ?>"
                         data-type="<?= ($DEVELOPING_ACTION['TYPE']) ?: '' ?>"
                    >
                        <div class="developing-action-picture">
                            <picture>
                                <img src="<?= ($DEVELOPING_ACTION['DETAIL_PICTURE']) ? CFile::GetPath($DEVELOPING_ACTION['DETAIL_PICTURE']) :
									(($DEVELOPING_ACTION['PREVIEW_PICTURE']) ? CFile::GetPath($DEVELOPING_ACTION['PREVIEW_PICTURE']) : '') ?>"
									<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? 'style="border-radius: 10px"' : '' ?>
                                     alt="img">
                                <span class="action-picture-label">
                            <?= Loc::getMessage($DEVELOPING_ACTION['TYPE']) ?>
                            </span>
                            </picture>
                        </div>
                        <div class="developing-action-description">

                            <div class="developing-action-header">
								<?= $DEVELOPING_ACTION['NAME'] ?>
                            </div>
	                        <?php if (!$DEVELOPING_ACTION['OUT_OF_TIME']): ?>
                            <div class="developing-action-details">
								<?= ($DEVELOPING_ACTION['PREVIEW_TEXT']) ?: ($DEVELOPING_ACTION['DETAIL_TEXT']) ?: Loc::getMessage('NO_DETAILS'); ?>
                            </div>
                            <?php endif; ?>
                            <div class="developing-action-controls">
								<?php if ($DEVELOPING_ACTION['TIME_TO_FINISH']): ?>
                                    <div class="developing-action-time <?= ($DEVELOPING_ACTION['OUT_OF_TIME']) ? 'developing-action-time-danger' : ''?>">
                                        <div class="calendar-icon"></div>
										<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('WILL_COMPLETE_TO') :
											(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('WILL_READ_TO') : '') ?>
                                        <span class="date"><?= $DEVELOPING_ACTION['TIME_TO_FINISH'] ?></span>
                                    </div>
                                    <a href="<?=
									($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? '/mobile/university/learning/course.php?COURSE_ID=' . $DEVELOPING_ACTION['ID'] . '&INDEX=Y' :
										(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? '/mobile/library/' . $DEVELOPING_ACTION['ID'] . '/' : '')
									?>">
                                        <button class="ui-btn <?= ($DEVELOPING_ACTION['OUT_OF_TIME']) ? 'ui-btn-danger':'ui-btn-primary'?>">

											<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('COMPLETE') :
												(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('READ') : '') ?>
                                        </button>

                                    </a>

								<?php else: ?>
                                    <a href="<?=
									($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? '/mobile/university/learning/course.php?COURSE_ID=' . $DEVELOPING_ACTION['LINKED_LESSON_ID'] . '&INDEX=Y' :
										(($DEVELOPING_ACTION['TYPE'] === 'BOOKS') ? '/mobile/library/' . $DEVELOPING_ACTION['ID'] . '/' : '')
									?>">

                                        <button class="ui-btn ui-btn-primary">
											<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('OPEN') :
												(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('READ') : '') ?>
                                        </button>
                                    </a>
                                    <!--                                <button class="ui-btn ui-btn-light-border">-->
                                    <!--                                    <a href="">-->
                                    <!--										--><?php //= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('WILL_COMPLETE') :
//											(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('WILL_READ') : '') ?>
                                    <!--                                    </a>-->
                                    <!--                                </button>-->
								<?php endif; ?>
                            </div>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>
        </div>
	<?php else: ?>
        <div class="developing-actions">
            <div class="developing-actions-header">
                <div class="developing-actions-icon"></div>
                <h3><?= Loc::getMessage('DEVELOPING_ACTIONS_NOT_EXIST') ?></h3>
            </div>
        </div>
	<?php endif; ?>
</div>
<script type="text/javascript">
    BXMobileApp.UI.Page.TopBar.title.setText('<?=$arResult['POSITION']['NAME']?>');
    BXMobileApp.UI.Page.TopBar.title.setDetailText('<?=GetMessage("POSITIONS")?>');
    BXMobileApp.UI.Page.TopBar.title.show();
</script>