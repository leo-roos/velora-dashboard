<?php if (isset($logData->data->oldAccountName) && isset($logData->data->newAccountName)): ?>
<div class="row column-1">
    <?php renderCard([
        "title" => "Old Account Name",
        "icon" => "fa-light fa-text",
        "value" => $logData->data->oldAccountName,
    ]) ?>
</div>
<div class="row column-1">
    <?php renderCard([
        "title" => "New Account Name",
        "icon" => "fa-light fa-text",
        "value" => $logData->data->newAccountName,
    ]) ?>
</div>
<?php endif; ?>

<?php if (isset($logData->data->oldAccountPermissions) && isset($logData->data->newAccountPermissions)):
function logGetCheckBoxHTML($key, $value, $parent = null) {
    $parentPart = ($parent !== null) ? "-$parent" : '';
    $id = "admin-account-permissions{$parentPart}-{$key}";
    $label = ucfirst($key);
    $isChecked = $value == true ? "checked" : "";

    return "<div>
        <input $isChecked disabled type=\"checkbox\" id=\"$id\" name=\"admin-account-permissions[]\" value=\"$key\" />
        <label for=\"$id\">$label</label>
    </div>";
}

function getPermissionListContent($array) {
    $htmlValue = "<div class=\"admin-account-permissions\">";

    foreach ($array as $key => $value) {
        if (is_object($value) || is_array($value)) {
            $id = "admin-account-permissions-{$key}";

            $categoryValue = "";
            $amountChecked = 0;
            foreach ($value as $key2 => $value2) {
                if ($value2 == true) {
                    $amountChecked++;
                }
                $categoryValue .= logGetCheckBoxHTML($key2, $value2, $key);
            }

            $arrayCount = count((array) $value);
            $isChecked = $amountChecked == $arrayCount ? "checked" : "";
            $isIndeterminate = ($amountChecked < $arrayCount && $amountChecked > 0) ? "data-indeterminate=\"true\"" : "";

            $htmlValue .= "<div class=\"category\">
                <input $isChecked $isIndeterminate disabled type=\"checkbox\" id=\"$id\" />
                <label for=\"$id\">" . ucfirst($key) . "</label>
                <div class=\"inputs\">";

            $htmlValue .= $categoryValue;

            $htmlValue .= "</div></div>";
        } else {
            $htmlValue .= logGetCheckBoxHTML($key, $value);
        }
    }

    $htmlValue .= "</div>";

    return $htmlValue;
}

?>
<div class="row column-1">
    <?php
    renderCard([
        "id" => "old-account-permissions",
        "title" => "Old Account Permissions",
        "icon" => "fa-light fa-list-radio",
        "content" => getPermissionListContent($logData->data->oldAccountPermissions)
    ]);
    ?>
</div>
<div class="row column-1">
    <?php
    renderCard([
        "id" => "new-account-permissions",
        "title" => "New Account Permissions",
        "icon" => "fa-light fa-list-radio",
        "content" => getPermissionListContent($logData->data->newAccountPermissions)
    ]);
    ?>
</div>

<div class="row column-1">
    <?php
    $differenceList = [];
    foreach ($logData->data->newAccountPermissions as $key => $value) {
        foreach ($value as $key2 => $value2) {
            $oldValue = $logData->data->oldAccountPermissions->$key->$key2 ?? false;

            if ($oldValue != $value2) {
                $differenceList[$key][$key2] = $value2;
            }
        }
    }
    renderCard([
        "id" => "account-permissions-difference",
        "title" => "Account Permissions Difference",
        "icon" => "fa-light fa-not-equal",
        "content" => getPermissionListContent($differenceList)
    ]) ?>
</div>

<script type="module">
    document.querySelectorAll('.admin-account-permissions input[data-indeterminate=\"true\"]').forEach(checkBox => {
        checkBox.indeterminate = true;
    });
</script>
<?php endif; ?>