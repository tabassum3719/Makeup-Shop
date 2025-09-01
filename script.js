// ===============================
// Footer Year
// ===============================
document.addEventListener("DOMContentLoaded", () => {
  const yearEl = document.querySelector("#year");
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }

  // Initialize product table features if present
  bindProductTable();
});

// ===============================
// Product Table: Search + Sort
// ===============================
function bindProductTable() {
  const table   = document.querySelector("#productsTable");
  const search  = document.querySelector("#search");
  const sortBy  = document.querySelector("#sortBy");

  if (!table || !search || !sortBy) return;

  const rows = Array.from(table.querySelectorAll("tbody tr"));
  const tbody = table.querySelector("tbody");

  // Apply search & sorting
  function applyFilters() {
    const query   = search.value.trim().toLowerCase();
    const sortKey = sortBy.value;

    // Filter rows by search query
    rows.forEach(row => {
      const name = row.dataset.name.toLowerCase();
      row.style.display = name.includes(query) ? "" : "none";
    });

    // Collect visible rows
    const visibleRows = rows.filter(row => row.style.display !== "none");

    // Sort visible rows
    visibleRows.sort((a, b) => {
      switch (sortKey) {
        case "name":
          return a.dataset.name.localeCompare(b.dataset.name);
        case "price":
          return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
        case "stock":
          return parseInt(a.dataset.stock) - parseInt(b.dataset.stock);
        default:
          return 0;
      }
    });

    // Re-append sorted rows
    visibleRows.forEach(row => tbody.appendChild(row));
  }

  // Event bindings
  search.addEventListener("input", applyFilters);
  sortBy.addEventListener("input", applyFilters);

  // Initial run
  applyFilters();
}
