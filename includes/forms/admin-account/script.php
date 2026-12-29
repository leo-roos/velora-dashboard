<script>
function loadAdminAccountForm() {
    modalTitle.textContent = `Chosen Admin account`;
    modalContent.innerHTML = `<?php require __DIR__ . "/index.php"; ?>`;
    const formEl = modalContent.querySelector("form#admin-account-form");
    const nameEl = formEl.querySelector("input[name=admin-account-name]");
    const parentPermissionsInputsEl = formEl.querySelectorAll(".admin-account-permissions .category > input[type=checkbox]");
    
    const formElSubmit = formEl.querySelector("input[type=submit]");
    let formElChanged = false;

    formEl.querySelector("input[name=admin-account-id]").value = accountData.account_id;
    formEl.querySelector("input[name=admin-account-player-id]").value = accountData.player_id;
    nameEl.value = accountData.account_name;

    const permissions = structuredClone(accountData.permissions);

    function isFormValid() {
        let changed = false;
        for (const key in accountData.permissions) {
            if (!Object.hasOwn(accountData.permissions, key)) continue;
            
            const element = accountData.permissions[key];

            for (const subKey in element) {
                if (!Object.hasOwn(element, subKey)) continue;
                
                const subElement = element[subKey];
                
                if (subElement != permissions[key][subKey]) {
                    changed = true;
                    break;
                }
            }
        }

        formElSubmit.classList.toggle("changes", (changed || nameEl.value != accountData.account_name) && nameEl.value.length < 255 && nameEl.value.length > 0)
        return changed;
    }

    nameEl.addEventListener("input", function(event) {
        isFormValid();
    })

    parentPermissionsInputsEl.forEach(parentInput => {
        const inputsEl = parentInput.parentElement.querySelectorAll(".inputs input[type=checkbox]")
        const category = parentInput.id.split("-")[3];
        function updateInput() {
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
        parentInput.addEventListener("change", function(event) {
            inputsEl.forEach(input => {
                const subKey = input.id.split("-")[4];
                permissions[category][subKey] = parentInput.checked;
                input.checked = parentInput.checked;
            });

            updateInput();
        });
        inputsEl.forEach(input => {
            const subKey = input.id.split("-")[4];
            input.checked = accountData.permissions[category][subKey];
            input.addEventListener("change", function(event) {
                permissions[category][subKey] = input.checked;
                updateInput();
            });
        });
        updateInput();
    });

    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();

        const IsValid = isFormValid();

        let newName;
        let newPermissions;

        if(IsValid) {
            newPermissions = permissions;
        }
        if(nameEl.value != accountData.account_name && (nameEl.value.length < 255 || nameEl.value.length != 0)) {
            newName = nameEl.value;
        }

        if (newPermissions == null && newName == null) {
            return;
        }

        const actionData = {
            account_id: accountData.account_id,
            player_id: accountData.player_id,
            newName: newName,
            newPermissions: newPermissions,
        }
        const json = await sendAction("change-admin-account-data", actionData);
        console.log("Response body:", json);

        // if (json?.data?.code == "PLAYER_KICKED") {
        //     console.log(json.message)
        //     createNotification("Player community serviced", "You have community serviced Leo for 7 days.", 1000);
        // }

        closeModal();

        await setServerData();
    })
}
</script>