<script>
function loadConfirmForm(title, description, onClick) {
    modalTitle.textContent = title;
    modalContent.innerHTML = `<?php require __DIR__ . "/index.php"; ?>`;
    const descriptionEl = modalContent.querySelector(".description");
    const formEl = modalContent.querySelector("form#confirm-form");
    const cancelActionEl = formEl.querySelector(".actions button#cancel");
    const submitActionEl = formEl.querySelector(".actions button#submit");
    descriptionEl.textContent = description;

    cancelActionEl.addEventListener("click", function(event) {
        onClick(false);
    })
    submitActionEl.addEventListener("click", function(event) {
        onClick(true);
    })
    formEl.addEventListener("submit", async function(event) {
        event.preventDefault();
    });
}
</script>