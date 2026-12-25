<div class="row column-1">
    <?php renderCard([
        "id" => "ban-reason",
        "title" => "Ban Reason",
        "icon" => "fa-light fa-text",
        "inputs" => [
            [
                "title" => "",
                "type" => "text",
                "value" => $logData->actionData->ban_reason
            ]
        ],
    ]) ?>

    <script type="module">
        const banReasonFormEl = document.querySelector(".stat#ban-reason form");
        const banReasonInputEl = banReasonFormEl.querySelector(".inputs .input input[name=ban-reason-input]");
        const banReasonSubmitEl = banReasonFormEl.querySelector(".save button[type=submit]");

        function CheckBanReasonChanged() {
            const isChanged = banReasonInputEl.value.length < 255 && banReasonInputEl.value != "" && banReasonInputEl.value != logData.actionData.ban_reason;
            banReasonInputEl.classList.toggle("changes", isChanged);
            banReasonSubmitEl.classList.toggle("changes", isChanged);
            return isChanged;
        }

        banReasonInputEl.addEventListener("input", function(event) {
            CheckBanReasonChanged();
        })
        
        banReasonFormEl.addEventListener("submit", async function(event) {
            event.preventDefault();

            if (!CheckBanReasonChanged()) return;

            const actionData = {
                actionId: logData.action_id,
                newReason: banReasonInputEl.value,
            }
            const json = await sendAction("change-ban-data", actionData);
            console.log("Response body:", json);

            // if (json.data.code == "PLAYER_BANNED") {
            //     console.log(json.message)
            //     createNotification("Player banned", "You have banned Leo for 7 days.", 1000);
            // }

            await setServerData();
            CheckBanReasonChanged();
        })
    </script>
</div>

<div class="row column-1">
    <?php renderCard([
        "id" => "ban-expiry",
        "title" => "Ban Expiry",
        "icon" => "fa-light fa-calendar",
    ]) ?>

    <script type="module">
        const banExpiryEl = document.querySelector(".stat#ban-expiry .value");
        const bannedTillDate = new Date(logData.actionData.banned_till * 1000);
        let _diffInSeconds = Math.floor((bannedTillDate - Date.now()) / 1000);
        let timeLeftLabel = "";
        const alreadyExpired = _diffInSeconds <= 0;

        for (const unit of units) {
            const value = Math.floor(Math.abs(_diffInSeconds) / unit.seconds);
            if (value >= 1) {
                timeLeftLabel = `${value} ${unit.name}${value > 1 ? "s" : ""}`;
                break;
            }
        }

        if (alreadyExpired) {
            banExpiryEl.textContent = `${formatDateToString(bannedTillDate)} (~ ${timeLeftLabel} ago)`;
        } else {
            banExpiryEl.textContent = `${formatDateToString(bannedTillDate)} (in ~ ${timeLeftLabel})`;
        }

        const dateTimeInputValue = `${bannedTillDate.getFullYear()}-${pad(bannedTillDate.getMonth() + 1)}-${pad(bannedTillDate.getDate())}T${pad(bannedTillDate.getHours())}:${pad(bannedTillDate.getMinutes())}`;
        banExpiryEl.innerHTML += `
            <form>
                <div class="inputs">
                    <div class="input">
                        <input value="${dateTimeInputValue}" type="datetime-local" name="ban-expiry-input" id="ban-expiry-input">
                    </div>
                </div>
                <div class="save">
                    <button class="button disabled" type="submit">Save Changes</button>
                </div>
            </form>
        `;

        const banDateFormEl = banExpiryEl.querySelector("form");
        const banDateInputEl = banDateFormEl.querySelector(".inputs .input input[name=ban-expiry-input]");
        const banDateSubmitEl = banDateFormEl.querySelector(".save button[type=submit]");

        function CheckBanDateChanged() {
            const dateNow = new Date();
            const date = new Date(banDateInputEl.value);
            const msToMinutes = Math.floor(logData.actionData.banned_till);
            const isChanged = Math.floor(date.getTime() / 1000) != msToMinutes && dateNow < date;
            banDateInputEl.classList.toggle("changes", isChanged);
            banDateSubmitEl.classList.toggle("changes", isChanged);
            return isChanged;
        }

        banDateInputEl.addEventListener("input", function(event) {
            CheckBanDateChanged();
        })
        
        banDateFormEl.addEventListener("submit", async function(event) {
            event.preventDefault();
            console.log(event)

            if (!CheckBanDateChanged()) return;
            
            const date = new Date(banDateInputEl.value);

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
            CheckBanDateChanged();
        })
    </script>
</div>

<div class="row column-1" id="remove-ban-row">
    <?php renderCard([
        "id" => "remove-ban",
        "title" => "Ban Status",
        "icon" => "fa-light fa-x",
        "inputs" => [
            [
                "title" => "",
                "type" => "button",
                "value" => ""
            ]
        ],
    ]) ?>
    <script type="module">
        const removeBanValueEl = document.querySelector(".stat#remove-ban .value");
        const textEl = document.createElement("span");
        removeBanValueEl.prepend(textEl);
        const textValueEl = removeBanValueEl.querySelector("span");

        const removeBanButtonEl = removeBanValueEl.querySelector(".inputs .input input#remove-ban-input");
        let oldBanDataActive;

        function isBannedExpired() {
            const {
                timeLeftLabel,
                timeHasPassed
            } = getTimeLeftLabel(new Date(logData.actionData.banned_till * 1000));
            
            return timeHasPassed;
        }

        async function onClick(submitted) {
            closeModal();
            
            if(isBannedExpired()) {
                createNotification("Already expired", "This ban has already expired.", 3000);
                return; 
            }
            if (submitted) {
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
        }

        removeBanButtonEl.addEventListener("click", function() {
            if(isBannedExpired()) {
                createNotification("Already expired", "This ban has already expired.", 3000);
                return; 
            }
            clearModal();

            const label = logData.actionData.active == 1 ? "Remove" : "Re-activate";
            loadConfirmForm(`${label} ban`, `Are you sure you want to ${label} the ban from ${logData.target_name}?`, onClick);
            openModal();
        })

        addDataUpdater(function() {
            if (logData.actionData.active != oldBanDataActive) {
                oldBanDataActive = logData.actionData.active;
                removeBanButtonEl.value = (logData.actionData.active == 1 ? "Remove" : "Re-activate") + " Ban";
                textValueEl.textContent = "Ban is " + (logData.actionData.active == 0 ? "not" : "") + " active";
                console.log(textValueEl)
            }
        })
        
    </script>
</div>

<div class="row column-1">
    <?php
        renderScrollCard([
            "title" => "Edit Actions",
            "icon" => "fa-light fa-clock-rotate-left",
            "id" => "edit-actions",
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