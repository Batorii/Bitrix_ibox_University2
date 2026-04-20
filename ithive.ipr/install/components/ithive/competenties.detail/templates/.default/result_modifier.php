<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

if ($fileId = $arResult['COMPETENCE']['DETAIL_PICTURE']) {
    $arResult['COMPETENCE']['DETAIL_PICTURE_SRC'] = CFile::GetPath($fileId);
}