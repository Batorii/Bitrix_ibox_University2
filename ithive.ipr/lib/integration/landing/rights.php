<?php

namespace Bitrix\Landing;

use Bitrix\Main\{Context, Error, Event, EventResult, Localization\Loc, UserAccessTable};

kernelClass(
    'Rights',
    '/bitrix/modules/landing/lib/rights.php',
    'namespace',
    'KernelRights',
);

class Rights extends KernelRights
{
    /**
     * Has current user additional right or not.
     * @param string $code Code from ADDITIONAL_RIGHTS.
     * @param string $type Scope type.
     * @param bool $checkExtraRights Check extra rights.
     * @return bool
     */
    public static function hasAdditionalRight($code, $type = null, bool $checkExtraRights = false, bool $strict = false)
    {
        //@todo: hotfix for course right
        $currentScopeId = Site\Type::getCurrentScopeId();

        if ($currentScopeId === 'COURSE') {
            return true;
        } elseif ($currentScopeId === 'KNOWLEDGE') {
            if (array_key_exists($code, self::ADDITIONAL_RIGHTS))
            {
                if (!self::isFeatureOn())
                {
                    return true;
                }

                if (!self::getContextUserId())
                {
                    return false;
                }

                if (Manager::isAdmin())
                {
                    if (in_array($code, self::REVERSE_RIGHTS))
                    {
                        return false;
                    }
                    return true;
                }

                $accessCodes = [];
                if (!isset($options[$code]))
                {

                    $options[$code] = Manager::getOption('access_codes_' . $code, '');
                    $options[$code] = unserialize($options[$code], ['allowed_classes' => false]);

                    unset($options['unexportable']);
                }

                $option = $options[$code];

                if (!is_array($option) && !$strict)
                {
                    return true;
                }

                if (empty($option))
                {
                    return false;
                }

                if (self::isExtendedMode())
                {
                    if (isset($option[0]) && is_array($option[0]))
                    {
                        $accessCodes = $option[0];
                    }
                }
                else
                {
                    if (isset($option[0]))
                    {
                        unset($option[0]);
                    }
                    foreach ($option as $roleAccess)
                    {
                        $accessCodes = array_merge($accessCodes, (array)$roleAccess);
                    }
                    $accessCodes = array_unique($accessCodes);
                }

                if ($accessCodes)
                {
                    static $accessCodesStatic = [];

                    sort($accessCodes);
                    $accessCodesStr = implode('|', $accessCodes);

                    if (array_key_exists($accessCodesStr, $accessCodesStatic))
                    {
                        return $accessCodesStatic[$accessCodesStr];
                    }

                    $res = UserAccessTable::getList([
                        'select' => [
                            'USER_ID'
                        ],
                        'filter' => [
                            '=ACCESS_CODE' => $accessCodes,
                            'USER_ID' => self::getContextUserId()
                        ]
                    ]);
                    $accessCodesStatic[$accessCodesStr] = (boolean)$res->fetch();
                    return $accessCodesStatic[$accessCodesStr];
                }

                return false;
            }
        }

        return parent::hasAdditionalRight($code, $type = null, $checkExtraRights = false, $strict = false);
    }
}
