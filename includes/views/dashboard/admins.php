<?php

$url = "https://fivem.lajo.dev/velora/api/get-player-accounts";
$options = [
    "http" => [
        "method" => "POST",
        "header" =>
            "Authorization: Bearer " . API_KEY . "\r\n" .
            "Content-Type: application/json\r\n" .
            "Accept: application/json\r\n",
    ]
];

$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);
$accounts = json_decode($response)->data;

?>

<div class="hero">
    <div class="title">Accounts Dashboard</div>
</div>

<input class="search" type="search" name="search" id="search" placeholder="Account name" required autocomplete="off">

<?php
$fakeElement = '<a href="" class="item">Leo (1)</a>';
$fakeElements = array_map(
    fn() => $fakeElement,
    range(1, 20)
);
renderScrollCard([
    "id" => "admins-list",
    "elements" => $fakeElements
]);
?>

<script>
const accountsList = <?= json_encode($accounts); ?>;
const searchel = document.querySelector(".content.admins input.search");
searchel.addEventListener("input", function(data) {
    updateAccounts();
})

let accountData;
function handleAccountClick(account_id) {
    const account = accountsList.find((a) => a.account_id == account_id);
    if (!account) return;
    accountData = account;
    
    clearModal();
    loadAdminAccountForm();
    openModal();
}

const content = document.querySelector(".stat#admins-list .content");
function updateAccounts() {
    let innerHTML = "";
    accountsList
        .filter((account) => {
            const search = searchel.value.toLowerCase();
            return (
                account.name.toLowerCase().includes(search) || 
                account.account_id.toString().includes(search)
            );
        })
        .forEach((account) => {
        innerHTML += `
            <a onclick="handleAccountClick(${account.account_id})" href="#" class="item">${account.name} (${account.account_id})</a>
        `;
    });
    if (innerHTML == "") {
        innerHTML = `<div class="no-content">No accounts was found with the search: "${searchel.value}"</div>`;
    }
    if (accountsList.length == 0) {
        innerHTML = `<div class="no-content">No accounts are registered</div>`;
    }
    if (content.innerHTML != innerHTML) {
        content.innerHTML = innerHTML;
    }
}

updateAccounts();
</script>

<!-- 
<?php
    echo $_SESSION["player_id"];
    echo "<br>";
    echo $_SESSION["account_id"];
    echo "<br>";
    echo $_SESSION["account_name"];
    echo "<br>";
    echo $_SESSION["account_permissions"];
    echo "<br>";
?> -->