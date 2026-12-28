// public/js/app.js
// Runs on every page (it is loaded by layouts/app.blade.php).

// WhatsApp number: international format, no "+" or spaces. CHANGE THIS.
var WA_NUMBER = "62XXXXXXXXXXX";
var DEFAULT_MSG = "Halo Crystal, saya ingin bertanya tentang produk.";

function wa(message) {
  return "https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent(message);
}

var conf = document.getElementById("confirm");
var cGo = document.getElementById("c-go");
var cCancel = document.getElementById("c-cancel");

function askWA(url) {
  cGo.href = url;
  conf.classList.add("open");
  document.body.style.overflow = "hidden";
  cGo.focus();
}
function closeConfirm() {
  conf.classList.remove("open");
  document.body.style.overflow = "";
}

cCancel.addEventListener("click", closeConfirm);
cGo.addEventListener("click", closeConfirm);
conf.addEventListener("click", function (e) {
  if (e.target === conf) closeConfirm();
});
document.addEventListener("keydown", function (e) {
  if (e.key === "Escape") closeConfirm();
});

// Every link with data-wa asks first, then opens WhatsApp
document.querySelectorAll("[data-wa]").forEach(function (a) {
  a.href = wa(a.getAttribute("data-wa") || DEFAULT_MSG);
  a.addEventListener("click", function (e) {
    e.preventDefault();
    askWA(a.href);
  });
});

// Product detail: choosing a size updates price, stock, SKU and the WhatsApp message
var sizeButtons = document.querySelectorAll(".size");

function chooseSize(button) {
  sizeButtons.forEach(function (b) {
    b.classList.toggle("on", b === button);
    b.setAttribute("aria-pressed", b === button);
  });
  document.getElementById("v-price").textContent = button.dataset.price;
  var stock = document.getElementById("v-stock");
  stock.textContent = button.dataset.stock;
  stock.className = "badge " + button.dataset.class;
  document.getElementById("v-sku").textContent = button.dataset.sku;
  document.getElementById("v-wa").href = wa(button.dataset.message);
}

sizeButtons.forEach(function (b) {
  b.addEventListener("click", function () { chooseSize(b); });
});
if (sizeButtons.length) chooseSize(sizeButtons[0]);
