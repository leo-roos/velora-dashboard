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
        
        banReasonFormEl.addEventListener("submit", function(event) {
            event.preventDefault();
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

        const dateTimeFormEl = banExpiryEl.querySelector("form");
        const dateTimeInputEl = banExpiryEl.querySelector("form .inputs .input input[name=ban-expiry-input]");
        
    </script>
</div>