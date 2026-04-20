<?php

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Engine\Contract\Controllerable;
use IPR\API\IprTemplate\IprTemplate;
use Ipr\API\Ipr\Ipr;

class IprEditNextTemplate extends \CBitrixComponent implements Controllerable
{
    /**
     * array for check errors before include template
     *
     * @var array
     */
    private array $componentErrors;
    private array $templatesProgramTypes;
    private int $iblockIprId;

    /**
     * @param $component
     */
    public function __construct($component = null)
    {
        parent::__construct($component);

        $this->templatesProgramTypes = $this->getTemplatesProgramTypes();
        $this->iblockIprId = Option::get("ithive.ipr", "ipr_iblock_ipr");
    }

    public function configureActions()
    {
        return [];
    }

    /**
     * @param $programId
     * @param $templateId
     * @param $periodId
     * @return void
     */
    public function setNextDevelopmentTemplateAction($programId, $templateId, $periodId): void
    {
        if ((int)$templateId == 0) {
            $periodId  = '';
            $templateId = '';
        }

        CIBlockElement::SetPropertyValuesEx(
            $programId,
            $this->iblockIprId,
            ["NEXT_TEMPLATE_DEVELOPMENT" => $templateId, "NEXT_PROGRAM_DATE" => $periodId]
        );
    }

    /**
     * @param $arParams
     * @return array
     */
    public function onPrepareComponentParams($arParams): array
    {
        if (empty((int)$arParams["PROGRAM_ID"])) {
            $this->componentErrors[] = "<span style='color: red'>" . Loc::getMessage("IPR_EDIT_NEXT_TEMPLATE_ERROR_PROGRAM_ID") . "</span><br>";
        }

        return $arParams;
    }

    /**
     * @return bool
     */
    private function isErrors(): bool
    {
        if (!empty($this->componentErrors)) {
            foreach ($this->componentErrors as $errorText) {
                echo $errorText;
            }

            return true;
        }

        return false;
    }

    /**
     * @return array
     */
    private function getTemplatesProgramTypes(): array
    {
        $arResult = [];
        $propertyProgramTypes = CIBlockPropertyEnum::GetList(
            [],
            [
                "IBLOCK_ID" => Option::get("ithive.ipr", "ipr_program_templates"),
                "CODE" => ["PROGRAM_TYPE"]
            ]
        );

        while ($programType = $propertyProgramTypes->fetch()) {
            $arResult[$programType["ID"]] = [
                "ID" => $programType["ID"],
                "VALUE" => $programType["VALUE"],
                "XML_ID" => $programType["XML_ID"],
            ];
        }

        return $arResult;
    }

    /**
     * @param array $filter
     * @param array $selectFields
     * @return array
     * @throws \Bitrix\Main\LoaderException
     */
    private function getDevelopmentTemplates(array $filter = [], array $selectFields = []): array
    {
        $arDevelopmentTemplates = IprTemplate::getList($filter, $selectFields);
        $resDevelopmentTemplates = [];

        foreach ($arDevelopmentTemplates as $arDevelopmentTemplate) {

            $selected = false;
            if (!empty($this->arResult["PROGRAM_DATA"]["PROPERTY_NEXT_TEMPLATE_DEVELOPMENT_VALUE"])
                && $this->arResult["PROGRAM_DATA"]["PROPERTY_NEXT_TEMPLATE_DEVELOPMENT_VALUE"] === $arDevelopmentTemplate["ID"])
            {
                $selected = true;
            }

            $resDevelopmentTemplates[] = [
                "id" => $arDevelopmentTemplate["ID"],
                "title" => $arDevelopmentTemplate["NAME"],
                "entityId" => "next-template",
                "tabs" => "next-template",
                "selected" => $selected,
                "programTypeCode" => $this->templatesProgramTypes[$arDevelopmentTemplate["PROPERTY_PROGRAM_TYPE_ENUM_ID"]]["XML_ID"],
                "programDeadline" => $arDevelopmentTemplate["PROPERTY_DEADLINE_VALUE"]
            ];
        }

        return $resDevelopmentTemplates;
    }

    /**
     * @param array $order
     * @param array $filter
     * @param array $selectFields
     * @return array
     */
    private function getProgramData(array $order = [], array $filter = [], array $selectFields = []): array
    {
        return Ipr::getList($order, $filter, $selectFields)->fetch();
    }

    /**
     * @return array
     */
    private function getPeriodsData(): array
    {
        $valuesResult = [];
        $propertyIprDeadline = CIBlockPropertyEnum::GetList(
            ["ID" => "ASC"],
            [
                "IBLOCK_ID" => $this->iblockIprId,
                "CODE" => ["PERIOD", "PERIOD_PIS"]
            ]
        );

        while ($value = $propertyIprDeadline->fetch()) {
            if ($value["PROPERTY_CODE"] === "PERIOD") {
                $valuesResult["PROGRAM_IPR"][] = $value;
            }

            if ($value["PROPERTY_CODE"] === "PERIOD_PIS") {
                $valuesResult["PROGRAM_PIS"][] = $value;
            }
        }

        return $valuesResult;
    }

    /**
     * @return mixed|void|null
     * @throws \Bitrix\Main\LoaderException
     */
    public function executeComponent()
    {
        if (!($this->isErrors())) {

            $this->arResult["PROGRAM_DATA"] = $this->getProgramData(
                [],
                ["ID" => $this->arParams["PROGRAM_ID"]],
                ["ID", "NAME", "PROPERTY_NEXT_TEMPLATE_DEVELOPMENT", "PROPERTY_NEXT_PROGRAM_DATE"]
            );

            $this->arResult["DEVELOPMENT_TEMPLATES"] = $this->getDevelopmentTemplates(
                [],
                ["NAME", "PROPERTY_PROGRAM_TYPE", "PROPERTY_DEADLINE"]
            );

            $this->arResult["PERIODS_DATA"] = $this->getPeriodsData();

            $this->includeComponentTemplate();
        }
    }

}
