<script>
async function healPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("heal-player", actionData);
    console.log("Response body:", json);

    if (json?.data?.code == "PLAYER_HEALED") {
        createNotification("Player healed", `You have healed ${playerData.name}.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_HEALED") {
        createNotification("Player already healed", `${playerData.name} already has max health!`, 3000);
    }
}

async function giveArmourPlayer() {
    const actionData = {
        playerId: playerData.id,
    }
    const json = await sendAction("armour-player", actionData);
    console.log("Response body:", json);

    if (json?.data?.code == "PLAYER_GIVEN_ARMOUR") {
        createNotification("Player given armour", `You have given ${playerData.name} full armour.`, 3000);
    } else if (json?.data?.code == "PLAYER_ALREADY_GIVEN_ARMOUR") {
        createNotification("Player already has max", `${playerData.name} already has max armour!`, 3000);
    }
}
</script>