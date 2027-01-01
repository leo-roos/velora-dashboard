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

<div class="title">Account data</div>
<form class="player-account">
    <label for="admin-account-id">Account ID</label>
    <input type="text" name="admin-account-id" disabled value="<?= htmlspecialchars($playerAccountData->account_id) ?>">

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

    <input type="submit" class="disabled" value="Submit">
</form>

<script type="module">
    const formEl = document.querySelector("form.player-account");
    const nameEl = formEl.querySelector("input[name=admin-account-name]");
    const parentPermissionsInputsEl = formEl.querySelectorAll(".admin-account-permissions .category > input[type=checkbox]");
    
    const formElSubmit = formEl.querySelector("input[type=submit]");
    let formElChanged = false;

    formEl.querySelector("input[name=admin-account-id]").value = playerAccountData.account_id;
    nameEl.value = playerAccountData.account_name;

    const permissions = structuredClone(playerAccountData.permissions);

    function isFormValid() {
        let changed = false;
        
        for (const key in permissions) {
            for (const subKey in permissions[key]) {
                const currentValue = permissions[key][subKey];
                const oldValue = playerAccountData.permissions[key]?.[subKey] ?? false;

                if (currentValue != oldValue) {
                    changed = true;
                    break;
                }
            }

            if (changed) break;
        }

        formElSubmit.classList.toggle("changes", (changed || nameEl.value != playerAccountData.account_name) && nameEl.value.length < 255 && nameEl.value.length > 0)
        return changed;
    }

    nameEl.addEventListener("input", function(event) {
        isFormValid();
    })

    function setDefaults() {
        parentPermissionsInputsEl.forEach(parentInput => {
            const inputsEl = parentInput.parentElement.querySelectorAll(".inputs input[type=checkbox]")
            const category = parentInput.id.split("-")[3];
            inputsEl.forEach(input => {
                const subKey = input.id.split("-")[4];
                input.checked = playerAccountData.permissions[category][subKey];
            });
            updateInput(parentInput, inputsEl);
        });
    }
    
    function updateInput(parentInput, inputsEl) {
        let checkedCount = 0;
        for (const input of inputsEl) {
            if (input.checked) {
                checkedCount++;
            }
        }

        parentInput.checked = checkedCount === inputsEl.length;
        parentInput.indeterminate = checkedCount !== 0 && checkedCount !== inputsEl.length;
        isFormValid();
    }

    parentPermissionsInputsEl.forEach(parentInput => {
        const inputsEl = parentInput.parentElement.querySelectorAll(".inputs input[type=checkbox]")
        const category = parentInput.id.split("-")[3];
        parentInput.addEventListener("change", function(event) {
            inputsEl.forEach(input => {
                const subKey = input.id.split("-")[4];
                permissions[category][subKey] = parentInput.checked;
                input.checked = parentInput.checked;
            });

            updateInput(parentInput, inputsEl);
        });
        inputsEl.forEach(input => {
            const subKey = input.id.split("-")[4];
            input.addEventListener("change", function(event) {
                permissions[category][subKey] = input.checked;
                updateInput(parentInput, inputsEl);
            });
        });
        updateInput(parentInput, inputsEl);
    });

    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();

        const IsValid = isFormValid();

        let newName;
        let newPermissions;

        if(IsValid) {
            newPermissions = permissions;
        }
        if(nameEl.value != playerAccountData.account_name && (nameEl.value.length < 255 || nameEl.value.length != 0)) {
            newName = nameEl.value;
        }

        if (newPermissions == null && newName == null) {
            return;
        }

        const actionData = {
            account_id: playerAccountData.account_id,
            player_id: playerAccountData.player_id,
            newName: newName,
            newPermissions: newPermissions,
        }
        const json = await sendAction("change-admin-account-data", actionData);
        console.log("Response body:", json);

        // if (json?.data?.code == "PLAYER_KICKED") {
        //     console.log(json.message)
        //     createNotification("Player community serviced", "You have community serviced Leo for 7 days.", 1000);
        // }

        await setServerData();

        setDefaults();
    })

    setDefaults();
</script>