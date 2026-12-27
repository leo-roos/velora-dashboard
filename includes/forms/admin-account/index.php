<?php
$defaultPermissions = [
    "players" => [
        "ban" => true,
        "kick" => true
    ]
];

function getCheckBoxHTML($key, $value) {
    return "<div>
        <input type=\"checkbox\" id=\"admin-account-permissions-$key\" name=\"admin-account-permissions\" value=\"$key\" />
        <label for=\"admin-account-permissions-$key\">$key</label>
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
        <?php foreach ($defaultPermissions as $key => $value): ?>
            <?php if(gettype($value) != "array"): ?>
                <?= getCheckBoxHTML($key, $value); ?>
            <?php else: ?>
                <?php foreach ($value as $key2 => $value2): ?>
                    <?= getCheckBoxHTML($key2, $value2); ?>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <input type="submit" value="Submit">
</form>