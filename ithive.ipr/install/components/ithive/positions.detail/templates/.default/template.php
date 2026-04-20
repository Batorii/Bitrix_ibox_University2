<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @global array $arResult
 */

use Bitrix\Main;
use Bitrix\Main\Localization\Loc;
use \Bitrix\UI\Toolbar\Facade\Toolbar;
use Bitrix\Main\UI\Extension;

Extension::load("ui.buttons");
CJSCore::init('sidepanel');

$APPLICATION->SetAdditionalCSS('intranet');

if (isset($_REQUEST["IFRAME"]) && $_REQUEST["IFRAME"] === "Y") {
	$isInFrame = true;
}
if (!empty($arResult['POSITION']['NAME']))
	$APPLICATION->SetTitle($arResult['POSITION']['NAME']);

if ($arResult['CAN_EDIT'])
	Toolbar::addButton($arResult['TOOLBAR']['BUTTONS']['EDIT']);

Toolbar::addButton($arResult['TOOLBAR']['BUTTONS']['TO_LIST']);
?>
<div class="position-page">
	<?php if ($arResult['POSITION']['DO_NOT_SHOW'] !== 'Y'): ?>
        <!--Блок описание Позиции-->
        <div class="position-detail-description">
            <div class="position-detail-description-icon"></div>
            <div class="position-content">
                <div class="position-description">
					<?= ($arResult['POSITION']['DETAIL_TEXT']) ?: (($arResult['POSITION']['PREVIEW_TEXT'])); ?>
                </div>
                <div class="position-users">
					<?php foreach ($arResult['USERS'] as $name => $type): ?>
						<?php if ($type['COUNT'] > 0): ?>
                            <div><?= $type['LABEL'] ?>
                                <span onclick="
                                BX.SidePanel.Instance.open(
                                '/bitrix/tools/ithive.ipr/inlcude_component_positions_users.php?position_id=<?=$arResult['POSITION']['ID']?>&type=<?=$name?>',
                                {
                                requestMethod: 'post',
                                cacheable: true,
                                width: 750,
                                });"><a><?= $type['COUNT'] ?></a></span>
                            </div>
						<?php endif; ?>
					<?php endforeach; ?>
                </div>
            </div>
            <?php if ($arResult['POSITION']['DETAIL_PICTURE'] || $arResult['POSITION']['PREVIEW_PICTURE']): ?>
            <?php $picture = ($arResult['POSITION']['DETAIL_PICTURE']) ?: $arResult['POSITION']['PREVIEW_PICTURE']?>
            <div class="position-picture"><img
                        src="<?= CFile::GetPath($picture); ?>"
                        alt="position_pic">
            </div>
            <?php endif; ?>
        </div>
	<?php endif; ?>
    <!--Блок Компетенции-->
	<?php if (!empty($arResult['COMPETENCIES'])) : ?>
        <div class="position-competencies" id="position-competencies">
            <div class="position-competencies-header">
                <div class="_left">
                    <div class="position-competencies-detail-description-icon"></div>
                    <h2><?= Loc::getMessage('COMPETENCIES') ?></h2>
                    <div class="reference"
                         title="<?= Loc::getMessage('COMPETENCIES_REFERENCE') ?>">
                    </div>
                </div>
                <div class="_right">
					<?php if ($arResult['COMPETENCIES_FILTER']) : ?>
                        <div class="competencies-filters-list">
                            <div class="competencies-filter _chosen-filter"
                                 data-competence-filter="all">
								<?= Loc::getMessage('ALL') ?>
                            </div>
							<?php foreach ($arResult['COMPETENCIES_FILTER'] as $FILTER): ?>
                                <div class="competencies-filter" data-competence-filter="<?= $FILTER['NAME'] ?>">
									<?= $FILTER['NAME'] ?>
                                    <span class="sections-count"><?= ($FILTER['COUNT']) ?></span>
                                </div>
							<?php endforeach; ?>
                        </div>
					<?php endif; ?>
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
                        <div class="competency-header _competency-border">
                            <div class="_left">
                                <div class="competency-indicator-marks">
                                    <div class="competency-icon">
                                    </div>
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
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <h4><?= $COMPETENCY['NAME'] ?></h4>
                            </div>
                            <div class="_right">
                                <a href="<?= $COMPETENCY['DETAIL_PAGE_URL'] ?>">
                                    <div class="competency-link"></div>
                                </a>
                                <div class="competency-arrow"
                                     style="<?= (empty($COMPETENCY['INDICATORS'])) ? 'visibility: hidden;' : '' ?>">
                                </div>
                            </div>
                        </div>
						<?php if ($COMPETENCY['INDICATORS']): ?>
                            <div class="competency-indicators">
                                <div class="competency-indicators-list">
									<?php foreach ($COMPETENCY['INDICATORS'] as $INDICATOR): ?>
                                        <div class="competency-indicator">
                                            <div class="competency-indicator-mark">
                                                <div class="competency-indicator-icon"></div>
	                                            <?php if ($arResult['ASSESSMENT_360']): ?>
                                                <div class="competency-indicator-marks">
                                                <span class="indicator-user"
                                                      data-user-mark="<?= ($INDICATOR['WEIGHT']['USER']) ?: 0 ?>"><?= ($INDICATOR['WEIGHT']['USER']) ?: '-' ?></span>
                                                    <span>/</span>
                                                    <span class="indicator-assessment"
                                                          data-required-mark="<?= ($INDICATOR['WEIGHT']['REQUIRED']) ?: 0 ?>"><?= ($INDICATOR['WEIGHT']['REQUIRED']) ?: '-' ?></span>
                                                </div>
                                                <?php endif; ?>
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
                <h3><?= Loc::getMessage('DEVELOPING_ACTIONS') ?></h3>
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
                <div class="actions-filters-line"></div>
                <div class="developing-actions-type">
                    <div class="developing-actions-all filter-baloon _active_baloon"
                         data-parent="developing-actions"
                         data-type="all"><?= Loc::getMessage('ALL_COMP') ?>
                    </div>
					<?php if ($arResult['DEVELOPING_ACTIONS_FILTER_TYPE']['COURSES']): ?>
                        <div class="developing-actions-courses filter-baloon _active_baloon"
                             data-parent="developing-actions"
                             data-type="COURSE"><?= Loc::getMessage('COURSES') ?>
                        </div>
					<?php endif; ?>
					<?php if ($arResult['DEVELOPING_ACTIONS_FILTER_TYPE']['BOOK']): ?>
                        <div class="developing-actions-books filter-baloon _active_baloon"
                             data-parent="developing-actions"
                             data-type="BOOK"><?= Loc::getMessage('BOOK') ?>
                        </div>
					<?php endif; ?>
                </div>
            </div>
            <div class="developing-actions-list">
				<?php foreach ($arResult['DEVELOPING_ACTIONS'] as $DEVELOPING_ACTION): ?>
                    <div class="developing-action-block"
                         data-type-required="<?= ($DEVELOPING_ACTION['REQUIRED']) ? 'Y' : 'N' ?>"
                         data-type-recommended="<?= ($DEVELOPING_ACTION['RECOMMENDED']) ? 'Y' : 'N' ?>"
                         data-type="<?= ($DEVELOPING_ACTION['TYPE']) ?: '' ?>">
                        <div class="developing-action-description">
                            <div class="developing-action-header">
								<?= $DEVELOPING_ACTION['NAME'] ?>
                            </div>
                            <div class="developing-action-details">
								<?= ($DEVELOPING_ACTION['PREVIEW_TEXT']) ?: ($DEVELOPING_ACTION['DETAIL_TEXT']) ?: Loc::getMessage('NO_DETAILS'); ?>
                            </div>
                            <div class="developing-action-controls">
								<?php if ($DEVELOPING_ACTION['TIME_TO_FINISH']): ?>
                                    <a href="<?=
									($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? '/university/learning/course.php?COURSE_ID=' . $DEVELOPING_ACTION['ID'] . '&INDEX=Y' :
										(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? '/library/' . $DEVELOPING_ACTION['ID'] . '/' : '')
									?>">
                                        <button class="ui-btn ui-btn-primary">
											<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('COMPLETE') :
												(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('READ') : '') ?>
                                        </button>
                                    </a>
                                    <div class="developing-action-time">
                                        <div class="calendar-icon"></div>
										<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('WILL_COMPLETE_TO') :
											(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('WILL_READ_TO') : '') ?>
                                        <span class="date"><?= $DEVELOPING_ACTION['TIME_TO_FINISH'] ?></span>
                                    </div>
								<?php else: ?>
                                    <a href="<?=
									($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? '/university/learning/course.php?COURSE_ID=' . $DEVELOPING_ACTION['ID'] . '&INDEX=Y' :
										(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? '/library/' . $DEVELOPING_ACTION['ID'] . '/' : '')
									?>">
                                        <button class="ui-btn ui-btn-primary">
											<?= ($DEVELOPING_ACTION['TYPE'] === 'COURSE') ? Loc::getMessage('OPEN') :
												(($DEVELOPING_ACTION['TYPE'] === 'BOOK') ? Loc::getMessage('READ') : '') ?>
                                        </button>
                                    </a>
								<?php endif; ?>
                            </div>
                        </div>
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
                    </div>
				<?php endforeach; ?>
            </div>
        </div>
	<?php endif; ?>
</div>
<script>
</script>