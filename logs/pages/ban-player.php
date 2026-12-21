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

    <script>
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

    <script>
        const banExpiryEl = document.querySelector(".stat#ban-expiry .value");
        console.log(logData.actionData.banned_till)
        console.log(Date.parse(logData.actionData.banned_till))
        const bannedTillDate = new Date(logData.actionData.banned_till);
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
        
        let dateExpiryLabel = "Today";
        if (`${bannedTillDate.getFullYear()}${bannedTillDate.getMonth()}${bannedTillDate.getDate()}` != `${dateToday.getFullYear()}${dateToday.getMonth()}${dateToday.getDate()}`) {
            dateExpiryLabel = `${bannedTillDate.getFullYear()}-${pad(bannedTillDate.getMonth() + 1)}-${pad(bannedTillDate.getDate())}`;
        }
        dateExpiryLabel += ` ${pad(bannedTillDate.getHours())}:${pad(bannedTillDate.getMinutes())}:${pad(bannedTillDate.getSeconds())}`;

        banExpiryEl.textContent = dateExpiryLabel;
        if (alreadyExpired) {
            banExpiryEl.textContent += ` (~ ${timeLeftLabel} ago)`;
        } else {
            banExpiryEl.textContent += ` (in ~ ${timeLeftLabel})`;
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
                    <button type="submit">Save Changes</button>
                </div>
            </form>
        `;

        const banDateFormEl = banExpiryEl.querySelector("form");
        const banDateInputEl = banDateFormEl.querySelector(".inputs .input input[name=ban-expiry-input]");
        const banDateSubmitEl = banDateFormEl.querySelector(".save button[type=submit]");

        function CheckBanDateChanged() {
            const dateNow = new Date();
            const date = new Date(banDateInputEl.value);
            const msToMinutes = Math.floor(logData.actionData.banned_till / 60000) * 60000;
            const isChanged = date.getTime() != msToMinutes && dateNow < date;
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

<div class="row column-1">
    <?php
        renderScrollCard([
            "title" => "Edit Actions",
            "icon" => "fa-light fa-clock-rotate-left",
            "id" => "edit-actions",
        ]);
    ?>
    <script>
        const editActionsEl = document.querySelector(".stat#edit-actions .content");
        editActionsEl.innerHTML = "";
        serverData.logs.forEach(log => {
            if (log?.data?.banId) {
                const editedActions = [];
                if (log?.data.oldBanReason) {
                    editedActions.push("Reason");
                }
                if (log?.data.oldBanDate) {
                    editedActions.push("Date");
                }
                const actionDate = new Date(log.action_date * 1000);
                editActionsEl.innerHTML += `<a href="./${log.action_id}" class="item">${log.staff_name} at ${formatDateToString(actionDate)} updated ${editedActions.join(", ")}</a>`;
            }
        });
    </script>
</div>