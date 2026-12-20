<div class="hero">
    <div class="title">Logbook Dashboard</div>
</div>

<div class="title">Filters</div>
<div class="filters">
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
let searchValue = "";
const searchLogBookTable = document.querySelector("input.search");
search.addEventListener("input", function(data) {
    searchValue = search.value;
    updateLogs();
})

const headerEl = `
    <div class="row header">
        <div class="cell">ID</div>
        <div class="cell">Action</div>
        <div class="cell">Staff</div>
        <div class="cell">Target</div>
        <div class="cell">Date</div>
    </div>
`;

const actionLabels = {
    "ban-player": "Ban",
    "kick-player": "Kick",
    "modify-job": "Modify Job",
    "modify-account": "Modify Account",
    "heal-player": "Heal Player",
    "armour-player": "Armour Player",
};

function updateLogs() {
    let innerHTML = "";
    serverData.logs
        .filter((log) => {
            const search = searchValue.toLowerCase();
            return (
                log.staff_name.toLowerCase().includes(search) ||
                log.target_name?.toString().includes(search) ||
                log.action_id.toString().includes(search) ||
                log.target_id?.toString().includes(search) ||
                log.staff_id.toString().includes(search)
            );
        })
        .forEach((log) => {
            const actionInfoURL = `logs/${log.action_id}`;
            const actionDate = new Date(log.action_date * 1000);
            const pad = (number) => String(number).padStart(2, '0');
            const dateLabel = `${actionDate.getFullYear()}-${pad(actionDate.getMonth() + 1)}-${pad(actionDate.getDate())} ${pad(actionDate.getHours())}:${pad(actionDate.getMinutes())}:${pad(actionDate.getSeconds())}`;

            innerHTML += `
                <a href="${actionInfoURL}" class="row item">
                    <div class="cell">${log.action_id}</div>
                    <div class="cell">${actionLabels[log.type] || log.type}</div>
                    <div class="cell">${log.staff_name}</div>
                    <div class="cell">${log.target_name || ""}</div>
                    <div class="cell">${dateLabel}</div>
                </a>
            `;
        });

    if (innerHTML == "") {
        innerHTML = `<div class="no-content">No action was found with the search: "${searchValue}"</div>`;
    } else {
        innerHTML = headerEl + innerHTML;
    }
    if (serverData.logs.length == 0) {
        innerHTML = `<div class="no-content">No actions have been registered</div>`;
    }
    if (logBookTable.innerHTML != innerHTML) {
        logBookTable.innerHTML =  innerHTML;
    }
}

addDataUpdater(function() {
    updateLogs();
})
</script>