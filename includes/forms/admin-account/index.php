<?php
$defaultPermissions = [
    "players" => [
        "ban" => false,
        "kick" => false,
        "communityService" => false,
        "revive" => false,
        "kill" => false,
        "heal" => false,
        "armour" => false,
    ]
];

function formGetCheckBoxHTML($key, $value, $parent = null) {
    $parentPart = ($parent !== null) ? "-$parent" : '';
    $id = "admin-account-permissions{$parentPart}-{$key}";
    $label = ucfirst($key);

    return "<div>
        <input type=\"checkbox\" id=\"$id\" name=\"admin-account-permissions[]\" value=\"$key\" />
        <label for=\"$id\">$label</label>
    </div>";
}
?>

<form id="admin-account-form">
    <label for="admin-account-id">Account ID</label>
    <input type="text" name="admin-account-id" disabled>

    <label for="admin-account-player-id">Player ID</label>
    <input type="text" name="admin-account-player-id" disabled>

    <label for="admin-account-name">Name</label>
    <input type="text" name="admin-account-name" placeholder="Leo">
    
    <div class="admin-account-permissions">
        <label>Player Permissions</label>
        <?php foreach ($defaultPermissions as $key => $value) {
            if(gettype($value) != "array") {
                echo formGetCheckBoxHTML($key, $value, null);
            } else {
                $id = "admin-account-permissions-{$key}";
                echo "<div class=\"category\">
                    <input type=\"checkbox\" id=\"$id\" name=\"admin-account-permissions[]\" value=\"$key\" />
                    <label for=\"$id\">" . ucfirst($key) . "</label>
                    <div class=\"inputs\">
                    ";
                foreach ($value as $key2 => $value2) {
                    echo formGetCheckBoxHTML($key2, $value2, $key);
                }
                echo "</div>";
                echo "</div>";
            }
        } ?>
    </div>

    <input type="submit" value="Submit">
</form>