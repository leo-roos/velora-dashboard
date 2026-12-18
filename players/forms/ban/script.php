<script>
function loadBanForm() {
    modalTitle.textContent = `Ban player (${playerData.id})`;
    modalContent.innerHTML = `<?php require "forms/ban/index.php"; ?>`;
    const banForm = modalContent.querySelector("form#ban-form");
    const banReasonEl = banForm.querySelector("input[name=ban-reason]");
    const banLengthEl = modalContent.querySelector("select[name=ban-length]");
    const customBanLengthEls = modalContent.querySelectorAll(
        "label[for=ban-length-custom], input[name=ban-length-custom]");
    const customBanLengthInput = customBanLengthEls[1];
    const additionalInfoEl = banForm.querySelector("input[name=additional-info]");
    const banFormSubmit = banForm.querySelector("input[type=submit]");
    let banFormChanged = false;

    function isValidBanLength() {
        let stringValue = customBanLengthInput.value;
        if (banLengthEl.value != "custom") {
            stringValue = banLengthEl.value;
        }
        const values = stringValue.split(" ");
        let valid = true;
        let timeInHours = 0;
        values.forEach(value => {
            const chars = value.split('');
            let time = "";
            let type = "";
            for (let index = 0; index < chars.length; index++) {
                const char = chars[index];
                if (!isNaN(Number.parseInt(char))) {
                    time += char;
                } else {
                    const validTypes = {
                        "m": 1 / 60,
                        "h": 1,
                        "d": 24,
                        "w": 24 * 7,
                        "M": 24 * 30,
                        "y": 24 * 365
                    }
                    if (!validTypes[char.toLowerCase()]) {
                        valid = false;
                        break;
                    }
                    if (type == "") {
                        if (char == "M") {
                            timeInHours += time * validTypes[char];
                        } else {
                            timeInHours += time * validTypes[char.toLowerCase()];
                        }
                        type = char;
                    }
                }
            }
            if (value != "" && (time == "" || type == "")) {
                valid = false;
            }
        });
        if (stringValue == "") {
            valid = false;
        };
        if (valid) {
            if (timeInHours > 24 * 365 * 10) {
                timeInHours = 24 * 365 * 10;
            }
            return timeInHours;
        } else {
            return valid;
        }
    }
    banReasonEl.addEventListener("input", function(event) {
        banReasonEl.classList.toggle("changes", banReasonEl.value != "");
        banFormChanged = banReasonEl.value != "";
        if (banLengthEl.value == "custom") {
            banFormChanged = banFormChanged && isValidBanLength();
        }

        banFormSubmit.classList.toggle("changes", banFormChanged)
    })
    banLengthEl.addEventListener("change", function(event) {
        banFormChanged = banReasonEl.value != "";
        if (banLengthEl.value == "custom") {
            customBanLengthEls.forEach(el => {
                el.classList.remove("hidden");
            });
            banFormChanged = banFormChanged && isValidBanLength();
        } else {
            customBanLengthEls.forEach(el => {
                el.classList.add("hidden");
            });
        }
        banFormSubmit.classList.toggle("changes", banFormChanged)
    })
    customBanLengthInput.addEventListener("input", function(event) {
        const isValid = isValidBanLength();
        banFormChanged = banReasonEl.value != "" && isValid;
        customBanLengthInput.classList.toggle("invalid", !isValid)
        banFormSubmit.classList.toggle("changes", banFormChanged)
    })
    banForm.addEventListener("submit", async function(event) {
        event.preventDefault();
        timeInHours = isValidBanLength();

        if (banLengthEl.value == "p") {
            timeInHours = 10 * 24 * 365;
        }
        if (!timeInHours || banReasonEl.value == "") return;
        console.log(timeInHours);

        const actionData = {
            playerId: playerData.id,
            reason: banReasonEl.value,
            time: timeInHours,
            additional_info: additionalInfoEl.value,
        }
        const json = await sendAction("ban-player", actionData, (response) => {
            return false;
        }, (response) => {
            return false;
        });
        console.log("Response body:", json);

        if (json.data.code == "PLAYER_BANNED") {
            console.log(json.message)
            createNotification("Player banned", "You have banned Leo for 7 days.", 1000);
        }

        await setServerData();
    })
}
</script>