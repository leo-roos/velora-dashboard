<?php
require __DIR__ . "/../config.php";
require __DIR__ . "/../functions.php";

session_start();

if (!isset($_SESSION['discord_data'])) {
    header("Location: " . BASE_URL . "/login");
}

$splittedString = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (!isset($splittedString[4])) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

$actionType = filter_var($splittedString[3], FILTER_SANITIZE_STRING);
$actionId = intval(filter_var($splittedString[4], FILTER_SANITIZE_NUMBER_INT));

if (!isset($actionType) || !isset($actionId) || empty($actionId) || $actionId == 0) {
    header("Location: " . BASE_URL . "/?page=logbook");
    exit();
}

include __DIR__ . "/../includes/head.php";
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

// addDataUpdater(function() {
//     logData = serverData.logs.find((log) => log.action_id == <?php echo $logData->action_id; ?>);
// })
</script>

<div id="container">
    <?php include_once __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="dashboard">
        <?php include_once __DIR__ . '/../includes/dashboard/header.php'; ?>

        <div class="content log">
            <div class="hero">
                <div class="title">Action (<?= $logData->type ?>) <?= $logData->action_id ?></div>
            </div>

            <?php if (isset($logData->staff_name)): ?>
                <div class="title">Staff name</div>
                <div class="row column-1">
                    <div class="stat"><?= $logData->staff_name ?></div>
                </div>
            <?php endif; ?>

            <?php if (isset($logData->target_name)): ?>
                <div class="title">Target name</div>
                <div class="row column-1">
                    <div class="stat"><?= $logData->target_name ?></div>
                </div>
            <?php endif; ?>
            
            <div class="title">Action date</div>
            <div class="row column-1">
                <div class="stat">
                    <script>
                        const statEl = document.currentScript.parentElement;
                        const actionDate = new Date(logData.action_date);
                        const dateToday = new Date();
                        
                        const diffInSeconds = Math.floor((Date.now() - actionDate) / 1000);
                        let timeLabel;

                        const units = [
                            { name: "year", seconds: 31536000 },
                            { name: "month", seconds: 2592000 },
                            { name: "day", seconds: 86400 },
                            { name: "hour", seconds: 3600 },
                            { name: "minute", seconds: 60 },
                            { name: "second", seconds: 1 }
                        ];

                        if (diffInSeconds > 0) {
                            for (const unit of units) {
                                const value = Math.round(diffInSeconds / unit.seconds);
                                if (value >= 1) {
                                    timeLabel = `${value} ${unit.name}${value > 1 ? "s" : ""}`;
                                    break;
                                }
                            }
                        }
                        
                        let dateLabel = "Today";
                        const pad = (number) => String(number).padStart(2, '0');
                        if (`${actionDate.getFullYear()}${actionDate.getMonth()}${actionDate.getDate()}` != `${dateToday.getFullYear()}${dateToday.getMonth()}${dateToday.getDate()}`) {
                            dateLabel = `${actionDate.getFullYear()}-${pad(actionDate.getMonth() + 1)}-${pad(actionDate.getDate())}`;
                        }
                        dateLabel += ` ${pad(actionDate.getHours())}:${pad(actionDate.getMinutes())}:${pad(actionDate.getSeconds())}`;
                        
                        statEl.textContent = `${dateLabel} (~ ${timeLabel} ago)`;
                    </script>
                </div>
            </div>

            <?php
                if (file_exists("pages/$logData->type.php")) {
                    include_once "pages/$logData->type.php";
                }
            ?>
        </div>
    </main>
    <?php include_once __DIR__ . '/../includes/notifications.php'; ?>
</div>