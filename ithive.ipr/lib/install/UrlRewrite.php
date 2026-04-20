<?

namespace IPR\Install;


/**
 * Class for creating agents
 */
class UrlRewrite
    implements InstallInterface
{
    /**
     * constants
     */

    const MODULE_ID = 'ithive.ipr';

    /**
     * Array of processing to be created
     * @return \string[][]
     */
    private static function getRules()
    {
        return [
            [
                "CONDITION" => "#^/company/personal/user/([0-9a-zA-Z]+)/ipr/#",
                "RULE" => "",
                "ID" => "ithive:ipr",
                "PATH" => "/company/ipr.php",
                "SORT" => 1,
            ],
            [
                'CONDITION' => '#^/company/personal/user/([0-9a-zA-Z]+)/ku/cabinet/#',
                'RULE' => '',
                'ID' => 'ithive:ipr',
                'PATH' => '/company/ipr.php',
                'SORT' => 1,
            ],
            [
                "CONDITION" => "#^/university/competenties/#",
                "RULE" => "",
                "ID" => "ithive:ipr",
                "PATH" => "/university/competenties/index.php",
                "SORT" => 10,
            ],
            [
                "CONDITION" => "#^/mobile/university/competenties/#",
                "RULE" => "",
                "ID" => "ithive:competenties",
                "PATH" => "/mobile/university/competenties/index.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/positions/#",
                "RULE" => "",
                "ID" => "ithive:positions",
                "PATH" => "/university/positions/index.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/mobile/university/positions/#",
                "RULE" => "",
                "ID" => "ithive:positions",
                "PATH" => "/mobile/university/positions/index.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/library/#",
                "RULE" => "",
                "ID" => "bitrix:news",
                "PATH" => "/university/library/index.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/mobile/university/library/#",
                "RULE" => "",
                "ID" => "bitrix:news",
                "PATH" => "/mobile/university/library/index.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/ontheplace/([0-9]+)/detail/#",
                "RULE" => "ID=$1",
                "PATH" => "/university/ontheplace/detail.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/ontheplace/([0-9]+)/edit/#",
                "RULE" => "ID=$1",
                "PATH" => "/university/ontheplace/edit.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/ontheplace/([0-9]+)/remove/#",
                "RULE" => "ID=$1",
                "PATH" => "/university/ontheplace/remove.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/learning/#",
                "RULE" => "",
                "ID" => "ithive:courses",
                "PATH" => "/university/learning/index.php",
                "SORT" => 100,
            ],
            [
                "CONDITION" => "#^/university/events/#",
                'RULE' => '',
                'ID' => NULL,
                'PATH' => '/university/events/index.php',
                'SORT' => 100,
            ]
        ];
    }

    /**
     * Adding our agents
     */
    public static function install()
    {
        foreach (self::getRules() as $rule) {
            \CUrlRewriter::Add($rule);
        }
    }

    /**
     * Removing our agents
     */
    public static function uninstall()
    {
        foreach (self::getRules() as $rule) {
            \CUrlRewriter::Delete([
                 "CONDITION" => $rule['CONDITION'],
                 "ID" => $rule['ID']
             ]);
        }
    }
}