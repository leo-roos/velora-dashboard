<div id="notifications">
    <div class="notification">
        <div class="title">Player Banned</div>
        <div class="message">You have banned Leo for 1 day</div>
        <div class="bar">
            <div class="progress" style="background-color: #fff; width: 50%"></div>
        </div>
    </div>
    <div class="notification">
        <div class="title">Player Banned</div>
        <div class="message">You have banned Leo for 1 day</div>
        <div class="bar">
            <div class="progress" style="background-color: #fff; width: 50%"></div>
        </div>
    </div>
</div>

<script>
const notificationEl = document.querySelector("#notifications");
notificationEl.innerHTML = "";
let notiID = 0;

function createNotification(title, message, time = 5000) {
    notiID++;

    const notif = document.createElement("div");
    notif.className = "notification";
    notif.id = `notification-${notiID}`;
    notif.innerHTML = `
        <div class="title">${title}</div>
        <div class="message">${message}</div>
        <div class="bar">
            <div class="progress" style="background-color: #fff; width: 100%"></div>
        </div>
    `;

    notificationEl.appendChild(notif);



    const progress = notif.querySelector(".progress");
    const intervalTime = time / 100;
    let width = 100;

    setTimeout(() => {
        const timer = setInterval(() => {
            width--;
            progress.style.width = width + "%";

            if (width <= 0) {
                notif.classList.add("slideOut");
                setTimeout(() => {
                    clearInterval(timer);
                    notif.remove();
                }, 350);
            }
        }, intervalTime);
    }, 500);
}
</script>