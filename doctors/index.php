<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

use Bitrix\Main\Page\Asset;
use App\Models\Lists\ProceduresPropertyValuesTable as ProcedureTable;
use App\Models\Lists\DoctorsPropertyValuesTable as DoctorTable;

$APPLICATION->SetTitle("Врачи 1/2");
Asset::getInstance()->addCss('//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');

// --- Процедуры (справочник ID => NAME) ---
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

// --- Врачи ---
$arDoctors = DoctorTable::getList([
    'select' => [
        'ID'         => 'IBLOCK_ELEMENT_ID',
        'NAME'       => 'ELEMENT.NAME',
        'FAMILIYA'   => 'FAMILIYA',
        'IMYA'       => 'IMYA',
        'PROTSEDURY' => 'PROTSEDURY',
    ]
])->fetchAll();

// имена процедур по ID (одним запросом)
$allProcedureIds = [];
foreach ($arDoctors as $doctor) {
    foreach ((array)$doctor['PROTSEDURY'] as $id) {
        $allProcedureIds[$id] = $id;
    }
}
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
?>

<div class="container py-4">
    <h1 class="mb-4">Врачи</h1>

    <?php if (empty($arDoctors)): ?>
        <div class="alert alert-info">Врачи не найдены.</div>
    <?php else: ?>
        <div class="accordion" id="doctorsAccordion">
            <?php foreach ($arDoctors as $i => $doctor):
                $collapseId = 'doctorCollapse' . (int)$doctor['ID'];
                $headingId  = 'doctorHeading' . (int)$doctor['ID'];

                // список процедур врача
                $doctorProcedures = [];
                foreach ((array)$doctor['PROTSEDURY'] as $pid) {
                    $doctorProcedures[] = $procedureNames[$pid] ?? "#$pid";
                }
            ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="<?= $headingId ?>">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#<?= $collapseId ?>"
                            aria-expanded="false"
                            aria-controls="<?= $collapseId ?>"
                        >
                            <?= htmlspecialchars($doctor['FAMILIYA'] . ' ' . $doctor['IMYA']) ?>
                        </button>
                    </h2>
                    <div
                        id="<?= $collapseId ?>"
                        class="accordion-collapse collapse"
                        aria-labelledby="<?= $headingId ?>"
                        data-bs-parent="#doctorsAccordion"
                    >
                        <div class="accordion-body">
                            <?php if (empty($doctorProcedures)): ?>
                                <span class="text-muted">Процедуры не указаны</span>
                            <?php else: ?>
                                <ul class="list-group list-group-flush">
                                    <?php foreach ($doctorProcedures as $procName): ?>
                                        <li class="list-group-item"><?= htmlspecialchars($procName) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<? // Bootstrap JS нужен для работы аккордеона — подключаем в футере ?>
<script src="//cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>