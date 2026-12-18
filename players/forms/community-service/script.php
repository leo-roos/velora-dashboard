<script>
function loadCommunityServiceForm() {
    modalTitle.textContent = `Community Service player (${playerData.id})`;
    modalContent.innerHTML = `<?php require "forms/community-service/index.php"; ?>`;
    const formEl = modalContent.querySelector("form#community-service-form");
    const reasonEl = formEl.querySelector("input[name=community-service-reason]");
    const amountEl = formEl.querySelector("input[name=community-service-amount]");
    const additionalInfoEl = formEl.querySelector("input[name=additional-info]");
    const formElSubmit = formEl.querySelector("input[type=submit]");
    let formElChanged = false;

    reasonEl.addEventListener("input", function(event) {
        reasonEl.classList.toggle("changes", reasonEl.value != "");

        formElChanged = reasonEl.value != "" && amountEl.value != "";
        formElSubmit.classList.toggle("changes", formElChanged)
    })
    amountEl.addEventListener("input", function(event) {
        amountEl.classList.toggle("changes", amountEl.value != "");

        formElChanged = reasonEl.value != "" && amountEl.value != "";
        formElSubmit.classList.toggle("changes", formElChanged)
    })
    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();

        if (reasonEl.value == "" || amountEl == "") return;
        if (amountEl.value <= 0) {
            return;
        }

        const actionData = {
            playerId: playerData.id,
            reason: reasonEl.value,
            amount: amountEl.value,
            additional_info: additionalInfoEl.value,
        }
        const json = await sendAction("community-service-player", actionData);
        console.log("Response body:", json);

        if (json?.data?.code == "PLAYER_KICKED") {
            console.log(json.message)
            createNotification("Player community serviced", "You have community serviced Leo for 7 days.", 1000);
        }

        closeModal();

        await setServerData();
    })
}
</script>