document.addEventListener("DOMContentLoaded", function () {
    if (typeof mppPopup === "undefined") return;

    const delay = mppPopup.delay * 1000;
    const popup = document.getElementById("mpp-popup");
    const closeBtn = document.getElementById("mpp-close");

    setTimeout(() => {
        if (popup) popup.style.display = "flex";
    }, delay);

    if (closeBtn) {
        closeBtn.addEventListener("click", () => popup.style.display = "none");
    }

    window.addEventListener("click", (e) => {
        if (e.target === popup) popup.style.display = "none";
    });
});
