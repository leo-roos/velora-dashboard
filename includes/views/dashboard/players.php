<div class="hero">
    <div class="title">Players Dashboard</div>
</div>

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
            <a href="players/${player.player_id}" class="item">${player.name} (${player.id})</a>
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