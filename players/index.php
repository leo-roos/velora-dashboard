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

include __DIR__ . "/../includes/layouts/head.php";
include __DIR__ . "/../config.nav.php";

require_once "actions.php";
require_once "../functions.js.php";

if (!isset($playerData)) {
    header("Location: " . BASE_URL . "/?page=players");
    exit();
}

$currentPage;
$page;
foreach (NAVIGATION as $item) {
    if ($item['url'] === "players") {
        $currentPage = $item["url"];
        $page = $item;
        $page["parentPage"] = $playerData->id;
        break;
    }
}
?>

<div id="container">
    <?php include_once "../includes/components/modal.php"; ?>
    
    <?php include_once __DIR__ . '/../includes/layouts/sidebar.php'; ?>
    <main class="dashboard">
        <?php include_once __DIR__ . '/../includes/components/header.php'; ?>

        <div class="content player">
            <div class="players">
                <input class="search" type="search" name="search" id="search" placeholder="player name" required autocomplete="off">

                <?php
                $fakeElement = '<a href="players/1" class="item">Leo (1)</a>';
                $fakeElements = array_map(
                    fn() => $fakeElement,
                    range(1, 20)
                );
                renderScrollCard([
                    "id" => "players-list",
                    "elements" => $fakeElements
                ]);
                ?>

                <script>
                    let searchValue = "";
                    document.addEventListener("DOMContentLoaded", function() {
                        const search = document.querySelector("input.search");
                        search.addEventListener("input", function(data) {
                            searchValue = search.value;
                            updatePlayers();
                        })
                    })

                    const content = document.querySelector(".stat#players-list .content");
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
                                    <a href="./${player.player_id}" class="item">${player.name} (${player.id})</a>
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
                    <button class="filter">
                        Logs
                    </button>
                    <?php if(isset($playerAccountData)): ?>
                        <button class="filter">
                            Account
                        </button>
                    <?php endif; ?>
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
                                <div class="name">
                                    <?php echo htmlspecialchars($playerData->name) ?>
                                    <?php if(isset($playerAccountData)) {
                                        echo "($playerAccountData->account_name)";
                                    } ?>
                                </div>
                                <div class="id">
                                    Player Id: <?php echo htmlspecialchars($playerData->id) ?>
                                </div>
                            </div>

                            <div class="badges">
                                <?php include "../includes/components/badges/admin.php"; ?>
                                <?php include "../includes/components/badges/banned.php"; ?>
                                <?php include "../includes/components/badges/community-service.php"; ?>
                                <?php include "../includes/components/badges/vip.php"; ?>
                            </div>

                            <script type="module">
                                const badgesEl = document.querySelector(".content.player .container .page-container .info .right .badges");

                                const isCommunityService = hasCommunityService(playerData.id);
                                if (isCommunityService) {
                                    const badgeEl = badgesEl.querySelector(".community-service");
                                    badgeEl.textContent = `Community Service (${isCommunityService}x left)`;
                                }

                                let banData;
                                function updateBanBadge() {
                                    const badgeEl = badgesEl.querySelector(".banned");
                                    badgeEl.classList.toggle("shown", banData != null);
                                    if (banData) {
                                        const {
                                            timeLeftLabel,
                                            timeHasPassed
                                        } = getTimeLeftLabel(banData.banned_till * 1000);
                                        
                                        badgeEl.textContent = `Banned (${timeLeftLabel} left)`;
                                        badgeEl.href = `../logs/${banData.action_id}`;
                                    }
                                }

                                addDataUpdater(function() {
                                    const dateNow = new Date();
                                    const newBanData = serverData.bans.find((ban) => ban.player_id == playerData.player_id && ban.active == 1 && ban.banned_till > Math.floor(dateNow.getTime()/1000))
                                    if (JSON.stringify(newBanData) != JSON.stringify(banData)) {
                                        banData = newBanData;
                                        updateBanBadge();
                                    }
                                })
                            </script>
                        </div>
                    </div>

                    <?php
                    $pages = [
                        "overview",
                        "inventory",
                        "vehicles",
                        "identifiers",
                        "logs",
                    ];

                    if(isset($playerAccountData)) {
                        array_push($pages, "account");
                    }

                    foreach ($pages as $key => $value) {
                        echo "<div class=\"page\" id=\"$value\">";
                        include_once "../includes/views/player/$value.php";
                        echo "</div>";
                    };
                    ?>
                </div>
            </div>
        </div>
    </main>
	<?php include_once __DIR__ . '/../includes/components/notifications.php'; ?>
</div>

<script>
let activeFilter = "overview";

<?php if (isset($_GET["page"])) {
    $selectedPage = null;
    foreach ($pages as $key => $value) {
        if ($value == $_GET["page"]) {
            $selectedPage = $value;
        }
    }
    if (isset($selectedPage)) {
        echo "activeFilter = \"$selectedPage\";";
    }
} ?>
// let activeFilter = "identifiers";
// let activeFilter = "inventory";
const pageTitle = document.querySelector(".content.player .title");
const filters = document.querySelectorAll(".content.player .container > .filters .filter");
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

<?php require_once __DIR__ . "/../includes/forms/index.php"; ?>
<?php include_once __DIR__ . "/../includes/layouts/footer.php";?>