<?php

namespace IPR;

use \Bitrix\Main;

/**
 * Class Normalizer
 *
 * @package IPR
 */
class Normalizer
{
    /**
     * get normalize object date
     *
     * @param string|Main\Type\Date|\DateTime $date
     * @param string $format
     *
     * @return \DateTime
     */
    public static function getNormalDate($datetime, $format = null)
    {
        if (!($datetime instanceof \DateTime))
        {
            if (!($datetime instanceof Main\Type\Date))
            {
                $datetime = new Main\Type\DateTime($datetime, $format);
            }
            $datetime = \DateTime::createFromFormat('d m Y H i s P', $datetime->format('d m Y H i s P'));
        }
        $resultDatetime = clone $datetime;
        return $resultDatetime;
    }
}
