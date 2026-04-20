<?
namespace IPR\Install;

interface InstallInterface
{
    /**
     * Обязательный метод установки
     * @return mixed
     */
    public static function install();

    /**
     * Обязательный метод удаления
     * @return mixed
     */
    public static function uninstall();
}