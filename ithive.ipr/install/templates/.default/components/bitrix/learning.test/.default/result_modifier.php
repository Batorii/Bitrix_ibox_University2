<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/**
 *@var $arParams
 */

$arResult['CUSTOM_TYPE'] = '';

if (\Bitrix\Main\Loader::includeModule('ithive.ipr')) {
    $qestionId = $arResult['QUESTION']['ID'];

    $res = \IPR\QuestionTable::getList(['filter' => ['=QUESTION_ID' => $qestionId]]);

    if ($arRes = $res->fetch()) {
        $arResult['CUSTOM_TYPE'] = $arRes['QUESTION_TYPE'];

        $ipr = new IthiveiprInclude;

        $answers = $arResult['QUESTION']['ANSWERS'];

        if ($arRes['QUESTION_TYPE'] === $ipr::$QUESTION_TYPE_IMAGE) {
            foreach ($arResult['QUESTION']['ANSWERS'] as &$answer) {
                $res = \Ipr\AnswerTable::getList(['filter' => ['=ANSWER_ID' => $answer['ID']]]);

                if ($arRes = $res->fetch()) {
                    if ($arRes['FILE_ONE_ID']) {
                        $arFile = CFile::ResizeImageGet(
                            $arRes['FILE_ONE_ID'],
                            ["width" => 300, "height" => 300],
                            BX_RESIZE_IMAGE_PROPORTIONAL,
                            true, false, false, 85
                        );

                        $answer['IMAGE'] = $arFile;
                    }
                }
            }
        } elseif ($arRes['QUESTION_TYPE'] === $ipr::$QUESTION_TYPE_MATCH_TEXT) {
            foreach ($arResult['QUESTION']['ANSWERS'] as &$answer) {
                $res = \Ipr\AnswerTable::getList(['filter' => ['=ANSWER_ID' => $answer['ID']]]);

                if ($arRes = $res->fetch()) {
                    $answer['ANSWER_ORIGINAL'] = $answer['ANSWER'];
                    $answer['ANSWER'] = $arRes['DESC_INPUT'];
                }
            }
        } elseif ($arRes['QUESTION_TYPE'] === $ipr::$QUESTION_TYPE_MATCH_IMAGE) {
            foreach ($arResult['QUESTION']['ANSWERS'] as &$answer) {
                $res = \Ipr\AnswerTable::getList(['filter' => ['=ANSWER_ID' => $answer['ID']]]);

                if ($arRes = $res->fetch()) {
                    if ($arRes['FILE_TWO_ID']) {
                        $arFile = CFile::ResizeImageGet(
                            $arRes['FILE_TWO_ID'],
                            ["width" => 300, "height" => 300],
                            BX_RESIZE_IMAGE_PROPORTIONAL,
                            true, false, false, 85
                        );

                        $answer['IMAGE'] = $arFile;
                    }
                }
            }
        }
		if (in_array($arResult['CUSTOM_TYPE'], [$ipr::$QUESTION_TYPE_MATCH_IMAGE, $ipr::$QUESTION_TYPE_MATCH_TEXT]))
		{
//при включенном случайном порядке ответов, должны перемешиваться варианты ответов (справа)
			$arResult['RANDOM'] = array_keys($arResult["QUESTION"]["ANSWERS"]);
			if ($arResult['TEST']['RANDOM_ANSWERS'] === 'Y')
			{
				shuffle($arResult['RANDOM']);
			}

//При этом в любом случае текст слева должен идти в том порядке, что задан в вопросе
// (особенность типа сортировки)
			$sort = array_column($arResult["QUESTION"]["ANSWERS"], 'SORT');
			if ($arResult["QUESTION"]["ANSWERS"])
			{
				array_multisort($sort, $arResult["QUESTION"]["ANSWERS"]);
			}
		}
	}

    $attempList = CTestAttempt::GetList(
        ['ID' => 'DESC'],
        [
            'TEST_ID'    => $arParams["TEST_ID"],
            'STUDENT_ID' => \Bitrix\Main\Engine\CurrentUser::get()->getId(),
            'STATUS'     => 'B',
            'DATE_END'   => '',
        ],
        ['ID'],
        false
    );
    $lastAttemps = [];
    if ($attemp = $attempList->GetNext()) {
        $lastAttemps[] = $attemp['ID'];
    }

    $rsAttempt = new CTestAttempt();
    if (count($lastAttemps) > 1) {
        unset($lastAttemps[0]);
        foreach ($lastAttemps as $lastAttemp) {
            $rsAttempt::Delete($lastAttemp);
        }

    }
}
