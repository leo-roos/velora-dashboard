<?php
require __DIR__ . "/../config.php";
require __DIR__ . "/../functions.php";

session_start();

if (!isset($_SESSION['discord_data'])) {
    header("Location: " . BASE_URL . "/login");
}

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (preg_match('#^/velora-dashboard/players/([0-9]+)$#', $requestUri, $matches)) {
    $playerValue = $matches[1];
}

if (!isset($playerValue)) {
    header("Location: " . BASE_URL . "/?page=players");
    exit();
}

include __DIR__ . "/../includes/head.php";
include __DIR__ . "/../config.nav.php";

$currentPage;
$page;

$serverData = file_get_contents("http://localhost:5173/velora-dashboard/api/server/");
$serverData = json_decode($serverData);
sort($serverData->jobs);

foreach ($serverData->players as $key => $value) {
    if ($value->id == $playerValue) {
        $playerData = $value;
    }
}

if (!isset($playerData)) {
    header("Location: " . BASE_URL . "/?page=players");
    exit();
}

foreach (NAVIGATION as $item) {
    if ($item['url'] === "players") {
        $currentPage = $item["url"];
        $page = $item;
        $page["parentPage"] = $playerData->id;
        break;
    }
}
?>

<script>
const _serverData = <?php echo var_export(json_encode($serverData)); ?>

let serverData;
let playerData;
if (_serverData) {
    serverData = JSON.parse(_serverData);
    playerData = serverData.players.find((p) => p.id == <?php echo $playerData->id; ?>);
}

const dataUpdateFunctions = [];

function addDataUpdater(func) {
    dataUpdateFunctions.push(func);
}

addDataUpdater(function() {
    playerData = serverData.players.find((p) => p.id == <?php echo $playerData->id; ?>);
})
</script>

