async function fetchAndDisplaySurveys() {
  console.log("Attempting to fetch survey data...");

  const dataTable = document.querySelector(".data-table");

  if (!dataTable) {
    console.error(
      "FATAL ERROR: The HTML element with class '.data-table' was not found. Please ensure your HTML has the correct container."
    );
    return;
  }

  Array.from(dataTable.children).forEach((child, index) => {
    if (!child.classList.contains("survey-header")) child.remove();
  });

  try {
    const response = await fetch("fetch_surveys.php");

    if (!response.ok) {
      throw new Error(`HTTP error! Status: ${response.status}`);
    }

    const surveys = await response.json();

    if (surveys.error) {
      throw new Error(`Server Error: ${surveys.error}`);
    }

    console.log("Data fetched successfully:", surveys);

    surveys.forEach((survey) => {
      const fullQuestion = survey.question.trim();
      const prefixMatch = fullQuestion.match(/^([A-Za-z]+\d+)\s/);

      let displayQuestionText = fullQuestion;
      if (prefixMatch) {
        displayQuestionText = fullQuestion
          .substring(prefixMatch[0].length)
          .trim();
      }
      const questionCategory = survey.category;

      const statusClass =
        survey.status === "Active" ? "status-active" : "status-inactive";

      const newRow = document.createElement("div");
      newRow.classList.add("table-row", "survey-data-row");
      newRow.dataset.id = survey.id;
      newRow.dataset.status = survey.status;
      newRow.dataset.prefix = questionCategory; 
      newRow.dataset.options = survey.options; 

      newRow.addEventListener("click", handleRowSelection);

      newRow.innerHTML = `
                <div class="table-cell narrow" style="text-align: center;">${survey.id}</div>
                <div class="table-cell question-column">${displayQuestionText}</div>
                <div class="table-cell status-column" style="text-align: center;">
                    <span class="status-badge ${statusClass}">${survey.status}</span>
                </div>
            `;

      dataTable.appendChild(newRow);
    });

    applyFilters();
  } catch (error) {
    console.error("An error occurred during survey fetching:", error);
    const errorDiv = document.createElement("div");
    errorDiv.style.cssText =
      "grid-column: 1 / -1; padding: 20px; color: #cc0033; font-weight: 600; text-align: center;";
    errorDiv.innerHTML = `<i class="fas fa-exclamation-triangle"></i> Failed to load surveys. Check the console for details.`;
    dataTable.appendChild(errorDiv);
  }
}


function filterQuestions(prefix) {
  const dataTable = document.querySelector(".data-table");

  document
    .querySelectorAll(".filter-btn")
    .forEach((btn) => btn.classList.remove("active-filter"));
  if (prefix === "CC") {
    document.getElementById("filter-cc-btn").classList.add("active-filter");
  } else if (prefix === "SQD") {
    document.getElementById("filter-sqd-btn").classList.add("active-filter");
  }

  if (dataTable) {
    dataTable.dataset.currentPrefix = prefix;
  }

  applyFilters();
}

function applyFilters() {
  const dataTable = document.querySelector(".data-table");
  if (!dataTable) return;

  const questionRows = dataTable.querySelectorAll(".table-row.survey-data-row");
  const searchInput = document.getElementById("searchInput");
  const statusFilter = document.getElementById("statusFilter");

  const search = searchInput ? searchInput.value.toLowerCase() : "";
  const status = statusFilter ? statusFilter.value : "";
  const prefix = dataTable.dataset.currentPrefix || ""; 
  questionRows.forEach((row) => {
    const questionText = row
      .querySelector(".question-column")
      .textContent.toLowerCase();
    const rowStatus = row.dataset.status;
    const rowPrefix = row.dataset.prefix;

    let isSearchMatch = questionText.includes(search);
    let isStatusMatch = status === "" || rowStatus === status;
    let isPrefixMatch = prefix === "" || rowPrefix === prefix;

    if (isSearchMatch && isStatusMatch && isPrefixMatch) {
      row.style.display = "grid"; 
    } else {
      row.style.display = "none";
    }
  });
}


