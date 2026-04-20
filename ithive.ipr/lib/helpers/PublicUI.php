<?

namespace IPR\Helpers;

\CJSCore::init(["date"]);

/**
 *    UI
 * Class AdminInput
 * @package Goals\Helpers
 */
class PublicUI
{

    /**
     * Input
     * @param $selectValue
     * @param $name
     * @param $message
     * @param false $readonly
     * @return string
     */
    public static function renderInput($selectValue, $name, $message, $readonly = false)
    {
        $html = '<div class="field-container"><span class="slider-field-label">' . $message . '</span>';
        $html .= '<input class="slider-field" value="' . $selectValue . '" name="' . $name . '" id="' . $name . '" ' . ($readonly ? ' readonly' : '') . '/>';
        $html .= '<span id="error_' . $name . '" class="error-field"></span></div>';
        return $html;
    }

    /**
     * @param $userAvatar
     * @param $userName
     * @param $userWorkPos
     * @return string
     */
    public static function renderUserInfoBlock($userAvatar, $userId, $userName, $userWorkPos)
    {
        $html = "<div style='display: flex; gap: 10px' id='user_{$userId}' class='field-container'>";
        $html .= "<input name='usersId[]' type='hidden' value='{$userId}'>";
        $html .= "<div class='intranet-user-list-userpic ui-icon ui-icon-common-user' style='width=32px'>";
        $html .= '<i style="background-image:url(' . $userAvatar . ')"></i>';
        $html .= '</div><div>';
        $html .= "<a class='grid-field-label' href='/company/personal/user/{$userId}/'>" . $userName . "</a>";
        $html .= '<p class="grid-field-label-bold">' . $userWorkPos . '</p></div>';
        $html .= '</div>';
        return $html;
    }

    /**
     * @param $cardData
     * @return string
     */
    public static function renderDevelopmentInfoBlock($cardData)
    {
        $html = "<div style='display: flex; gap: 10px; flex-direction: column' class='field-container'>";
        foreach ($cardData as $key => $value) {
            $progressTitle = \IPR\Action::getIprActionsTitle($key);
            $html .= "<div style='display: flex; gap: 20px;'>";
            $html .= '<span title="' . $value['CARD_NAME'] . '" style="width: 300px; color:#2066B0;" class="position-text">' . $value['CARD_NAME_TRUNCATE'] . '</span>';
            $html .= '<span style="width:110px;" class="status-text-' . $value['STATUS_XML'] . '">' . $value['STATUS_VALUE'] . '</span>';
            $html .= '<div title="' . $progressTitle . '"  class="ui-progressbar-lg">';
            $html .= '<span class="ipr_progress">' . $value['PROGRESS'] . '%</span>';
            $html .= '<div class="ui-progressbar-track">';
            $html .= '<div class="ui-progressbar-bar" style="width:' . $value['PROGRESS'] . '%;">';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
            $html .= '</div>';
        }

        $html .= '</div>';
        return $html;
    }

}