<div id="container">
    <div class="modal-container hidden preload">
        <div class="modal">
            <div class="close">X</div>
            <div class="modal-title">Ban player</div>
            <div class="modal-content">
                <form id="ban-form">
                    <label for="ban-reason">Ban Reason</label>
                    <input type="text" name="ban-reason" placeholder="Mass RDM">
                    
                    <label for="ban-length">Ban Length</label>
                    <select name="ban-length">
                        <option value="1h">1 Hour</option>
                        <option value="6h">6 Hours</option>
                        <option value="12h">12 Hours</option>
                        <option value="1d">1 Day</option>
                        <option value="3d">3 Days</option>
                        <option value="1w">1 Week</option>
                        <option value="1m">1 Month</option>
                        <option value="p">Permanent</option>
                        <option value="custom">Custom</option>
                    </select>

                    <label class="hidden" for="ban-length-custom">Ban Length (custom)</label>
                    <input class="hidden" type="text" name="ban-length-custom" placeholder="1y 1m 1w 1d 12h 30m 10s">
                    
                    <input type="submit" value="Ban Player">
                </form>
            </div>
        </div>
    </div>

    <script>
        const modalContainer = document.querySelector("#container .modal-container");
        const modal = modalContainer.querySelector(".modal");
        const modalTitle = modal.querySelector(".modal-title");
        const modalContent = modal.querySelector(".modal-content");

        let modalCleared = false;
        function clearModal() {
            modalTitle.textContent = "";
            modalContent.innerHTML = "";
            modalCleared = true;
        }
        function openModal() {
            if (!modalCleared) {
                clearModal();
            }
            modalCleared = false;
            modalContainer.classList.remove("hidden");
            modalContainer.classList.remove("preload");
        }
        function closeModal() {
            modalContainer.classList.add("hidden");
        }
        modal.querySelector(".close").addEventListener("click", function() {
            closeModal()
        })
        modalContainer.addEventListener("click", function(event) {
            if (event.target == modalContainer) {
                closeModal();
            }
        })
    </script>
    
    <?php include_once __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="dashboard">
        <?php include_once __DIR__ . '/../includes/dashboard/header.php'; ?>

        <div class="content player">
            <div class="players">
                <input class="search" type="search" name="search" id="search" placeholder="player name" required autocomplete="off">

                <div class="content" id="players">
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                    <a href="./1" class="item">Leo (1)</a>
                </div>

                <script>
                    let searchValue = "";
                    document.addEventListener("DOMContentLoaded", function() {
                        const search = document.querySelector("input.search");
                        search.addEventListener("input", function(data) {
                            searchValue = search.value;
                            updatePlayers();
                        })
                    })

                    const content = document.querySelector(".content#players");
                    function updatePlayers() {
                        let innerHTML = "";
                        serverData.players
                            .filter((player) => {
                                const search = searchValue.toLowerCase();
                                return (
                                    player.name.toLowerCase().includes(search) || 
                                    player.id.toString().includes(search)
                                );
                            })
                            .forEach((player) => {
                            innerHTML += `
                                <a href="./${player.id}" class="item">${player.name} (${player.id})</a>
                            `;
                        });
                        if (innerHTML == "") {
                            innerHTML = `<div class="no-content">No players was found with the search: "${searchValue}"</div>`;
                        }
                        if (serverData.players.length == 0) {
                            innerHTML = `<div class="no-content">No players are in the server</div>`;
                        }
                        if (content.innerHTML != innerHTML) {
                            content.innerHTML = innerHTML;
                        }
                    }

                    addDataUpdater(function() {
                        updatePlayers();
                    })
                </script>
            </div>
            <div class="container">
                <div class="filters">
                    <button class="filter">
                        Overview
                    </button>
                    <button class="filter">
                        Inventory
                    </button>
                    <button class="filter">
                        Vehicles
                    </button>
                    <button class="filter">
                        Identifiers
                    </button>
                </div>

                <!-- <div class="title"></div> -->

                <div class="page-container">
                    <div class="info">
                        <div class="left">
                            <img class="profile"
                                src="https://cdn.discordapp.com/avatars/485097247420317708/c7714d4a467ce699f5d07e719f1e0813.png?size=1024">
                        </div>
                        <div class="right">
                            <div class="name"><?php echo htmlspecialchars($playerData->name) ?></div>
                            <div class="id">Player Id: <?php echo htmlspecialchars($playerData->id) ?></div>
                        </div>
                    </div>

                    <div class="page" id="overview">
                        <div class="title">Status</div>
                        <div class="row column-1">
                            <?php renderCard([
                                "id" => "health-status",
                                "title" => "Health",
                                "icon" => "fa-light fa-heart",
                                "progress" => ($playerData->health/$playerData->maxHealth)*100,
                                "progress_color" => "#ff0000",
                            ]) ?>

                            <script>
                                const healthStatus = document.querySelector(".stat#health-status");
                                const healthStatusValue = healthStatus.querySelector(".value");
                                const healthStatusText = healthStatusValue.querySelector(".text");
                                const healthStatusBar = healthStatusValue.querySelector(".bar .progress");
                                addDataUpdater(function() {
                                    let health = Math.round((playerData.health/playerData.maxHealth)*100);
                                    healthStatusText.textContent = `${health}%`;
                                    healthStatusBar.style.width = `${health}%`;
                                })
                            </script>
                        </div>
                        <div class="row column-1">
                            <?php renderCard([
                                "id" => "armour-status",
                                "title" => "Armour",
                                "icon" => "fa-light fa-shield",
                                "progress" => ($playerData->health/$playerData->maxHealth)*100,
                                "progress_color" => "#004cff",
                            ]) ?>

                            <script>
                                const armourStatus = document.querySelector(".stat#armour-status");
                                const armourStatusValue = armourStatus.querySelector(".value");
                                const armourStatusText = armourStatusValue.querySelector(".text");
                                const armourStatusBar = armourStatusValue.querySelector(".bar .progress");
                                addDataUpdater(function() {
                                    let armour = Math.round((playerData.health/playerData.maxHealth)*100);
                                    armourStatusText.textContent = `${armour}%`;
                                    armourStatusBar.style.width = `${armour}%`;
                                })
                            </script>
                        </div>

                        <div class="title">Player Accounts</div>
                        <div class="row column-3">
                            <?php renderCard([
                                "id" => "account-cash",
                                "title" => "Cash",
                                "icon" => "fa-light fa-wallet",
                                "inputs" => [
                                    [
                                        "title" => "",
                                        "type" => "number",
                                        "min" => 0,
                                        "default" => $playerData->accounts->money->value,
                                        "data-account" => "money"
                                    ]
                                ],
                            ]) ?>
                            <?php renderCard([
                                "id" => "account-bank",
                                "title" => "Bank",
                                "icon" => "fa-light fa-bank",
                                "inputs" => [
                                    [
                                        "title" => "",
                                        "type" => "number",
                                        "min" => 0,
                                        "default" => $playerData->accounts->bank->value,
                                        "data-account" => "bank"
                                    ]
                                ],
                            ]) ?>
                            <?php renderCard([
                                "id" => "account-black_money",
                                "title" => "Dirty Money",
                                "icon" => "fa-light fa-wallet",
                                "inputs" => [
                                    [
                                        "title" => "",
                                        "type" => "number",
                                        "min" => 0,
                                        "default" => $playerData->accounts->black_money->value,
                                        "data-account" => "black_money"
                                    ]
                                ],
                            ]) ?>
                            <script>
                                let inputs = [
                                    document.querySelector(".stat#account-cash"),
                                    document.querySelector(".stat#account-bank"),
                                    document.querySelector(".stat#account-black_money"),
                                ];
                                for (let index = 0; index < inputs.length; index++) {
                                    const inputEl = inputs[index];
                                    let changeDetected = false;
                                    const formEl = inputEl.querySelector(".value form");
                                    const inputsEl = formEl.querySelectorAll(".inputs .input input");
                                    const saveEl = formEl.querySelector(".save button");
                                    function checkChange(input) {
                                        if (input.value == "") {
                                            changeDetected = false;
                                            input.classList.remove("changes")
                                            saveEl.classList.remove("changes")
                                            return
                                        }
                                        let value;
                                        if (input.id == "account-cash-input") {
                                            value = playerData.accounts.money.value;
                                        } else if (input.id == "account-bank-input") {
                                            value = playerData.accounts.bank.value;
                                        } else if (input.id == "account-black_money-input") {
                                            value = playerData.accounts.black_money.value;
                                        }
                                        if (input.value != value) {
                                            if (!changeDetected) {
                                                changeDetected = true;
                                                input.classList.add("changes")
                                                saveEl.classList.add("changes")
                                            }
                                        } else {
                                            changeDetected = false;
                                            input.classList.remove("changes")
                                            saveEl.classList.remove("changes")
                                        }
                                    }
                                    inputsEl.forEach(input => {
                                        input.addEventListener("input", function(event) {
                                            checkChange(input);
                                        })
                                    });
                                    formEl.addEventListener("submit", async function(event) {
                                        event.preventDefault();
                                        if (!changeDetected) return;
                                        console.log(inputsEl[0].getAttribute("data-account"))
                                        const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
                                        const response = await fetch(url, {
                                            method: "POST",
                                            headers: {
                                                "Content-Type": "application/json",
                                            },
                                            body: JSON.stringify({
                                                action: "modify-account",
                                                playerId: playerData.id,
                                                type: inputsEl[0].getAttribute("data-account"),
                                                value: inputsEl[0].value,
                                            }),
                                        });
                                        const text = await response.text();
                                        console.log("Response body:", text);
                                        setServerData();
                                        formEl.reset();
                                    })

                                    addDataUpdater(function() {
                                        inputsEl.forEach(input => {
                                            if (input.id == "account-cash-input") {
                                                input.placeholder = playerData.accounts.money.value
                                            }
                                            if (input.id == "account-bank-input") {
                                                input.placeholder = playerData.accounts.bank.value
                                            }
                                            if (input.id == "account-black_money-input") {
                                                input.placeholder = playerData.accounts.black_money.value
                                            }
                                            checkChange(input);
                                        });
                                    })   
                                }
                            </script>
                        </div>

                        <div class="title">Job</div>
                        <div class="row column-2">
                            <?php
                            
                            $jobOptions = [];
                            $jobGradeOptions = [];

                            foreach ($serverData->jobs as $key => $value) {
                                $jobOptions[$value->name] = [
                                    "label" => "$value->label ($value->name)",
                                    "default" => $playerData->job->name == $value->name ? true : false,
                                ];
                                if ($playerData->job->name == $value->name) {
                                    foreach ($value->grades as $key2 => $value2) {
                                        $jobGradeOptions[$value2->grade] = [
                                            "label" => "$value2->label ($value2->grade)",
                                            "default" => $playerData->job->grade == $value2->grade ? true : false,
                                        ];
                                    }
                                }
                            }

                            renderCard([
                                "id" => "job",
                                "title" => "Job",
                                "icon" => "fa-light fa-briefcase",
                                "inputs" => [
                                    [
                                        "title" => "",
                                        "type" => "select",
                                        "min" => 0,
                                        "default" => $playerData->job->name,
                                        "options" => $jobOptions
                                    ]
                                ],
                            ]);

                            renderCard([
                                "id" => "job-grade",
                                "title" => "Job Grade",
                                "icon" => "fa-light fa-graduation-cap",
                                "inputs" => [
                                    [
                                        "title" => "",
                                        "type" => "select",
                                        "min" => 0,
                                        "default" => $playerData->job->grade,
                                        "options" => $jobGradeOptions
                                    ]
                                ],
                            ]); ?>

                            <script>
                                let inputsJob = [
                                    document.querySelector(".stat#job"),
                                    document.querySelector(".stat#job-grade"),
                                ];
                                for (let index = 0; index < inputsJob.length; index++) {
                                    const inputEl = inputsJob[index];
                                    let changeDetected = false;
                                    const formEl = inputEl.querySelector(".value form");
                                    const inputsEl = formEl.querySelectorAll(".inputs .input select");
                                    const saveEl = formEl.querySelector(".save button");
                                    function checkChange(input) {
                                        if (input.value == "") {
                                            changeDetected = false;
                                            input.classList.remove("changes")
                                            saveEl.classList.remove("changes")
                                            return
                                        }
                                        let job = playerData.job.name;
                                        let jobGrade;
                                        if (inputEl.id == "job") {
                                            if (input.value != job) {
                                                if (!changeDetected) {
                                                    changeDetected = true;
                                                    input.classList.add("changes")
                                                    saveEl.classList.add("changes")
                                                }
                                            } else {
                                                changeDetected = false;
                                                input.classList.remove("changes")
                                                saveEl.classList.remove("changes")
                                            }
                                        } else if (inputEl.id == "job-grade") {
                                            jobGrade = playerData.job.grade;
                                            const jobInput = inputsJob[0].querySelector(".value form .inputs .input select");
                                            if (input.value != jobGrade || jobInput.value != job) {
                                                if (!changeDetected) {
                                                    changeDetected = true;
                                                    input.classList.add("changes")
                                                    saveEl.classList.add("changes")
                                                }
                                            } else {
                                                changeDetected = false;
                                                input.classList.remove("changes")
                                                saveEl.classList.remove("changes")
                                            }
                                        }
                                    }
                                    inputsEl.forEach(input => {
                                        input.addEventListener("change", function(event) {
                                            checkChange(input);
                                        })

                                        if (index == 0) {
                                            input.addEventListener("change", function(event) {
                                                const inputEl = inputsJob[1];
                                                const formEl = inputEl.querySelector(".value form");
                                                const inputsEl = formEl.querySelectorAll(".inputs .input select");

                                                const optionsList = [
                                                    { text: "--Please choose an option--", value: "" },
                                                ];
                                                for (let index = 0; index < serverData.jobs.length; index++) {
                                                    const job = serverData.jobs[index];
                                                    if (job.name == input.value) {
                                                        for (let index2 = 0; index2 < job.grades.length; index2++) {
                                                            const grade = job.grades[index2];
                                                            optionsList.push(
                                                                { text: `${grade.label} (${grade.grade})`, value: grade.grade, selected: grade.grade == 0}
                                                            );
                                                        }
                                                    }
                                                }

                                                optionsList.sort((a,b) => a.value - b.value);

                                                inputsEl.forEach((select) => {
                                                    select.innerHTML = "";

                                                    optionsList.forEach((opt) => {
                                                        select.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
                                                    });
                                                });
                                            })
                                        }
                                        
                                        formEl.addEventListener("submit", async function(event) {
                                            event.preventDefault();
                                            if (!changeDetected) return;

                                            const jobInput = inputsJob[0].querySelector(".value form .inputs .input select");
                                            const jobGradeInput = inputsJob[1].querySelector(".value form .inputs .input select");
                                            
                                            const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
                                            const response = await fetch(url, {
                                                method: "POST",
                                                headers: {
                                                    "Content-Type": "application/json",
                                                },
                                                body: JSON.stringify({
                                                    action: "modify-job",
                                                    playerId: playerData.id,
                                                    job: jobInput.value,
                                                    grade: jobGradeInput.value,
                                                }),
                                            });
                                            const text = await response.text();
                                            console.log("Response body:", text);
                                            await setServerData();

                                            inputsEl.forEach(input => {
                                                if (inputEl.id == "job") {
                                                    inputsEl.forEach((select) => {
                                                        Array.from(input.options).forEach(option => {
                                                            option.selected = option.value == playerData.job.name;
                                                        });
                                                    });
                                                } else if (inputEl.id == "job-grade") {
                                                    
                                                }
                                                checkChange(input);
                                            });
                                        })
                                    });

                                    addDataUpdater(function() {
                                        inputsEl.forEach(input => {
                                            checkChange(input);
                                        });
                                    })   
                                }

                                document.addEventListener("DOMContentLoaded", async function() {
                                    const inputEl = inputsJob[0];
                                    const formEl = inputEl.querySelector(".value form");
                                    const inputsEl = formEl.querySelectorAll(".inputs .input select");

                                    const optionsList = [
                                        { text: "--Please choose an option--", value: "" },
                                    ];
                                    for (let index = 0; index < serverData.jobs.length; index++) {
                                        const job = serverData.jobs[index];
                                        optionsList.push(
                                            { text: `${job.label} (${job.name})`, value: job.name, selected: job.name == playerData.job.name}
                                        );
                                    }

                                    optionsList.sort((a, b) => a.text.localeCompare(b.text));

                                    inputsEl.forEach((select) => {
                                        select.innerHTML = "";

                                        optionsList.forEach((opt) => {
                                            select.add(new Option(opt.text, opt.value, opt.selected, opt.selected));
                                        });
                                    });
                                })
                            </script>
                        </div>
                        
                        <div class="title">Quick Actions</div>
                        <div class="row column-6">
                            <button data-action="ban" class="action">Ban</button>
                            <button data-action="kick" class="action">Kick</button>
                            <button data-action="community-service" class="action">Community Service</button>
                            <button data-action="ban" class="action">Ban</button>
                            <button data-action="kill" class="action">Kill</button>
                            <button data-action="revive" class="action">Revive</button>
                        </div>
                        <div class="row column-6">
                            <button data-action="heal" class="action">Heal</button>
                            <button data-action="armour" class="action">Full armour</button>
                            <button class="action">example</button>
                            <button class="action">example</button>
                            <button class="action">example</button>
                            <button class="action">example</button>
                        </div>

                        <script>
                            const actions = document.querySelectorAll(".page#overview .action");

                            actions.forEach(action => {
                                action.addEventListener("click", function(event) {
                                    clearModal();
                                    if (action.getAttribute("data-action") == "ban") {
                                        modalTitle.textContent = `Ban player (${playerData.id})`;
                                        modalContent.innerHTML = `
<form id="ban-form">
    <label for="ban-reason">Ban Reason</label>
    <input type="text" name="ban-reason" placeholder="Mass RDM">

    <label for="ban-length">Ban Length</label>
    <select name="ban-length">
        <option value="1h">1 Hour</option>
        <option value="6h">6 Hours</option>
        <option value="12h">12 Hours</option>
        <option value="1d">1 Day</option>
        <option value="3d">3 Days</option>
        <option value="1w">1 Week</option>
        <option value="1m">1 Month</option>
        <option value="p">Permanent</option>
        <option value="custom">Custom</option>
    </select>

    <label class="hidden" for="ban-length-custom">Ban Length (custom)</label>
    <input class="hidden" type="text" name="ban-length-custom" placeholder="1y 1M 1w 1d 12h 10m">

    <label for="additional-info">Additional info</label>
    <input type="text" name="additional-info" placeholder="clip URL">
    
    <input type="submit" value="Ban Player">
</form>`;
                                        const banForm = modalContent.querySelector("form#ban-form");
                                        const banReasonEl = banForm.querySelector("input[name=ban-reason]");
                                        const banLengthEl = modalContent.querySelector("select[name=ban-length]");
                                        const customBanLengthEls = modalContent.querySelectorAll("label[for=ban-length-custom], input[name=ban-length-custom]");
                                        const customBanLengthInput = customBanLengthEls[1];
                                        const additionalInfoEl = banForm.querySelector("input[name=additional-info]");
                                        const banFormSubmit = banForm.querySelector("input[type=submit]");
                                        let banFormChanged = false;
                                        function isValidBanLength() {
                                            let stringValue = customBanLengthInput.value;
                                            if (banLengthEl.value != "custom") {
                                                stringValue = banLengthEl.value;
                                            }
                                            const values = stringValue.split(" ");
                                            let valid = true;
                                            let timeInHours = 0;
                                            values.forEach(value => {
                                                const chars = value.split('');
                                                let time = "";
                                                let type = "";
                                                for (let index = 0; index < chars.length; index++) {
                                                    const char = chars[index];
                                                    if(!isNaN(Number.parseInt(char))) {
                                                        time += char;
                                                    } else {
                                                        const validTypes = {
                                                            "m": 1 / 60,
                                                            "h": 1,
                                                            "d": 24,
                                                            "w": 24 * 7,
                                                            "M": 24 * 30,
                                                            "y": 24 * 365
                                                        }
                                                        if (!validTypes[char.toLowerCase()]) {
                                                            valid = false;
                                                            break;
                                                        }
                                                        if (type == "") {
                                                            if (char == "M") {
                                                                timeInHours += time * validTypes[char];
                                                            } else {
                                                                timeInHours += time * validTypes[char.toLowerCase()];
                                                            }
                                                            type = char;
                                                        }
                                                    }
                                                }
                                                if (value != "" && (time == "" || type == "")) {
                                                    valid = false;
                                                }
                                            });
                                            if (stringValue == ""){
                                                valid = false;
                                            };
                                            if (valid) {
                                                if (timeInHours > 24 * 365 * 10) {
                                                    timeInHours = 24 * 365 * 10;
                                                }
                                                return timeInHours;
                                            } else {
                                                return valid;
                                            }
                                        }
                                        banReasonEl.addEventListener("input", function(event) {
                                            banReasonEl.classList.toggle("changes", banReasonEl.value != "");
                                            banFormChanged = banReasonEl.value != "";
                                            if (banLengthEl.value == "custom") {
                                                banFormChanged = banFormChanged && isValidBanLength();
                                            }

                                            banFormSubmit.classList.toggle("changes", banFormChanged)
                                        })
                                        banLengthEl.addEventListener("change", function(event) {
                                            banFormChanged = banReasonEl.value != "";
                                            if (banLengthEl.value == "custom") {
                                                customBanLengthEls.forEach(el => {
                                                    el.classList.remove("hidden");
                                                });
                                                banFormChanged = banFormChanged && isValidBanLength();
                                            } else {
                                                customBanLengthEls.forEach(el => {
                                                    el.classList.add("hidden");
                                                });
                                            }
                                            banFormSubmit.classList.toggle("changes", banFormChanged)
                                        })
                                        customBanLengthInput.addEventListener("input", function(event) {
                                            const isValid = isValidBanLength();
                                            banFormChanged = banReasonEl.value != "" && isValid;
                                            customBanLengthInput.classList.toggle("invalid", !isValid)
                                            banFormSubmit.classList.toggle("changes", banFormChanged)
                                        })
                                        banForm.addEventListener("submit", async function(event) {
                                            event.preventDefault();
                                            timeInHours = isValidBanLength();

                                            if (banLengthEl.value == "p") {
                                                timeInHours = 10 * 24 * 365;
                                            }
                                            if (!timeInHours || banReasonEl.value == "") return;
                                            console.log(timeInHours);
                                            
                                            const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
                                            const response = await fetch(url, {
                                                method: "POST",
                                                headers: {
                                                    "Content-Type": "application/json",
                                                },
                                                body: JSON.stringify({
                                                    action: "ban-player",
                                                    playerId: playerData.id,
                                                    reason: banReasonEl.value,
                                                    time: timeInHours,
                                                    additional_info: additionalInfoEl.value,
                                                }),
                                            });
                                            const text = await response.text();
                                            console.log("Response body:", text);
                                            await setServerData();
                                        })
                                    }
                                    openModal();
                                })
                            });
                        </script>
                    </div>
                    <div class="page" id="inventory">
                        <div class="title">
                            <div class="left">
                                Inventory
                            </div>
                            <div class="right">
                                <input type="reset" form="inventory-form" value="Reset">
                                <input type="submit" id="inventory-form-submit" form="inventory-form" value="Save Changes">
                            </div>
                        </div>
                        <div class="search-inventory-container">
                            <input type="text" placeholder="Search..." name="search-inventory-input" id="search-inventory-input">
                        </div>
                        <div id="no-content">No items was found with the search: </div>
                        <form id="inventory-form"></form>
                        <script>
                            let searchInventoryInput = document.querySelector(".page#inventory .search-inventory-container #search-inventory-input")
                            let inventoryForm = document.querySelector(".page#inventory form#inventory-form");
                            let inventoryFormSubmit = document.querySelector(".page#inventory #inventory-form-submit");
                            let noContent = document.querySelector(".page#inventory #no-content");
                            let changedDetectedInventory = false;
                            function updateInventoryForm() {
                                const search = searchInventoryInput.value.toLowerCase();
                                [...inventoryForm.children].forEach(child => {
                                    const input = child.querySelector("input");
                                    const item = playerData.inventory.find((element) => element.name == input.getAttribute("data-item"));
                                    const isHidden = !(item.name.toLowerCase().includes(search) || item.label.toLowerCase().includes(search));
                                    child.classList.toggle("hidden", isHidden);
                                });

                                let counter = 0;
                                [...inventoryForm.children].forEach(child => {
                                    if (!child.classList.contains("hidden")) {
                                        counter ++;
                                    }
                                });
                                
                                noContent.classList.toggle("hidden", counter != 0);
                                inventoryForm.classList.toggle("hidden", counter == 0);
                                if (counter == 0) {
                                    noContent.innerHTML = `No items was found with the search: "${searchInventoryInput.value}"`;
                                }
                            }

                            inventoryForm.addEventListener("submit", async function(event) {
                                event.preventDefault();
                                let items = [];
                                [...inventoryForm.children].forEach(child => {
                                    const input = child.querySelector("input");
                                    const item = input.getAttribute("data-item");
                                    const isChanged = input.getAttribute("data-changedetected");
                                    if (isChanged == 1) {
                                        items.push({
                                            name: item,
                                            value: input.value
                                        })
                                    }
                                });
                                const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
                                const response = await fetch(url, {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json",
                                    },
                                    body: JSON.stringify({
                                        action: "modify-inventory",
                                        playerId: playerData.id,
                                        changed: items,
                                    }),
                                });
                                const text = await response.text();
                                console.log("Response body:", text);
                                await setServerData();
                            })

                            inventoryForm.addEventListener("reset", async function(event) {
                                toggleSaveButtonInventory(false);
                            })


                            function toggleSaveButtonInventory(value = null) {
                                if (value != null) {
                                   changedDetectedInventory = value; 
                                } else {
                                    changedDetectedInventory = !changedDetectedInventory;
                                }
                                inventoryFormSubmit.classList.toggle("changes", changedDetectedInventory);
                            }

                            function addInputsInventory() {
                                playerData.inventory.forEach(item => {
                                    inventoryForm.innerHTML += `
                                        <div class="item">
                                            <label for="inventory-item-${item.name}">${item.label} (${item.name})</label>
                                            <input type="number" data-item="${item.name}" value="${item.value}" name="inventory-item-${item.name}" id="inventory-item-${item.name}">
                                        </div>
                                    `;
                                });

                                [...inventoryForm.children]
                                    .sort((a, b) => a.textContent.localeCompare(b.textContent))
                                    .forEach(node => inventoryForm.appendChild(node));

                                const items = inventoryForm.querySelectorAll(".item");
                                for (let index = 0; index < inputs.length; index++) {
                                    const item = items[index];
                                    const input = item.querySelector("input");

                                    item.addEventListener("click", function(event) {
                                        if (event.target == item) {
                                            input.select();
                                        }
                                    })

                                    input.addEventListener("input", function() {
                                        const value = parseInt(input.value);
                                        const item = playerData.inventory.find((element) => element.name == input.getAttribute("data-item"));
                                        if (value != item.value && !isNaN(value)) {
                                            input.setAttribute("data-changedetected", 1);
                                        } else {
                                            input.setAttribute("data-changedetected", 0);
                                        }

                                        let changed = false;
                                        inputs.forEach(input => {
                                            if (input.getAttribute("data-changedetected") == 1) {
                                                changed = true;
                                            }
                                        });
                                        if (changedDetectedInventory != changed) {
                                            toggleSaveButtonInventory();
                                        }
                                    })
                                }
                            }
                            
                            addInputsInventory();
                            updateInventoryForm();
                            addDataUpdater(function() {
                                [...inventoryForm.children].forEach(child => {
                                    const input = child.querySelector("input");
                                    const item = playerData.inventory.find((element) => element.name == input.getAttribute("data-item"));
                                    input.placeholder = item.value;
                                });
                            })

                            searchInventoryInput.addEventListener("input", function() {
                                updateInventoryForm();
                            });
                        </script>
                    </div>
                    <div class="page" id="vehicles"></div>
                    <div class="page" id="identifiers"></div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
let activeFilter = "overview";
// let activeFilter = "inventory";
const pageTitle = document.querySelector(".content.player .title");
const filters = document.querySelectorAll(".content.player .filters .filter");
const pages = document.querySelectorAll(".content.player .page");
filters.forEach(filter => {
    filter.id = filter.textContent.trim().toLowerCase();

    filter.addEventListener("click", function() {
        document.querySelector(`.filters .filter#${activeFilter}`).classList.remove("active");
        document.querySelector(`.page#${activeFilter}`).classList.remove("active");
        activeFilter = filter.id;
        filter.classList.add("active");
        document.querySelector(`.page#${activeFilter}`).classList.add("active");
    })
});
pages.forEach(page => {
    if (page.id == activeFilter) {
        page.classList.add("active")
    }
});
filters.forEach(filter => {
    if (filter.id == activeFilter) {
        filter.classList.add("active")
    }
});
</script>

<script src="<?php echo BASE_URL . '/assets/script/main.js?v=' . filemtime($_SERVER['DOCUMENT_ROOT'] . parse_url(BASE_URL, PHP_URL_PATH) . '/assets/script/main.js'); ?>"></script>