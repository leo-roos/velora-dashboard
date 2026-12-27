<?php
require __DIR__ . "/../config.php";
require __DIR__ . "/../functions.php";

session_start();

if (!isset($_SESSION['discord_data'])) {
    header("Location: " . BASE_URL . "/login");
}

$splittedString = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (!isset($splittedString[3])) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

$actionId = intval(filter_var($splittedString[3], FILTER_SANITIZE_NUMBER_INT));

if (!isset($actionId) || empty($actionId) || $actionId == 0) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

include __DIR__ . "/../includes/layouts/head.php";
include __DIR__ . "/../config.nav.php";

$serverData = file_get_contents("http://localhost:5173/velora-dashboard/api/server/");
$serverData = json_decode($serverData);

foreach ($serverData->logs as $key => $value) {
    if ($value->action_id == $actionId) {
        $logData = $value;
    }
}

if (!isset($logData)) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

foreach (NAVIGATION as $item) {
    if ($item['url'] === "logbook") {
        $currentPage = $item["url"];
        $page = $item;
        $page["parentPage"] = $logData->action_id;
        break;
    }
}
?>

<script>
const _serverData = <?php echo var_export(json_encode($serverData)); ?>

let serverData;
let logData;
if (_serverData) {
    serverData = JSON.parse(_serverData);
    logData = serverData.logs.find((log) => log.action_id == <?php echo $logData->action_id; ?>);
}

const dataUpdateFunctions = [];

function addDataUpdater(func) {
    dataUpdateFunctions.push(func);
}

addDataUpdater(function() {
    logData = serverData.logs.find((log) => log.action_id == <?php echo $logData->action_id; ?>);
})
</script>

<?php include_once "functions.php"; ?>
<?php require_once "../functions.js.php" ?>

<div id="container">
    <?php include_once "../includes/components/modal.php"; ?>
    
    <?php include_once __DIR__ . '/../includes/layouts/sidebar.php'; ?>
    <main class="dashboard">
        <?php include_once __DIR__ . '/../includes/components/header.php'; ?>

        <div class="content log">
            <div class="hero">
                <div class="title">Chosen Action</div>
            </div>
        
            <div class="row column-1">
                <?php renderCard([
                    "title" => "Action Type",
                    "icon" => "fa-light fa-gavel",
                    "value" => ($typeFilters[$logData->type] ?? $logData->type),
                ]) ?>
            </div>
        
            <div class="row column-1">
                <?php renderCard([
                    "title" => "Action ID",
                    "icon" => "fa-light fa-tag",
                    "value" => $logData->action_id,
                ]) ?>
            </div>

            <?php if (isset($logData->staff_name)): ?>
                <div class="row column-1">
                    <?php renderCard([
                        "title" => "Staff name",
                        "icon" => "fa-light fa-user",
                        "value" => $logData->staff_name,
                    ]) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($logData->target_name)): ?>
                <div class="row column-1">
                    <?php renderCard([
                        "title" => "Target name",
                        "icon" => "fa-light fa-user",
                        "value" => $logData->target_name,
                    ]) ?>
                </div>
            <?php endif; ?>
            
            <div class="row column-1">
                <?php renderCard([
                    "id" => "action-date",
                    "icon" => "fa-light fa-calendar",
                    "title" => "Action date"
                ]) ?>
            </div>
            
            <script>
                const statValueEl = document.querySelector(".stat#action-date .value");
                const actionDate = new Date(logData.action_date * 1000);
                
                statValueEl.textContent = `${formatDateToString(actionDate)} (~ ${getTimeLeftLabel(actionDate).timeLeftLabel} ago)`;
            </script>

            <?php
                if (file_exists("../includes/views/logs/$logData->type.php")) {
                    include_once "../includes/views/logs/$logData->type.php";
                }
            ?>
        </div>
    </main>
    <?php include_once __DIR__ . '/../includes/components/notifications.php'; ?>
</div>

<script src="<?php echo BASE_URL . '/assets/script/main.js?v=' . filemtime($_SERVER['DOCUMENT_ROOT'] . parse_url(BASE_URL, PHP_URL_PATH) . '/assets/script/main.js'); ?>"></script>

<?php require_once __DIR__ . "/../includes/forms/index.php"; ?>
<?php include_once __DIR__ . "/../includes/layouts/footer.php"; ?>