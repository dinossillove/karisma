// Kunci penyimpanan di Local Storage
const STORAGE_KEY = "shoplist_pro_items";
const THEME_KEY = "shoplist_pro_theme";

// Ambil elemen DOM yang dibutuhkan
const shoppingForm = document.querySelector("#shopping-form");
const itemInput = document.querySelector("#item-input");
const shoppingList = document.querySelector("#shopping-list");
const itemCounter = document.querySelector("#item-counter");
const clearAllButton = document.querySelector("#clear-all-button");
const emptyState = document.querySelector("#empty-state");
const errorMessage = document.querySelector("#error-message");
const themeToggleButton = document.querySelector("#theme-toggle");
const quickAddButtons = document.querySelectorAll(".quick-add-button");

// State daftar belanja
let shoppingItems = loadItems();

// --- Fungsi Local Storage ---
function loadItems() {
  try {
    const savedData = localStorage.getItem(STORAGE_KEY);
    return savedData ? JSON.parse(savedData) : [];
  } catch {
    return [];
  }
}

function saveItems() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(shoppingItems));
}

// --- Fungsi Tema (Light / Dark) ---
function applyTheme(theme) {
  const isDark = theme === "dark";
  document.body.classList.toggle("dark", isDark);
  themeToggleButton.textContent = isDark ? "Mode Terang" : "Mode Gelap";
}

function initTheme() {
  const savedTheme = localStorage.getItem(THEME_KEY) || "light";
  applyTheme(savedTheme);
}

function toggleTheme() {
  const nextTheme = document.body.classList.contains("dark") ? "light" : "dark";
  localStorage.setItem(THEME_KEY, nextTheme);
  applyTheme(nextTheme);
}

// --- Fungsi CRUD Daftar Belanja ---
function addItem(name) {
  const trimmedName = name.trim();

  if (trimmedName === "") {
    errorMessage.textContent = "Nama barang tidak boleh kosong.";
    itemInput.focus();
    return;
  }

  errorMessage.textContent = "";

  const newItem = {
    id: Date.now(),
    name: trimmedName,
    bought: false,
  };

  shoppingItems.push(newItem);
  saveItems();
  renderItems();

  itemInput.value = "";
  itemInput.focus();
}

function toggleItemStatus(id) {
  shoppingItems = shoppingItems.map((item) =>
    item.id === id ? { ...item, bought: !item.bought } : item
  );
  saveItems();
  renderItems();
}

function deleteItem(id) {
  shoppingItems = shoppingItems.filter((item) => item.id !== id);
  saveItems();
  renderItems();
}

function clearAllItems() {
  if (shoppingItems.length === 0) return;

  shoppingItems = [];
  saveItems();
  renderItems();
}

// --- Fungsi Render Tampilan ---
function updateSummary() {
  const total = shoppingItems.length;
  const boughtCount = shoppingItems.filter((item) => item.bought).length;

  if (total === 0) {
    itemCounter.textContent = "0 barang";
  } else {
    itemCounter.textContent = `${total} barang • ${boughtCount} sudah dibeli`;
  }

  clearAllButton.disabled = total === 0;
  emptyState.classList.toggle("hidden", total > 0);
}

function createItemElement(item) {
  const li = document.createElement("li");
  li.className = item.bought ? "shopping-item bought" : "shopping-item";

  const label = document.createElement("label");
  label.className = "item-left";

  const checkbox = document.createElement("input");
  checkbox.type = "checkbox";
  checkbox.className = "item-checkbox";
  checkbox.checked = item.bought;
  checkbox.addEventListener("change", () => toggleItemStatus(item.id));

  const span = document.createElement("span");
  span.className = "item-name";
  span.textContent = item.name;

  label.append(checkbox, span);

  const deleteButton = document.createElement("button");
  deleteButton.type = "button";
  deleteButton.className = "delete-button";
  deleteButton.textContent = "×";
  deleteButton.setAttribute("aria-label", `Hapus ${item.name}`);
  deleteButton.addEventListener("click", () => deleteItem(item.id));

  li.append(label, deleteButton);
  return li;
}

function renderItems() {
  shoppingList.innerHTML = "";

  shoppingItems.forEach((item) => {
    const itemElement = createItemElement(item);
    shoppingList.appendChild(itemElement);
  });

  updateSummary();
}

// --- Event Listeners ---
shoppingForm.addEventListener("submit", (event) => {
  event.preventDefault();
  addItem(itemInput.value);
});

itemInput.addEventListener("input", () => {
  if (errorMessage.textContent !== "") {
    errorMessage.textContent = "";
  }
});

clearAllButton.addEventListener("click", clearAllItems);
themeToggleButton.addEventListener("click", toggleTheme);

// Tambah cepat dari grid Produk Pilihan
quickAddButtons.forEach((button) => {
  button.addEventListener("click", () => {
    const productName = button.dataset.item;
    if (productName) {
      addItem(productName);
    }
  });
});

// Jalankan inisialisasi saat halaman dimuat
initTheme();
renderItems();
