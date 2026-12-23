<footer class="text-center border-top text-body-secondary">
    <p class="mt-3">© 2026 ITUniversity</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var htmlStructure = document.documentElement;
    var button = document.getElementById("mode-sombre")
    button.addEventListener("click", function() {
        if (htmlStructure.getAttribute("data-bs-theme") === "light") {
            htmlStructure.setAttribute("data-bs-theme", "dark");
            button.textContent = "dark";
        } else {
            htmlStructure.setAttribute("data-bs-theme", "light");
            button.textContent = "light";
        }
    })
</script>
</body>

</html>