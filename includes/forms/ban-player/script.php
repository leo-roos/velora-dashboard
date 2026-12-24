<script>
function loadBanForm() {
    modalTitle.textContent = `Ban player (${playerData.id})`;
    modalContent.innerHTML = `<?php require __DIR__ . "/index.php"; ?>`;
    const formEl = modalContent.querySelector("form#ban-form");
    const reasonEl = formEl.querySelector("input[name=ban-reason]");
    const lengthEl = modalContent.querySelector("select[name=ban-length]");
    const customLengthEls = modalContent.querySelectorAll(
        "label[for=ban-length-custom], input[name=ban-length-custom]");
    const customLengtInput = customLengthEls[1];
    const additionalInfoEl = formEl.querySelector("input[name=additional-info]");
    const formElSubmit = formEl.querySelector("input[type=submit]");
    let formElChanged = false;

    function isValidBanLength() {
        let stringValue = customLengtInput.value;
        if (lengthEl.value != "custom") {
            stringValue = lengthEl.value;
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
    reasonEl.addEventListener("input", function(event) {
        reasonEl.classList.toggle("changes", reasonEl.value != "");

        formElChanged = reasonEl.value != "";
        if (lengthEl.value == "custom") {
            formElChanged = formElChanged && isValidBanLength();
        }
        formElSubmit.classList.toggle("changes", formElChanged)
    })
    lengthEl.addEventListener("change", function(event) {
        formElChanged = reasonEl.value != "";
        if (lengthEl.value == "custom") {
            customLengthEls.forEach(el => {
                el.classList.remove("hidden");
            });
            formElChanged = formElChanged && isValidBanLength();
        } else {
            customLengthEls.forEach(el => {
                el.classList.add("hidden");
            });
        }
        formElSubmit.classList.toggle("changes", formElChanged)
    })
    customLengtInput.addEventListener("input", function(event) {
        const isValid = isValidBanLength();
        customLengtInput.classList.toggle("invalid", !isValid)
        
        formElChanged = reasonEl.value != "" && isValid;
        formElSubmit.classList.toggle("changes", formElChanged)
    })
    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();
        timeInHours = isValidBanLength();

        if (lengthEl.value == "p") {
            timeInHours = 10 * 24 * 365;
        }
        if (!timeInHours || reasonEl.value == "") return;

        const actionData = {
            playerId: playerData.id,
            reason: reasonEl.value,
            time: timeInHours,
            additional_info: additionalInfoEl.value,
        }
        const json = await sendAction("ban-player", actionData);
        console.log("Response body:", json);

        if (json.data.code == "PLAYER_BANNED") {
            console.log(json.message)
            createNotification("Player banned", "You have banned Leo for 7 days.", 1000);
        }

        closeModal();

        await setServerData();
    })
}
</script>