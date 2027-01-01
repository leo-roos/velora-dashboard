<?php 
$serverData = file_get_contents("http://localhost:5173/velora-dashboard/api/server/");
$serverData = json_decode($serverData);

$adminAccountData = null;
foreach ($serverData->adminAccounts as $key => $value) {
    if ($value->account_id == $_SESSION["account_id"]) {
        $adminAccountData = $value;
    }
}

if (isset($playerValue)) {
    $playerData = null;
    $playerAccountData = null;
    foreach ($serverData->players as $key => $value) {
        if ($value->player_id == $playerValue) {
            $playerData = $value;
        }
    }
    if (isset($playerData)) {
        foreach ($serverData->adminAccounts as $key => $value) {
            if ($value->player_id == $playerData->player_id) {
                $playerAccountData = $value;
            }
        }  
    }
}
if (isset($logValue)) {
    $logData = null;
    foreach ($serverData->logs as $key => $value) {
        if ($value->action_id == $logValue) {
            $logData = $value;
        }
    }
}

?>

<script>
let serverData = <?= json_encode($serverData) ?>;
<?php if(isset($adminAccountData)) echo "let adminAccountData = " . json_encode($adminAccountData) . ";";?>
<?php if(isset($playerData)) echo "let playerData = " . json_encode($playerData) . ";";?>
<?php if(isset($playerAccountData)) echo "let playerAccountData = " . json_encode($playerAccountData) . ";";?>
<?php if(isset($logData)) echo "let logData = " . json_encode($logData) . ";";?>

const dataUpdateFunctions = [];

function addDataUpdater(func) {
    dataUpdateFunctions.push(func);
}

addDataUpdater(function() {
    adminAccountData = serverData.adminAccounts.find((adminAccount) => adminAccount.account_id == <?= $_SESSION["account_id"] ?>)
    <?php if(isset($playerData)): ?>
        playerData = serverData.players.find((p) => p.player_id == <?= $playerData->player_id; ?>);
    <?php endif; ?>
    <?php if(isset($playerAccountData)): ?>
        playerAccountData = serverData.adminAccounts.find((admin) => admin.account_id == <?= $playerAccountData->account_id; ?>);
    <?php endif; ?>
    <?php if(isset($logData)): ?>
        logData = serverData.logs.find((log) => log.action_id == <?= $logData->action_id; ?>);
    <?php endif; ?>
})

function hasCommunityService(playerId) {
    return 10; // returns amount of community-service
}

let requestSending = false;
async function sendAction(action, data, successFulCB, errorCB) {
    if (requestSending) {
        createNotification("Error", `You already have a pending request.`, 2000);
        return;
    }
    requestSending = true;
    data.action = action;
    const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
    const response = await fetch(url, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify(data),
    });
    const json = await response.json();

    if (successFulCB && successFulCB(json)) {
        return {
            data: json,
            type: "successful"
        };
    } else if (errorCB && errorCB(json)) {
        return {
            data: json,
            type: "error"
        };
    }

    requestSending = false;

    return json;
}

const units = [
    { name: "year", seconds: 31536000 },
    { name: "month", seconds: 2592000 },
    { name: "day", seconds: 86400 },
    { name: "hour", seconds: 3600 },
    { name: "minute", seconds: 60 },
    { name: "second", seconds: 1 }
];

const pad = (number) => String(number).padStart(2, '0');

function formatDateToString(date) {
    const dateToday = new Date();
    let label = "Today";
    if (`${date.getFullYear()}${date.getMonth()}${date.getDate()}` != `${dateToday.getFullYear()}${dateToday.getMonth()}${dateToday.getDate()}`) {
        label = `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
    }
    label += ` ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
    return label;
}

function getTimeLeftLabel(date) {
    const _diffInSeconds = Math.floor((date - Date.now()) / 1000);
    let timeLeftLabel = "";
    let timeHasPassed = _diffInSeconds <= 0;
    for (const unit of units) {
        const value = Math.floor(Math.abs(_diffInSeconds) / unit.seconds);
        if (value >= 1) {
            timeLeftLabel = `${value} ${unit.name}${value > 1 ? "s" : ""}`;
            break;
        }
    }
    return { timeLeftLabel, timeHasPassed };
}
</script>