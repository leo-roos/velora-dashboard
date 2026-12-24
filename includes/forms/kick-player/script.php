<script>
function loadKickForm() {
    modalTitle.textContent = `Kick player (${playerData.id})`;
    modalContent.innerHTML = `<?php require __DIR__ . "/index.php"; ?>`;
    const formEl = modalContent.querySelector("form#kick-form");
    const reasonEl = formEl.querySelector("input[name=kick-reason]");
    const additionalInfoEl = formEl.querySelector("input[name=additional-info]");
    const formElSubmit = formEl.querySelector("input[type=submit]");
    let formElChanged = false;

    reasonEl.addEventListener("input", function(event) {
        reasonEl.classList.toggle("changes", reasonEl.value != "");
        
        formElChanged = reasonEl.value != "";
        formElSubmit.classList.toggle("changes", formElChanged)
    })
    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();

        if (reasonEl.value == "") return;

        const actionData = {
            playerId: playerData.id,
            reason: reasonEl.value,
            additional_info: additionalInfoEl.value,
        }
        const json = await sendAction("kick-player", actionData);
        console.log("Response body:", json);

        if (json?.data?.code == "PLAYER_KICKED") {
            console.log(json.message)
            createNotification("Player kicked", "You have kicked Leo for 7 days.", 1000);
        }

        closeModal();

        await setServerData();
    })
}
</script>