const surveyModal = document.getElementById("surveyModal");
const modalTitle = document.getElementById("modalTitle");
const surveyForm = document.getElementById("surveyForm");
const questionTypeSelect = document.getElementById("questionType");
const optionsGroup = document.getElementById("optionsGroup");

function openModal(mode) {
  surveyModal.style.display = "flex";
  surveyForm.reset();

  surveyForm.removeAttribute("data-mode");
  surveyForm.removeAttribute("data-id");

  const questionInput = document.getElementById("surveyQuestion");
  const typeSelect = document.getElementById("questionType");
  const statusCheckbox = document.getElementById("isActive");
  const saveButton = surveyForm.querySelector(".action-btn.save");

  questionInput.readOnly = false;
  typeSelect.disabled = false;
  statusCheckbox.disabled = false;
  saveButton.style.display = "block";
  saveButton.textContent = "SAVE";

  if (mode === "create") {
    modalTitle.textContent = "Create New Survey Question";
    surveyForm.setAttribute("data-mode", "create");
    typeSelect.value = "CC"; 
  } else if ((mode === "edit" || mode === "view") && selectedRow) {
    const id = selectedRow.dataset.id;
    const fullQuestion = selectedRow
      .querySelector(".question-column")
      .textContent.trim();
    const category = selectedRow.dataset.prefix;
    const statusText = selectedRow.dataset.status;
    const options = selectedRow.dataset.options;

    const prefixMatch = fullQuestion.match(/^([A-Za-z]+\d+)\s/);
    const questionText = prefixMatch
      ? fullQuestion.substring(prefixMatch[0].length).trim()
      : fullQuestion;

    questionInput.value = questionText;
    typeSelect.value = category;
    statusCheckbox.checked = statusText === "Active";
    surveyForm.setAttribute("data-id", id);
    document.getElementById("surveyOptions").value = options;

    if (mode === "edit") {
      modalTitle.textContent = "Edit Survey Question";
      surveyForm.setAttribute("data-mode", "edit");
    } else if (mode === "view") {
      modalTitle.textContent = "View Survey Question";

      questionInput.readOnly = true;
      typeSelect.disabled = true;
      statusCheckbox.disabled = true;
      saveButton.style.display = "none";
    }
  }

  toggleOptionsField();
}

function closeModal() {
  surveyModal.style.display = "none";
}

function handleCreate() {
  openModal("create");
}

function toggleOptionsField() {
  const typeSelect = document.getElementById("questionType");
  if (typeSelect.value === "CC" && !typeSelect.disabled) {
    optionsGroup.style.display = "block";
  } else {
    optionsGroup.style.display = "none";
  }
}

async function handleSave(event) {
  event.preventDefault();

  const form = event.target;
  const mode = form.getAttribute("data-mode") || "create"; 
  const questionId = form.getAttribute("data-id"); 

  const category = document.getElementById("questionType").value;
  const questionText = document.getElementById("surveyQuestion").value.trim();

  let status;
  if (mode === "create") {
    status = "Active";
  } else {
    status = document.getElementById("isActive").checked
      ? "Active"
      : "Inactive";
  }

  if (!questionText) {
    alert("Please enter the survey question.");
    return;
  }

  let targetUrl;
  const payload = {
    category: category,
    question: questionText,
    options: document.getElementById("surveyOptions").value.trim(),
    status: status,
  };

  if (mode === "create") {
    targetUrl = "save_survey.php";
  } else if (mode === "edit") {
    if (!questionId) {
      alert("Error: Question ID missing for update.");
      return;
    }
    targetUrl = "update_survey.php";
    payload.id = questionId; 
  } else {
    alert("Invalid form mode or operating in view mode.");
    return;
  }

  console.log(`Sending data for ${mode}:`, payload);

  try {
    const response = await fetch(targetUrl, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });

    const result = await response.json();

    if (response.ok && result.success) {
      alert(`Question ${mode === "edit" ? "updated" : "saved"} successfully!`);
      closeModal();
      await fetchAndDisplaySurveys();
    } else {
      alert(
        `Failed to ${mode === "edit" ? "update" : "save"} question: ` +
          (result.error || "Unknown server error.")
      );
    }
  } catch (error) {
    console.error("Fetch error:", error);
    alert("An unexpected error occurred during the server operation.");
  }
}

