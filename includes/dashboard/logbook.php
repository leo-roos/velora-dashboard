<div class="hero">
    <div class="title">Logbook Dashboard</div>
</div>

<?php

$typeFilters = [
    "ban-player" => "Ban",
    "change-ban-data" => "Change Ban Data",
    "kick-player" => "Kick",
    "modify-job" => "Modify Job",
    "modify-account" => "Modify Account",
    "heal-player" => "Heal Player",
    "armour-player" => "Armour Player",
];
$defaultSortBy = [
    "type" => "action_id",
    "sort" => "desc"
];
$sortByFilters = [
    "action_id" => "ID",
    "type" => "Type",
];
?>

<script>
const typeFilters = <?= json_encode($typeFilters, JSON_HEX_TAG) ?>;
const defaultSortBy = <?= json_encode($defaultSortBy, JSON_HEX_TAG) ?>;
const sortByFilters = <?= json_encode($sortByFilters, JSON_HEX_TAG) ?>;
</script>

<div class="title">Filters</div>
<div class="filters">
    <div class="filter">
        <label for="filter-type">Type</label>
        <select id="filter-type" name="filter-type" multiple size="3">
            <option value="all">All</option>
            <?php foreach ($typeFilters as $key => $value): ?>
                <option value="<?= $key ?>"><?= $value ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter">
        <label for="filter-sort-by">Sort by</label>
        <select id="filter-sort-by" name="filter-sort-by">
            <?php foreach ($sortByFilters as $key => $value): ?>
                <option value="<?= "$key-asc" ?>" <?php if($defaultSortBy["type"] == $key && $defaultSortBy["sort"] == "asc") {echo "selected";} ?>><?= $value ?> asc</option>
                <option value="<?= "$key-desc" ?>" <?php if($defaultSortBy["type"] == $key && $defaultSortBy["sort"] == "desc") {echo "selected";} ?>><?= $value ?> desc</option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<input class="search" type="search" name="search" id="search" placeholder="Search" required autocomplete="off">

<div id="logbook-container">
    <div class="logbook-table">
        <div class="row header">
            <div class="cell">ID</div>
            <div class="cell">Action</div>
            <div class="cell">Staff</div>
            <div class="cell">Target</div>
            <div class="cell">Date</div>
        </div>
        <a href="players/1" class="row item">
            <div class="cell">Ban</div>
            <div class="cell">78</div>
            <div class="cell">356</div>
            <div class="cell">2026-12-20</div>
        </a>
    </div>
</div>

<script>
const logBookTable = document.querySelector("#logbook-container .logbook-table");
let activeFilters = {
    "type": "all",
    "search": "",
    "sortBy": {
        type: defaultSortBy.type,
        sort: defaultSortBy.sort
    }
};
const searchLogBookTable = document.querySelector("input.search");
const typeSelect = document.querySelector(".filters .filter #filter-type");
const sortBySelect = document.querySelector(".filters .filter #filter-sort-by");
searchLogBookTable.addEventListener("input", function(data) {
    activeFilters.search = search.value;
    updateLogs();
});

typeSelect.addEventListener("change", function(event) {
    const selectedValues = Array.from(typeSelect.selectedOptions).map(opt => opt.value);
    if (selectedValues.includes("all")) {
        Array.from(typeSelect.options).forEach(option => {
            if (option.value != "all") {
                option.selected = false;
            }
        });
        activeFilters.type = "all";
    } else {
        activeFilters.type = selectedValues;
    }
    console.log(selectedValues)
    updateLogs();
});

sortBySelect.addEventListener("change", function(event) {
    const splitString = sortBySelect.value.split("-");
    activeFilters.sortBy.type = splitString[0];
    activeFilters.sortBy.sort = splitString[1];
    updateLogs();
});

const headerEl = `
    <div class="row header">
        <div class="cell id">ID</div>
        <div class="cell action">Action</div>
        <div class="cell staff">Staff</div>
        <div class="cell target">Target</div>
        <div class="cell date">Date</div>
    </div>
`;

function updateLogs() {
    let innerHTML = "";
    serverData.logs
        .filter((log) => {
            const search = activeFilters.search.toLowerCase();
            if (activeFilters.type != "all") {
                if (!activeFilters.type.includes(log.type)) {
                    return false;
                }
            }
            return (
                log.staff_name.toLowerCase().includes(search) ||
                log.target_name?.toString().includes(search) ||
                log.action_id.toString().includes(search) ||
                log.target_id?.toString().includes(search) ||
                log.staff_id.toString().includes(search)
            );
        })
        .sort((a, b) => {
            const { type, sort } = activeFilters.sortBy;
            const direction = sort === "asc" ? 1 : -1;
            const A = a[type];
            const B = b[type];

            if (typeof A === "string" && typeof B === "string") {
                return A.localeCompare(B) * direction;
            }
            return (A - B) * direction;
        })
        .forEach((log) => {
            const actionDate = new Date(log.action_date * 1000);

            innerHTML += `
                <a href="logs/${log.action_id}" class="row item">
                    <div class="cell id">${log.action_id}</div>
                    <div class="cell action">${typeFilters[log.type] || log.type}</div>
                    <div class="cell staff">${log.staff_name}</div>
                    <div class="cell target">${log.target_name || ""}</div>
                    <div class="cell date">${formatDateToString(actionDate)}</div>
                </a>
            `;
        });

    if (innerHTML == "") {
        innerHTML = `<div class="no-content">No action was found with the active filters.</div>`;
    } else {
        innerHTML = headerEl + innerHTML;
    }
    if (serverData.logs.length == 0) {
        innerHTML = `<div class="no-content">No actions have been registered</div>`;
    }
    if (logBookTable.innerHTML != innerHTML) {
        logBookTable.innerHTML = innerHTML;
    }
}

addDataUpdater(function() {
    updateLogs();
})
</script>