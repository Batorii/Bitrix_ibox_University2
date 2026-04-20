<?
namespace IPR\Install;

use \Bitrix\Main\Localization\Loc;

/**
 * Class for creating a mail template
 */
class Mail
    implements InstallInterface
{
    /**
     * Array of processing to be created
     * @return \string[][]
     */
    private static function getEvents()
    {
        return [
            [
                'TYPE_ID'=>'ITHIVE_IPR_MESSAGE',
                'EVENT_NAME'=>'ITHIVE_IPR_MESSAGE',
                'NAME'=>Loc::getMessage("ITHIVE_IPR_INSTALL_EVENT_TYPE_NAME"),
                'DESCRIPTION'=>Loc::getMessage("ITHIVE_IPR_INSTALL_EVENT_TYPE_DESCRIPTION"),
                'FIELDS'=>[
                    "EMAIL_FROM" => "#DEFAULT_EMAIL_FROM#",
                    "EMAIL_TO" => "#EMAIL_TO#",
                    "SUBJECT" => Loc::getMessage("ITHIVE_IPR_INSTALL_EVENT_TYPE_MESSAGE_SUBJECT"),
                    "MESSAGE" => "#MESSAGE_TEXT#",
                    "BODY_TYPE" => "html",
                    "BCC" => "",
                ],
            ],
        ];
    }


    /**
     * Adding our templates
     */
    public static function install()
    {
        foreach (self::getEvents() as $event) {
            $eventTypeExists = \CEventType::GetList(["TYPE_ID" => $event['TYPE_ID']])->fetch();
            if(empty($eventTypeExists))
            {
                $type = \CEventType::Add([
                     "LID"           => "ru",
                     "EVENT_NAME"    => $event['EVENT_NAME'],
                     "EVENT_TYPE" => 'email',
                     "NAME"          => $event['NAME'],
                     "DESCRIPTION"   => $event['DESCRIPTION']
                 ]);
                if($type)
                {
                    $message = new \CEventMessage();
                    $fields = $event['FIELDS'];
                    $fields['ACTIVE']="Y";
                    $fields['EVENT_NAME'] = $event['EVENT_NAME'];
                    $fields['LID'] = ['s1'];
                    $message->Add($fields);
                }
            }
        }
    }

    /**
     * Removing our templates
     */
    public static function uninstall()
    {
        foreach (self::getEvents() as $event) {
            $isMessageExists = \CEventMessage::GetList([], [], ["EVENT_NAME" => $event['EVENT_NAME']])->fetch();
            if (!empty($isMessageExists)) {
                $message = new \CEventMessage();
                $message->Delete($isMessageExists["ID"]);
            }
            \CEventType::Delete($event['TYPE_ID']);
        }
    }
}