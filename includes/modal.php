<div class="modal-container hidden preload">
    <div class="modal">
        <div class="close">X</div>
        <div class="modal-title"></div>
        <div class="modal-content"></div>
    </div>
</div>

<script>
const modalContainer = document.querySelector("#container .modal-container");
const modal = modalContainer.querySelector(".modal");
const modalTitle = modal.querySelector(".modal-title");
const modalContent = modal.querySelector(".modal-content");

let modalCleared = false;

function clearModal() {
    modalTitle.textContent = "";
    modalContent.innerHTML = "";
    modalCleared = true;
}

function openModal() {
    if (!modalCleared) {
        clearModal();
    }
    modalCleared = false;
    modalContainer.classList.remove("hidden");
    modalContainer.classList.remove("preload");
}

function closeModal() {
    modalContainer.classList.add("hidden");
}
modal.querySelector(".close").addEventListener("click", function() {
    closeModal()
})
modalContainer.addEventListener("click", function(event) {
    if (event.target == modalContainer) {
        closeModal();
    }
})

document.addEventListener('keydown', (event) => {
    if (event.key === "Escape" && modalCleared == false) {
        closeModal()
    }
});
</script>