<? /** @noinspection PhpUnused */
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponent $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */


use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use \Bitrix\Main\Error;
use Bitrix\Main\Type\DateTime;
use IPR\CourcesRatingTable;
use IPR\API\Course\Course;

Loc::loadMessages(__FILE__);

class CoursesRating extends CBitrixComponent implements Controllerable
{
	public function executeComponent()
	{
		$this->errors = new ErrorCollection();


		if (!Loader::includeModule('ithive.ipr'))
		{
			$this->errors->setError(new Error(Loc::getMessage('MODULE_NOT_INSTALLED', array('#MODULE_ID#' => 'ithive.workplaces'))));
			return;
		}
		$this->arResult = $this->getRating($this->arParams['COURSE_ID']);

        $this->arResult['COURSE_NAME'] = self::getCourseName($this->arParams['COURSE_ID']);
		if (!$this->errors->isEmpty())
		{
			$this->printErrors();
		} else
		{
			$this->includeComponentTemplate();
		}
	}

    /**
     * @param $courseId
     * @return string
     * @throws \Bitrix\Main\LoaderException
     */
    public static function getCourseName($courseId)
    {
        $courseName = "";
        if (Loader::IncludeModule("learning")) {
            $rows = CCourse::GetByID($courseId);
            if ($row = $rows->GetNext()) {
                $courseName = $row['NAME'];
            }
        }

        return $courseName;
    }
	/**
	 *
	 * @noinspection PhpUndefinedFieldInspection
	 */
	protected function printErrors()
	{
		foreach ($this->errors as $error)
		{
			ShowError($error->getMessage());
		}
	}

	/**
	 * @return array
	 */
	public function configureActions(): array
	{

		return [
			'toVote' => [
				'prefilters' => [],
			],
		];
	}

	public function toVoteAction($score, $user, $course)
	{
		$arFields=[
			'USER_ID' => $user,
			'COURSE_ID'=>$course,
			'SCORE'=>$score,
			'VOTING_DATE'=>DateTime::createFromTimestamp(time())
		];
		$arFilter = [
			'USER_ID' => $arFields['USER_ID'],
			'COURSE_ID'=>$arFields['COURSE_ID'],
		];
		$vote = CourcesRatingTable::getRow(
			[
				'filter' => $arFilter
			]);
		if(is_array($vote)){
			CourcesRatingTable::update($vote['ID'], $arFields);
		} else {
			CourcesRatingTable::add($arFields);
		}
		return $this->getRating($arFields['COURSE_ID']);
	}

	public function getRating($course){
		$count=0;
		$score=0;
		$arFilter=[
			'COURSE_ID'=>$course,
		];
        if ($this->arParams['SINGLE_VOTE'] === 'Y') {
            $arFilter['USER_ID'] = $GLOBALS['USER']->GetId();
        }
		$arSelect=[
			'SCORE'
		];
		$rsData=CourcesRatingTable::getList([
			'filter'=>$arFilter,
			'select'=>$arSelect,
		]);
		while ($vote=$rsData->fetch()){
			$count++;
			$score+=$vote['SCORE'];
		}
		$percent=($score>0&&$count>0)?($score/$count)*20:0;
		return [
			'PERCENT'=>$percent,
			'COUNT'=>$count
		];
	}

}