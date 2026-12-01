<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

use Bitrix\Main\Page\Asset;
use App\Models\Lists\ProceduresPropertyValuesTable as ProcedureTable;
use App\Models\Lists\DoctorsPropertyValuesTable as DoctorTable;

$APPLICATION->SetTitle("Врачи 1/2");
Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');

// --- Процедуры ---
echo "Список процедур<br>";
$arServices = [];
$dbServices = ProcedureTable::getList([
    'select' => [
        'ID'   => 'IBLOCK_ELEMENT_ID',
        'NAME' => 'ELEMENT.NAME',
    ]
]);
while ($arItem = $dbServices->fetch()) {
    $arServices[$arItem['ID']] = $arItem['NAME'];
}
foreach ($arServices as $id => $name) {
    echo "[$id] $name<br>";
}

// --- Врачи ---
echo "<br>Список врачей<br>";
$arDoctors = DoctorTable::getList([
    'select' => [
        'ID'         => 'IBLOCK_ELEMENT_ID',
        'NAME'       => 'ELEMENT.NAME',
        'FAMILIYA'   => 'FAMILIYA',
        'IMYA'       => 'IMYA',
        'PROTSEDURY' => 'PROTSEDURY',   // массив ID процедур
    ]
])->fetchAll();

// собираем все ID процедур из всех врачей
$allProcedureIds = [];
foreach ($arDoctors as $doctor) {
    foreach ((array)$doctor['PROTSEDURY'] as $id) {
        $allProcedureIds[$id] = $id;
    }
}

// одним запросом достаём имена процедур
$procedureNames = [];
if ($allProcedureIds) {
    $rs = \Bitrix\Iblock\ElementTable::getList([
        'select' => ['ID', 'NAME'],
        'filter' => ['=ID' => array_values($allProcedureIds)],
    ]);
    while ($row = $rs->fetch()) {
        $procedureNames[$row['ID']] = $row['NAME'];
    }
}

// выводим
foreach ($arDoctors as $doctor) {
    echo $doctor['ELEMENT_NAME']
        . ' (' . $doctor['FAMILIYA'] . ' ' . $doctor['IMYA'] . '): ';

    $list = [];
    foreach ((array)$doctor['PROTSEDURY'] as $id) {
        $list[] = $procedureNames[$id] ?? "#$id";
    }
    echo implode(', ', $list) . '<br>';
}
?>



<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>