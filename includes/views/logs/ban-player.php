<div class="row column-1">
    <?php renderCard([
        "id" => "banReason",
        "title" => "Ban Reason",
        "icon" => "fa-light fa-text",
        "inputs" => [
            [
                "type" => "text",
                "value" => $logData->actionData->ban_reason
            ]
        ],
    ]) ?>

    <script>
        banReasonForm.isValid = (input) => {
            return input.value.length < 255 && input.value != "" && input.value != logData.actionData.ban_reason;
        }
        async function submitBanReasonForm(data, formEl) {
            const actionData = {
                actionId: logData.action_id,
                newReason: data["banReason-0"],
            }
            const json = await sendAction("change-ban-data", actionData);
            console.log("Response body:", json);

            // if (json.data.code == "PLAYER_BANNED") {
            //     console.log(json.message)
            //     createNotification("Player banned", "You have banned Leo for 7 days.", 1000);
            // }

            await setServerData();
        }
        
        addDataUpdater(function() {
            banReasonForm.hasInputsChanged();
        })
    </script>
</div>

<div class="row column-1">
    <?php renderCard([
        "id" => "banExpiry",
        "title" => "Ban Expiry",
        "icon" => "fa-light fa-calendar",
        "inputs" => [
            [
                "type" => "datetime-local"
            ]
        ],
    ]) ?>

    <script>
        const banExpiryEl = document.querySelector(".stat#banExpiry .value");
        const bannedTillDate = new Date(logData.actionData.banned_till * 1000);
        const {
            timeLeftLabel,
            timeHasPassed
        } = getTimeLeftLabel(bannedTillDate);

        const dateTimeInputValue = `${bannedTillDate.getFullYear()}-${pad(bannedTillDate.getMonth() + 1)}-${pad(bannedTillDate.getDate())}T${pad(bannedTillDate.getHours())}:${pad(bannedTillDate.getMinutes())}`;
        const banExpiryInputEl = banExpiryForm.inputEls[0];
        banExpiryInputEl.value = dateTimeInputValue;

        const banExpiryLabelEl = document.createElement("div");
        banExpiryLabelEl.id = "ban-expiry-label";
        banExpiryEl.prepend(banExpiryLabelEl);

        banExpiryForm.isValid = (input) => {
            const dateNow = new Date();
            const date = new Date(input.value);
            const msToMinutes = Math.floor(logData.actionData.banned_till);
            const isChanged = Math.floor(date.getTime() / 1000) != msToMinutes && dateNow < date;
            return isChanged;
        }

        async function submitBanExpiryForm(data, formEl) {
            const date = new Date(data["banExpiry-0"]);

            const actionData = {
                actionId: logData.action_id,
                newDate: date.getTime() / 1000,
            }
            const json = await sendAction("change-ban-data", actionData);
            console.log("Response body:", json);

            // if (json.data.code == "PLAYER_BANNED") {
            //     console.log(json.message)
            //     createNotification("Player banned", "You have banned Leo for 7 days.", 1000);
            // }

            await setServerData();
        }

        function setBanExpiryLabelLoop() {
            const newBannedTillDate = new Date(logData.actionData.banned_till * 1000);
            const newTimeLeft = getTimeLeftLabel(newBannedTillDate);
            if (newTimeLeft.timeHasPassed) {
                banExpiryLabelEl.textContent = `${formatDateToString(newBannedTillDate)} (~ ${newTimeLeft.timeLeftLabel} ago)`;
            } else {
                banExpiryLabelEl.textContent = `${formatDateToString(newBannedTillDate)} (in ~ ${newTimeLeft.timeLeftLabel})`;
            }

            setTimeout(() => {
                setBanExpiryLabelLoop();
            }, 1000);
        }

        setBanExpiryLabelLoop();
        
        addDataUpdater(function(oldData) {
            banExpiryForm.hasInputsChanged();
        })
    </script>
</div>

<div class="row column-1" id="remove-ban-row">
    <?php renderCard([
        "id" => "removeBan",
        "title" => "Ban Status",
        "icon" => "fa-light fa-x",
        "disableSave" => true,
        "inputs" => [
            [
                "type" => "button",
                "value" => ($logData->actionData->active == 1 ? "Remove" : "Re-activate") . " Ban",
            ]
        ],
    ]) ?>
    <script>
        const isBannedExpired = () => {
            const {
                timeLeftLabel,
                timeHasPassed
            } = getTimeLeftLabel(new Date(logData.actionData.banned_till * 1000));
            
            return timeHasPassed;
        }

        const removeBanInputEl = removeBanForm.inputEls[0];

        const removeBanEl = document.querySelector(".stat#removeBan .value");
        const isBanActiveLabel = document.createElement("div");
        isBanActiveLabel.id = "is-ban-active-label";
        removeBanEl.prepend(isBanActiveLabel);

        async function onClick(submitted) {
            closeModal();

            if(!submitted) return;
            
            if(isBannedExpired()) {
                createNotification("Already expired", "This ban has already expired.", 3000);
                return; 
            }
            
            const actionData = {
                actionId: logData.action_id,
                active: logData.actionData.active == 1 ? 0 : 1,
            }
            const json = await sendAction("change-ban-data", actionData);
            console.log("Response body:", json);

            if (json.data.code == "CHANGED_BAN_DATA") {
                const label = logData.actionData.active == 1 ? "De-activated" : "Activated";
                createNotification("Ban Status", `You successfully changed ban status to ${label}`, 3000);
            }

            await setServerData();
        }

        function submitRemoveBanForm() {
            if(isBannedExpired()) {
                createNotification("Already expired", "This ban has already expired.", 3000);
                return; 
            }
            clearModal();

            const label = logData.actionData.active == 1 ? "Remove" : "Re-activate";
            loadConfirmForm(`${label} ban`, `Are you sure you want to ${label} the ban from ${logData.target_name}?`, onClick);
            openModal();
        }

        addDataUpdater(function(oldData) {
            const oldLogData = oldData?.logs?.find((log) => log.action_id == <?php echo $logData->action_id; ?>);

            if (logData.actionData.active != oldLogData?.actionData?.active) {
                removeBanInputEl.value = (logData.actionData.active == 1 ? "Remove" : "Re-activate") + " Ban";
                isBanActiveLabel.textContent = "Ban is " + (logData.actionData.active == 0 ? "not" : "") + " active";
            }
        })
    </script>
</div>

<div class="row column-1">
    <?php
        renderScrollCard([
            "id" => "edit-actions",
            "title" => "Edit Actions",
            "icon" => "fa-light fa-clock-rotate-left",
        ]);
    ?>
    <script type="module">
        const editActionsEl = document.querySelector(".stat#edit-actions .content");
        editActionsEl.innerHTML = "";
        serverData.logs
            .sort((a, b) => b.action_date - a.action_date)
            .forEach(log => {
            if (log?.data?.banId == logData.actionData.id) {
                const editedActions = [];
                if (log?.data.oldBanReason) {
                    editedActions.push("Reason");
                }
                if (log?.data.oldBanDate) {
                    editedActions.push("Date");
                }
                if (log?.data.oldBanActive != null) {
                    editedActions.push("Status");
                }
                const actionDate = new Date(log.action_date * 1000);
                editActionsEl.innerHTML += `<a href="./${log.action_id}" class="item">${log.staff_name} at ${formatDateToString(actionDate)} updated ${editedActions.join(", ")}</a>`;
            }
        });
    </script>
</div>