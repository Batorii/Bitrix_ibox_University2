<?php

namespace IPR;

use Bitrix\Main\ORM;
use Bitrix\Main\Entity;
use Bitrix\Main\ORM\Fields\Relations\Reference;
use Bitrix\Main\ORM\Query\Join;

/**
 * Class AnalyticsCourseTable
 *
 * @package IPR
 */
class AnalyticsCourseTable extends Entity\DataManager
{
    /**
     * get table name of learn attempts
     *
     * @return string
     */
    public static function getTableName()
    {
        return "b_learn_attempt";
    }

    /**
     * get map of learn attempts table
     *
     * @return array
     *
     * format:
        [
            'ID' =>
            [
                'primary' => true,
                'autocomplete' => true,
            ]
            ...
        ]
     */
    public static function getMap()
    {
        return array(

            new Entity\IntegerField('ID', array(
                'primary' => true,
                'autocomplete' => true
            )),

            new Entity\IntegerField('TEST_ID'),

            new Entity\IntegerField('STUDENT_ID'),

            new Entity\DatetimeField('DATE_START'),

            new Entity\DatetimeField('DATE_END'),

            new Entity\StringField('STATUS'),

            new Entity\StringField('COMPLETED'),

            new Entity\IntegerField('SCORE'),

            new Entity\IntegerField('MAX_SCORE'),

            new Entity\IntegerField('QUESTIONS'),

            new Reference('TEST', \IPR\LearnTestTable::class, Join::on('this.TEST_ID', 'ref.COURSE_ID')),


        );


    }
}
