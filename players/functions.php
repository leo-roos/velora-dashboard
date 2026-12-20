<script>
    function hasCommunityService(playerId) {
        return 10; // returns amount of community-service
    }

    async function sendAction(action, data, successFulCB, errorCB) {
        data.action = action;
        const url = new URL("http://localhost:5173/velora-dashboard/api/server/action/");
        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify(data),
        });
        const json = await response.json();

        if (successFulCB && successFulCB(json)) {
            return {data: json, type: "successful"};
        } else if (errorCB && errorCB(json)) {
            return {data: json, type: "error"};
        }

        return json;
    }
</script>