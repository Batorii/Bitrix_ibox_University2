<?php

namespace IPR;

use \Bitrix\Main\Entity;
use Bitrix\Main\ORM;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class LearnCourseSiteTable
 *
 * @package IPR
 */
class LearnCourseSiteTable extends Entity\DataManager
{
    /**
     * get table name of learn course site
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_course_site";
    }

    /**
     * get map of learn course site table
     *
     * @return array
     *
     * format:
        [
            'ID' =>
            [
                "primary" => true,
                "autocomplete" => true,
            ]
            ...
        ]
     */
    public static function getMap()
    {
        return array(

            new Entity\IntegerField('COURSE_ID', array(
                'primary' => true,
                'autocomplete' => true
            )),
            new Entity\BooleanField('SITE_ID', array(
                'primary' => true,
                'autocomplete' => true,
                'size' => 2
            ))
        );

    }
}
