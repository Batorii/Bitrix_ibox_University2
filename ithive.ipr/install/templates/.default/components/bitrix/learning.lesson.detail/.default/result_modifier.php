<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

$arResult["CERTIFICATE_SUCCESS"] = false;

$rsCertificate = CCertification::GetList(
    array('ID' => 'DESC'),
    array(
        'STUDENT_ID'=> $USER->GetID(),
        'ACTIVE' => 'Y',
        'COURSE_ID' => $arResult['COURSE']['COURSE_ID']
    )
);

if ($arCertificate = $rsCertificate->GetNext()) {
    $arResult["CERTIFICATE_SUCCESS"] = true;
}

if (!$arResult["CERTIFICATE_SUCCESS"]) {
    $rsUser = CUser::GetList($by, $order,
        array(
            "ID" => $USER->GetID(),
        ),
        array(
            "SELECT" => array(
                "UF_LAST_LESSONS",
            )
        )
    );

    if ($arUser = $rsUser->Fetch()) {
        $lastLessons = unserialize($arUser['UF_LAST_LESSONS']);
        $lastLessons[$arResult['COURSE']['COURSE_ID']] = $arResult['LESSON']['LESSON_ID'];

        $fields = array(
            "UF_LAST_LESSONS" => serialize($lastLessons),
        );
        $USER->Update($USER->GetID(), $fields);
    }
}
?>