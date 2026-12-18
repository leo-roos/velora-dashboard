<script>
async function healPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("heal-player", actionData);
    console.log("Response body:", json);

    console.log(json.message)
    if (json?.data?.code == "PLAYER_HEALED") {
        createNotification("Player healed", `You have healed ${playerData.name}.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_HEALED") {

    }
}

async function giveArmourPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("armour-player", actionData);
    console.log("Response body:", json);

    console.log(json.message)
    if (json?.data?.code == "PLAYER_GIVEN_ARMOUR") {
        createNotification("Player given armour", `You have given ${playerData.name} full armour.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_GIVEN_ARMOUR") {

    }
}
</script>