<?

namespace IPR\Install;


/**
 * Class for creating agents
 */
class Agents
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
    private static function getAgents()
    {
        $dateFormat = \CDatabase::DateFormatToPHP(\CLang::GetDateFormat("FULL"));
        return [
            [
                'function' => '\IPR\Element::AgentReminder();',
                'interval' => 24*60*60,
                'date' => date($dateFormat, strtotime("+1 day", strtotime(date('d.m.Y 09:00:00'))))
            ],
            [
                'function' => '\IPR\Element::AgentActivity();',
                'interval' => 24*60*60,
                'date' => date($dateFormat, strtotime("+1 day", strtotime(date('d.m.Y 05:00:00'))))
            ],
            [
                'function' => '\IPR\API\IprAction\IprAction::warningNotices();',
                'interval' => 24*60*60,
                'date' => date($dateFormat, strtotime("+1 day", strtotime(date('d.m.Y 09:00:00'))))
            ],
            [
                'function' => '\IPR\SynchronizeCourseTestCompleteAgent::run();',
                'interval' => 24*60*60,
                'date' => date($dateFormat, strtotime("+1 day", strtotime(date('d.m.Y 05:00:00'))))
            ],
            [
                'function' => '\IPR\ExportImportClearAgent::run();',
                'interval' => 24*60*60,
                'date' => date($dateFormat, strtotime("+1 day", strtotime(date('d.m.Y 01:00:00'))))
            ],
        ];
    }

    /**
     * Adding our agents
     */
    public static function install()
    {
        foreach (self::getAgents() as $agent) {
            \CAgent::AddAgent(
                $agent['function'],
                self::MODULE_ID,
                "Y",
                $agent['interval'],
                $agent['date'],
                "Y",
                $agent['date'],
                30);
        }
    }

    /**
     * Removing our agents
     */
    public static function uninstall()
    {
        foreach (self::getAgents() as $agent) {
            \CAgent::RemoveAgent($agent['function'], self::MODULE_ID);
        }
    }
}