const createAdminModal = document.getElementById("createAdminModal");
const createAdminForm = document.getElementById("createAdminForm");

function openCreateAdminModal() {
  createAdminForm.reset();
  createAdminModal.style.display = "flex";
}

function closeCreateAdminModal() {
  createAdminModal.style.display = "none";
}

async function handleCreateAdmin(event) {
  event.preventDefault();

  const form = event.target;
  const formData = new FormData(form);
  const payload = Object.fromEntries(formData.entries());

  if (payload.age < 18) {
    alert("Admin must be at least 18 years old.");
    return;
  }
  if (payload.password.length < 6) {
    alert("Password must be at least 6 characters long.");
    return;
  }

  try {
    const response = await fetch(form.action, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(payload),
    });

    const result = await response.json();

    if (response.ok && result.success) {
      alert("Admin account created successfully!");
      closeCreateAdminModal();
      window.location.reload();
    } else {
      alert(
        "Failed to create account: " + (result.error || "Unknown server error.")
      );
    }
  } catch (error) {
    console.error("Error creating admin account:", error);
    alert("An unexpected error occurred. Check console for details.");
  }
}
document.addEventListener("DOMContentLoaded", () => {
  const searchInput = document.getElementById("adminSearchInput");
  const statusFilter = document.getElementById("statusFilter");
  const exportBtn = document.getElementById("exportBtn"); 
  const dataTable = document.querySelector(".data-table");

  const tableRows = dataTable.querySelectorAll(".table-row");

  if (!tableRows.length) return;

  const filterTable = () => {
    const searchText = searchInput.value.toLowerCase().trim();
    const selectedStatus = statusFilter.value.toLowerCase();

    tableRows.forEach((row) => {
      const cells = row.querySelectorAll(".data-cell");

      if (cells.length < 6) {
        row.style.display = "none";
        return;
      }

      const fullName = cells[0]?.textContent.toLowerCase() || "";
      const email = cells[1]?.textContent.toLowerCase() || "";

      const statusElement = cells[3]?.querySelector("span");
      const status = statusElement?.textContent.toLowerCase() || "";

      const matchesSearch =
        fullName.includes(searchText) || email.includes(searchText);

      const matchesStatus = selectedStatus === "" || status === selectedStatus;

      if (matchesSearch && matchesStatus) {
        row.style.display = "grid";
      } else {
        row.style.display = "none";
      }
    });
  };

  const exportTableToCSV = () => {
    const visibleRows = Array.from(tableRows).filter(
      (row) => row.style.display === "grid"
    );

    if (visibleRows.length === 0) {
      alert("No visible data to export.");
      return;
    }

    const headerCells = document.querySelectorAll(".table-header .header-cell");
    let csv =
      Array.from(headerCells)
        .map((h) => `"${h.textContent.trim()}"`)
        .join(",") + "\n";

    visibleRows.forEach((row) => {
      const rowData = Array.from(row.querySelectorAll(".data-cell"))
        .map((cell) => {
          const statusSpan = cell.querySelector("span");
          const text = statusSpan
            ? statusSpan.textContent.trim()
            : cell.textContent.trim();

          return `"${text.replace(/"/g, '""')}"`;
        })
        .join(",");
      csv += rowData + "\n";
    });

    const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);

    link.setAttribute("href", url);
    link.setAttribute("download", "valsentrix_admin_data.csv");
    link.style.visibility = "hidden";

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    console.log(`Exported ${visibleRows.length} rows to CSV.`);
  };

  searchInput.addEventListener("input", filterTable);
  statusFilter.addEventListener("change", filterTable);
  exportBtn.addEventListener("click", exportTableToCSV);
  if (createAdminForm) {
    createAdminForm.addEventListener("submit", handleCreateAdmin);
  }
});
