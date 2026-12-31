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
const searchel = document.querySelector(".content.admins input.search");
searchel.addEventListener("input", function(data) {
    updateAccounts();
})

let accountData;
function handleAccountClick(account_id) {
    const account = serverData.adminAccounts.find((a) => a.account_id == account_id);
    if (!account) return;
    accountData = account;
    
    clearModal();
    loadAdminAccountForm();
    openModal();
}

const content = document.querySelector(".stat#admins-list .content");
function updateAccounts() {
    let innerHTML = "";
    serverData.adminAccounts
        .filter((account) => {
            const search = searchel.value.toLowerCase();
            return (
                account.account_name.toLowerCase().includes(search) || 
                account.account_id.toString().includes(search)
            );
        })
        .forEach((account) => {
        innerHTML += `
            <a onclick="handleAccountClick(${account.account_id})" href="#" class="item">${account.account_name} (${account.account_id})</a>
        `;
    });
    if (innerHTML == "") {
        innerHTML = `<div class="no-content">No accounts was found with the search: "${searchel.value}"</div>`;
    }
    if (serverData.adminAccounts.length == 0) {
        innerHTML = `<div class="no-content">No accounts are registered</div>`;
    }
    if (content.innerHTML != innerHTML) {
        content.innerHTML = innerHTML;
    }
}

addDataUpdater(function(oldData) {
    if (JSON.stringify(serverData.adminAccounts) != JSON.stringify(oldData.adminAccounts)) {
        updateAccounts();
    }
})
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