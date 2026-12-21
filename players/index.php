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

<?php require_once "actions.php" ?>
<?php require_once "../functions.js.php" ?>

<div id="container">
    <div class="modal-container hidden preload">
        <div class="modal">
            <div class="close">X</div>
            <div class="modal-title"></div>
            <div class="modal-content"></div>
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
       
        document.addEventListener('keydown', (event) => {
            if (event.key === "Escape" && modalCleared == false) {
                closeModal()
            }
        });
    </script>
    
    <?php include_once __DIR__ . '/../includes/sidebar.php'; ?>
    <main class="dashboard">
        <?php include_once __DIR__ . '/../includes/dashboard/header.php'; ?>

        <div class="content player">
            <div class="players">
                <input class="search" type="search" name="search" id="search" placeholder="player name" required autocomplete="off">

                <div class="content" id="players">
                    <?php foreach ($serverData->players as $player): ?>
                        <a href="./<?= $player->id ?>" class="item"><?= $player->name ?> (<?= $player->id ?>)</a>
                    <?php endforeach; ?>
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
                            <div class="player">
                                <div class="name"><?php echo htmlspecialchars($playerData->name) ?></div>
                                <div class="id">Player Id: <?php echo htmlspecialchars($playerData->id) ?></div>
                            </div>

                            <div class="badges">
                                <?php include "badges/admin.php"; ?>
                                <?php include "badges/banned.php"; ?>
                                <?php include "badges/community-service.php"; ?>
                                <?php include "badges/vip.php"; ?>
                            </div>

                            <script>
                                const badgesEl = document.querySelector(".content.player .container .page-container .info .right .badges");
                                badgesEl.innerHTML = "";
                                const badges = {
                                    "admin": `<?php include "badges/admin.php" ?>`,
                                    "banned": `<?php include "badges/banned.php" ?>`,
                                    "community-service": `<?php include "badges/community-service.php" ?>`,
                                    "vip": `<?php include "badges/vip.php" ?>`,
                                };

                                const isCommunityService = hasCommunityService(playerData.id);
                                if (isCommunityService) {
                                    const element = badges["community-service"];
                                    badgesEl.innerHTML += element;
                                    badgesEl.querySelector(".community-service").textContent = `Community Service (${isCommunityService}x left)`;
                                }
                            </script>
                        </div>
                    </div>

                    <?php
                    $pages = [
                        "overview",
                        "inventory",
                        "vehicles",
                        "identifiers",
                    ];

                    foreach ($pages as $key => $value) {
                        echo "<div class=\"page\" id=\"$value\">";
                        require "pages/$value.php";
                        echo "</div>";
                    };
                    ?>
                </div>
            </div>
        </div>
    </main>
	<?php include_once __DIR__ . '/../includes/notifications.php'; ?>
</div>

<script>
let activeFilter = "overview";
// let activeFilter = "identifiers";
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

<?php include_once __DIR__ . "/../includes/footer.php";?>