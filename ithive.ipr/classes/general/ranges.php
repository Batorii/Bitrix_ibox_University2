<?php

namespace IPR;

use \Bitrix\Main;

/**
 * Class Ranges
 *
 * @package IPR
 */
class Ranges
{

    /**
     * get period between 2 dates
     *
     * @param $dateMin
     * @param $dateMax
     * @param null $format
     * @param string $interval
     *
     * @return array
     *
     * format:
        [
            [
                'date' => '2023-05-15 16:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getPeriod($dateMin, $dateMax, $format = null, $interval = 'P1D')
    {
        $step = new \DateInterval($interval);
        $dateMin = Normalizer::getNormalDate($dateMin, $format);
        $dateMax = Normalizer::getNormalDate($dateMax, $format);

        do
        {
            $ret[] = clone $dateMin;
            $dateMin->add($step);
        }
        while ($dateMin <= $dateMax);

        return $ret;
    }

    /**
     * get range of date
     *
     * @param $rangeType
     * @param $date
     * @param null $format
     *
     * @return mixed
     *
     * format:
        [
            [
                'date' => '2023-05-15 16:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-05-21 16:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getRange($rangeType, $date, $format = null)
    {
        $method = 'get' . ucfirst($rangeType) . 'Range';
        if ($rangeType === 'two_weeks')
        {
            $method = 'getTwoWeeksRange';
        }
        if (!method_exists(static::class, $method))
        {
            throw new Main\ArgumentException(sprintf('Unknown range type "%s"', $rangeType), 'rangeType');
        }

        $date = Normalizer::getNormalDate($date, $format);

        return call_user_func_array([static::class, $method], [$date]);
    }

    /**
     * get week range of date
     *
     * @param \DateTime|Main\Type\Date $date
     *
     * @return array
     *
     * format:
        [
            [
                'date' => '2023-05-15 16:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-05-21 16:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getWeekRange($date)
    {
        $dateStart = clone $date;
        $dateStart->modify('monday this week');

        $dateEnd = clone $date;
        $dateEnd->modify('sunday this week');

        return [
            $dateStart,
            $dateEnd,
        ];
    }

    /**
     * get month range of date
     *
     * @param \DateTime|Main\Type\Date $date
     *
     * @return array
     *
     * format:
        [
            [
                'date' => '2023-05-01 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-05-31 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getMonthRange($date)
    {
        return [
            Normalizer::getNormalDate($date->format('01.m.Y'), 'd.m.Y'),
            Normalizer::getNormalDate($date->format('t.m.Y'), 'd.m.Y'),
        ];
    }

    /**
     * get quarter range of date
     *
     * @param \DateTime|Main\Type\Date $date
     * @param null $quarter
     * @return \DateTime[]
     *
     * format:
        [
            [
                'date' => '2023-04-01 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-30-06 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getQuarterRange($date, $quarter = null)
    {
        if ($quarter === null)
        {
            $quarter = intval(((int)$date->format('n') + 2) / 3);
        }

        $ranges = [
            1 => ['01.01', '31.03'],
            2 => ['01.04', '30.06'],
            3 => ['01.07', '30.09'],
            4 => ['01.10', '31.12'],
        ];

        return [
            Normalizer::getNormalDate($ranges[$quarter][0] . $date->format('Y'), 'd.m.Y'),
            Normalizer::getNormalDate($ranges[$quarter][1] . $date->format('Y'), 'd.m.Y'),
        ];
    }

    /**
     * get half year range of date
     *
     * @param \DateTime|Main\Type\Date $date
     * @return \DateTime[]
     *
     * format:
        [
            [
                'date' => '2022-12-01 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-05-31 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getHalfYearRange($date = null)
    {
        if ($date === null) {
            $startDate = strtotime(date('d.m.Y', time()).' -5 months');
        } else {
            $startDate = strtotime($date->format('d.m.Y').' -5 months');
        }

        return [
            Normalizer::getNormalDate('01.'.date('m.Y',$startDate), 'd.m.Y'),
            Normalizer::getNormalDate( date('t.m.Y', time()), 'd.m.Y'),
        ];
    }

    /**
     * get year range of date
     *
     * @param Main\Type\Date $date
     * @return array
     *
     * format:
        [
            [
                'date' => '2023-01-01 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-12-31 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     */
    public static function getYearRange($date)
    {
        return [
            Normalizer::getNormalDate('01.01.' . $date->format('Y'), 'd.m.Y'),
            Normalizer::getNormalDate('31.12.' . $date->format('Y'), 'd.m.Y'),
        ];
    }

    /**
     * get two week range of date
     *
     * @param Main\Type\Date $date
     * @return array
     *
     * format:
        [
            [
                'date' => '2023-05-15 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ],
            [
                'date' => '2023-05-29 00:00:00.000000',
                'timezone_type' => 1,
                'timezone' => '+03:00'
            ]
        ]
     *
     * @throws \Exception
     */
    public static function getTwoWeeksRange($date = null)
    {
        if (!$date)
        {
            $date = Main\Type\Date::createFromPhp(new \DateTime('first day of this month'));
        }
        $from = $date;
        $to = clone $date;
        $to->add(new \DateInterval('P14D'));
        return [
            $from,
            $to,
        ];
    }
}
