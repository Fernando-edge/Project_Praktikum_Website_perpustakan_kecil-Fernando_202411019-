<script>
function toggleDropdown() {
  const menu = document.getElementById("dropdownMenu");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

// klik di luar untuk menutup
window.onclick = function(event) {
  if (!event.target.closest('.profile-dropdown')) {
    document.getElementById("dropdownMenu").style.display = "none";
  }
}
</script>