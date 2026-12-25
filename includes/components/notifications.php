<div id="notifications"></div>

<script>
const notificationEl = document.querySelector("#notifications");
let notiID = 0;

function createNotification(title, message, time = 5000) {
    notiID++;

    const notif = document.createElement("div");
    notif.className = "notification";
    notif.id = `notification-${notiID}`;
    notif.innerHTML = `
        <div class="title"></div>
        <div class="message"></div>
        <div class="bar">
            <div class="progress" style="background-color: #fff; width: 100%"></div>
        </div>
    `;
    notif.querySelector(".title").textContent = title;
    notif.querySelector(".message").textContent = message;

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