<?php
$typeFilters = [
    "ban-player" => "Ban",
    "change-admin-account-data" => "Change Account Data",
    "change-ban-data" => "Change Ban Data",
    "kick-player" => "Kick",
    "modify-job" => "Modify Job",
    "modify-account" => "Modify Account",
    "modify-inventory" => "Modify Inventory",
    "kill-player" => "Kill Player",
    "revive-player" => "Revive Player",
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