let selectedRow = null;

function handleRowSelection(event) {
  const row = event.currentTarget;
  const editBtn = document.getElementById("edit-btn");
  const viewBtn = document.getElementById("view-btn");

  if (selectedRow === row) {
    row.classList.remove("selected");
    selectedRow = null;
  } else {
    if (selectedRow) {
      selectedRow.classList.remove("selected");
    }
    row.classList.add("selected");
    selectedRow = row;
  }

  const isSelected = selectedRow !== null;
  if (editBtn) editBtn.disabled = !isSelected;
  if (viewBtn) viewBtn.disabled = !isSelected;
}

document.addEventListener("DOMContentLoaded", () => {
  document
    .getElementById("filter-cc-btn")
    .addEventListener("click", () => filterQuestions("CC"));
  document
    .getElementById("filter-sqd-btn")
    .addEventListener("click", () => filterQuestions("SQD"));

  const searchInput = document.getElementById("searchInput");
  const statusFilter = document.getElementById("statusFilter");

  if (searchInput) searchInput.addEventListener("input", applyFilters);
  if (statusFilter) statusFilter.addEventListener("change", applyFilters);

  filterQuestions("CC");

  fetchAndDisplaySurveys();

  const createBtn = document.getElementById("create-btn");
  const editBtn = document.getElementById("edit-btn");
  const viewBtn = document.getElementById("view-btn");
  if (createBtn) {
    createBtn.addEventListener("click", handleCreate);
  }

  if (editBtn) {
    editBtn.addEventListener("click", () => {
      if (selectedRow) {
        openModal("edit");
      } else {
        alert("Please select a question to edit.");
      }
    });
  }
  if (viewBtn) {
    viewBtn.addEventListener("click", () => {
      if (selectedRow) {
        openModal("view");
      } else {
        alert("Please select a question to view.");
      }
    });
  }
  if (questionTypeSelect) {
    questionTypeSelect.addEventListener("change", toggleOptionsField);
  }

  if (surveyForm) {
    surveyForm.addEventListener("submit", handleSave);
  }

  let isSortAscending = true; 
  const sortButton = document.getElementById("sort-alpha-btn");

  if (sortButton) {

    sortButton.addEventListener("click", function () {
      const dataTable = document.getElementById("dataTable");

      let rows = Array.from(
        dataTable.querySelectorAll(".table-row.survey-data-row")
      );

      isSortAscending = !isSortAscending; 

      rows.sort((a, b) => {
        const textA =
          a
            .querySelector(".question-column")
            ?.textContent.trim()
            .toLowerCase() || "";
        const textB =
          b
            .querySelector(".question-column")
            ?.textContent.trim()
            .toLowerCase() || "";

        let comparison = textA.localeCompare(textB);

        return isSortAscending ? comparison : comparison * -1;
      });

      rows.forEach((row) => dataTable.appendChild(row));

      const currentSortIndicator = isSortAscending ? "↑" : "↓";
      this.innerHTML = `<img src="assets/question_icon.png" alt="Sort" style="width:16px; height:16px; margin-right:6px;"> Question   ${currentSortIndicator} `;
      this.classList.add("active"); 
    });
  }
});
        const logoutTrigger = document.getElementById('logoutTrigger');
        const logoutModal = document.getElementById('logoutModal');
        const confirmLogout = document.getElementById('confirmLogout');
        const cancelLogout = document.getElementById('cancelLogout');
        logoutTrigger.addEventListener('click', (e) => {
            e.preventDefault(); 
            logoutModal.style.display = 'flex';
        });

        cancelLogout.addEventListener('click', () => {
            logoutModal.style.display = 'none';
        });

        confirmLogout.addEventListener('click', () => {
            window.location.href = 'logout.php';
        });

        window.addEventListener('click', (e) => {
            if (e.target === logoutModal) {
                logoutModal.style.display = 'none';
            }
        });