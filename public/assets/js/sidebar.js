const menuToggle = document.getElementById("menu-toggle");
const sidebar = document.querySelector(".sidebar");
const mainContent = document.querySelector(".main-content");

if (menuToggle) {
    menuToggle.addEventListener("click", () => {
        if (window.innerWidth >= 992) {
            // Desktop behavior
            sidebar.classList.toggle("collapsed");
            if (mainContent) {
                mainContent.classList.toggle("expanded");
            }
        } else {
            // Mobile behavior
            sidebar.classList.toggle("active");
        }
    });
}
