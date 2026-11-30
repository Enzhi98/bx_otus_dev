<?
use Bitrix\Main\Page\Asset;
use Models\AbstractIblockPropertyValuesTable;
use Models\Lists\ProceduresPropertyValuesTable as ProcedureTable;

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->SetTitle("Врачи");

Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');



   $dbServices = ProcedureTable::getList([
        'select' => [
            'ID' => 'IBLOCK_ELEMENT_ID',
            'NAME' => 'ELEMENT.NAME',
        ]
    ]);
    if ($dbServices) {
        while($arItem = $dbServices->fetch()) {
            $arServices[$arItem['ID']] = $arItem['NAME'];
        }
    }

    print_r($arServices);
?>



<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>