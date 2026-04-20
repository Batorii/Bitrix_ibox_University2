<?php

namespace IPR\Helpers;

use Bitrix\Main\Config\Option;

/**
 * There are 2 ways to use methods of this class:
 * <ul>
 *  <li>Pass an array of the following form to the method parameters ['#URL_TEMPLATE_KEY#' => &lt;URL_TEMPLATE_VALUE&gt;]</li>
 *  <li>pass an integer value, where only 1 parameter is specified in the url template</li>
 * </ul>
 *
 * @method static ontheplaceList()
 * @method static ontheplaceDetail(int $id)
 * @method static ontheplaceEdit(int $id)
 * @method static ontheplaceRemove(int $id)
 *
 * @method static competencyDetail(int $id)
 *
 * @method static iprDetail($params)
 *
 * @method static userDetail($id)
 * 
 * @method static events()
 * @method static eventsOffers()
 * @method static eventsCalendar()
 * @method static eventsDetail()
 * @method static eventsEdit()
 * @method static eventsRemove()
 * @method static eventsOffersDetail()
 * @method static eventsOffersEdit()
 * @method static eventsOffersRemove()
 * @method static eventsCalendarOpen()
 */
class Url
{
    private static array $urlTemplates = [];

    protected static function getUrlTemplates(): array
    {
        if (!self::$urlTemplates) {
            self::$urlTemplates = [
                'ontheplaceList' => '/university/ontheplace/',
                'ontheplaceDetail' => '/university/ontheplace/#ID#/detail/',
                'ontheplaceEdit' => '/university/ontheplace/#ID#/edit/',
                'ontheplaceRemove' => '/university/ontheplace/#ID#/remove/',

                'competencyDetail' => '/university/competenties/#ID#/',

                'iprDetail' => '/company/personal/user/#USER_ID#/ipr/show/#ID#/',

                'userDetail' => Option::get(
                    'intranet',
                    'path_user',
                    '/company/personal/user/#USER_ID#/',
                    SITE_ID
                ),

                'events' => '/university/events/',
                'eventsOffers' => '/university/events/offers/',
                'eventsCalendar' => '/university/events/calendar/',
                'eventsDetail' => '/university/events/#ID#/detail/',
                'eventsEdit' => '/university/events/#ID#/edit/',
                'eventsRemove' => '/university/events/#ID#/remove/',
                'eventsOffersDetail' => '/university/events/offers/#ID#/detail/',
                'eventsOffersEdit' => '/university/events/offers/#ID#/edit/',
                'eventsOffersRemove' => '/university/events/offers/#ID#/remove/',
                'eventsCalendarAdd' => '/university/events/calendar/add/',
                'eventsCalendarOpen' => '/university/events/calendar/?EVENT_ID=#ID#&EVENT_DATE=#DATE#',
            ];
        }

        return self::$urlTemplates;
    }

    /**
     * @return array
     */
    private static function getUrlTemplateKeysInLowerCaseMap(): array
    {
        static $urlTemplateKeysInLowerCaseMap = [];

        if (!$urlTemplateKeysInLowerCaseMap) {
            foreach (static::getUrlTemplates() as $key => $value) {
                $urlTemplateKeysInLowerCaseMap[strtolower($key)] = $key;
            }
        }

        return $urlTemplateKeysInLowerCaseMap;
    }

    /**
     * @param string $needle
     * @return string
     */
    private static function getUrlTemplateKey(string $needle): string
    {
        return static::getUrlTemplateKeysInLowerCaseMap()[strtolower($needle)] ?: '';
    }

    /**
     * @param string $name Url template key name
     * @param array $arguments Url params
     *
     * @return string
     */
    public static function __callStatic(string $name, array $arguments): string
    {
        $urlTemplateKey = static::getUrlTemplateKey($name);

        if (isset(static::getUrlTemplates()[$urlTemplateKey])) {
            $template = static::getUrlTemplates()[$urlTemplateKey];

            $arguments = $arguments[0] ?: [];

            // Autosubstitution values for detail pages
            $arReplace = is_array($arguments)
                ? $arguments
                : [
                    '#ID#' => $arguments,
                    '#USER_ID#' => $arguments,
                ];

            return $arguments ? str_replace(array_keys($arReplace), array_values($arReplace), $template) : $template;
        }

        return '';
    }
}