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

    const permissions = <?= json_encode($defaultPermissions) ?>;

    function isPermissionsChanged() {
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

        return changed;
    }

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
        }
        parentInput.addEventListener("change", function(event) {
            inputsEl.forEach(input => {
                const subKey = input.id.split("-")[4];
                permissions[category][subKey] = parentInput.checked;
                input.checked = parentInput.checked;
            });

            updateInput();
            formElSubmit.classList.toggle("changes", isPermissionsChanged() || nameEl.value != accountData.account_name)
        });
        inputsEl.forEach(input => {
            const subKey = input.id.split("-")[4];
            input.checked = accountData.permissions[category][subKey];
            input.addEventListener("change", function(event) {
                permissions[category][subKey] = input.checked;
                updateInput();

                formElSubmit.classList.toggle("changes", isPermissionsChanged() || nameEl.value != accountData.account_name)
            });
        });
        updateInput();
    });

    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();

        const isPermissionsValueChanged = isPermissionsChanged();

        if(!isPermissionsValueChanged && nameEl.value == accountData.account_name) {
            return;
        }

        // if (reasonEl.value == "" || amountEl == "") return;
        // if (amountEl.value <= 0) {
        //     return;
        // }

        // const actionData = {
        //     playerId: playerData.id,
        //     reason: reasonEl.value,
        //     amount: amountEl.value,
        //     additional_info: additionalInfoEl.value,
        // }
        // const json = await sendAction("admin-account-player", actionData);
        // console.log("Response body:", json);

        // if (json?.data?.code == "PLAYER_KICKED") {
        //     console.log(json.message)
        //     createNotification("Player community serviced", "You have community serviced Leo for 7 days.", 1000);
        // }

        // closeModal();

        // await setServerData();
    })
}
</script>