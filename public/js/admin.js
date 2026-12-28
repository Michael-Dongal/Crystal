// public/js/admin.js
// Adding and removing size rows on the product form
var list = document.getElementById("variants");
var template = document.getElementById("variant-template");
var addButton = document.getElementById("add-variant");

if (list && template && addButton) {
  addButton.addEventListener("click", function () {
    // a unique number keeps the field names of new rows apart
    var html = template.innerHTML.replace(/__i__/g, "n" + Date.now());
    list.insertAdjacentHTML("beforeend", html);
  });

  list.addEventListener("click", function (e) {
    var button = e.target.closest(".remove-variant");
    if (!button) return;
    if (list.querySelectorAll(".variant").length === 1) {
      alert("Produk harus punya minimal satu ukuran.");
      return;
    }
    button.closest(".variant").remove();
  });
}
