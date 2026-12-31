/* =========================================
 * MEDIVANCE Student Portal JavaScript
 * ========================================= */

function toggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebarOverlay");
  const icon = document.getElementById("sidebarToggleIcon");
  const button = document.getElementById("sidebarToggle");

  if (!sidebar || !overlay) return;

  if (window.innerWidth <= 991) {
    const isOpen = sidebar.classList.toggle("show");
    overlay.classList.toggle("show", isOpen);
    document.body.classList.toggle("sidebar-mobile-open", isOpen);

    if (icon) icon.className = isOpen ? "bi bi-x-lg" : "bi bi-list";
    if (button) button.setAttribute("aria-expanded", String(isOpen));
  } else {
    document.body.classList.toggle("sidebar-collapsed");
    const collapsed = document.body.classList.contains("sidebar-collapsed");

    if (icon) {
      icon.className = collapsed ? "bi bi-layout-sidebar-inset" : "bi bi-list";
    }
    if (button) button.setAttribute("aria-expanded", String(!collapsed));
  }
}

function closeSidebar() {
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("sidebarOverlay");
  const icon = document.getElementById("sidebarToggleIcon");
  const button = document.getElementById("sidebarToggle");

  if (sidebar) sidebar.classList.remove("show");
  if (overlay) overlay.classList.remove("show");
  document.body.classList.remove("sidebar-mobile-open");

  if (icon) icon.className = "bi bi-list";
  if (button) button.setAttribute("aria-expanded", "false");
}

window.addEventListener("resize", function () {
  if (window.innerWidth > 991) {
    closeSidebar();
  } else {
    document.body.classList.remove("sidebar-collapsed");
  }
});

/* =========================================
 * Password Visibility Toggle
 * ========================================= */
function togglePassword(id, button) {
  const input = document.getElementById(id || "password");
  if (!input) return;

  const icon = button ? button.querySelector("i") : document.getElementById("eyeIcon");

  if (input.type === "password") {
    input.type = "text";
    if (icon) icon.className = "bi bi-eye-slash";
  } else {
    input.type = "password";
    if (icon) icon.className = "bi bi-eye";
  }
}

/* =========================================
 * Profile Photo Preview (Settings/Profile)
 * ========================================= */
let selectedProfilePhoto = null;

function previewProfilePhoto(input) {
  const file = input.files && input.files[0];
  if (!file) return;

  const allowedTypes = ["image/jpeg", "image/png", "image/webp"];
  if (!allowedTypes.includes(file.type)) {
    alert("Please select a JPG, PNG, or WEBP image.");
    input.value = "";
    return;
  }

  if (file.size > 2 * 1024 * 1024) {
    alert("Image size must be less than 2 MB.");
    input.value = "";
    return;
  }

  selectedProfilePhoto = file;
  const preview = document.getElementById("editProfilePreview");
  if (!preview) return;

  const reader = new FileReader();
  reader.onload = function (e) {
    preview.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

function removeProfilePhoto(defaultUrl) {
  selectedProfilePhoto = null;
  const input = document.getElementById("profilePhotoInput");
  const preview = document.getElementById("editProfilePreview");
  if (input) input.value = "";
  if (preview && defaultUrl) preview.src = defaultUrl;
}

/* =========================================
 * Password Match Helper (6-digit PIN)
 * ========================================= */
function checkPinMatch() {
  const newInput = document.getElementById("newPassword");
  const confirmInput = document.getElementById("confirmPassword");
  const message = document.getElementById("matchMessage");
  if (!newInput || !confirmInput || !message) return true;

  if (!confirmInput.value) {
    message.textContent = "";
    message.className = "mt-2 d-block";
    return false;
  }

  if (newInput.value === confirmInput.value) {
    message.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Passwords match';
    message.className = "mt-2 d-block text-success fw-semibold";
    return true;
  }

  message.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i> Passwords do not match';
  message.className = "mt-2 d-block text-danger fw-semibold";
  return false;
}

function checkPinRules() {
  const newInput = document.getElementById("newPassword");
  if (!newInput) return true;

  const val = newInput.value;
  const digitsOnly = /^\d*$/.test(val);
  const exactSix = /^\d{6}$/.test(val);

  const setRule = (id, valid) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.toggle("valid", valid);
    const icon = el.querySelector("i");
    if (icon) {
      icon.className = valid ? "bi bi-check-circle-fill" : "bi bi-circle";
    }
  };

  setRule("ruleLength", exactSix);
  setRule("ruleDigits", val.length > 0 && digitsOnly);

  const bar = document.getElementById("strengthBar");
  const text = document.getElementById("strengthText");
  if (bar && text) {
    const pct = Math.min(Math.round((val.length / 6) * 100), 100);
    bar.style.width = digitsOnly ? pct + "%" : "100%";
    if (!val) {
      bar.style.background = "#edf1f7";
      text.textContent = "Enter a 6-digit numeric password";
    } else if (!digitsOnly) {
      bar.style.background = "#dc3545";
      text.textContent = "Digits only (0-9)";
    } else if (exactSix) {
      bar.style.background = "#159665";
      text.textContent = "Valid 6-digit login password";
    } else {
      bar.style.background = "#ffc107";
      text.textContent = `${val.length} / 6 digits`;
    }
  }

  return exactSix;
}

document.addEventListener("DOMContentLoaded", function () {
  const newPasswordInput = document.getElementById("newPassword");
  const confirmPasswordInput = document.getElementById("confirmPassword");

  if (newPasswordInput) {
    newPasswordInput.addEventListener("input", function () {
      checkPinRules();
      checkPinMatch();
    });
  }

  if (confirmPasswordInput) {
    confirmPasswordInput.addEventListener("input", checkPinMatch);
  }
});

/* =========================================
 * Performance Overview Chart (Dashboard & Results)
 * ========================================= */
let performanceChartInstance = null;

const performanceData = {
  labels: [
    "Test 01", "Test 02", "Test 03",
    "Test 04", "Test 05", "Test 06",
    "Test 07", "Test 08", "Test 09",
    "Test 10", "Test 11", "Test 12",
  ],
  scores: [55, 62, 58, 70, 68, 75, 72, 80, 85, 78, 88, 92],
};

function loadPerformanceChart(count = 6) {
  const canvas = document.getElementById("performanceChart");
  if (!canvas || typeof Chart === "undefined") return;

  const labels = performanceData.labels.slice(-count);
  const scores = performanceData.scores.slice(-count);

  if (performanceChartInstance) {
    performanceChartInstance.destroy();
  }

  performanceChartInstance = new Chart(canvas, {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        {
          label: "Test Score",
          data: scores,
          borderColor: "#1768cf",
          backgroundColor: "rgba(23,104,207,0.12)",
          fill: true,
          tension: 0.4,
          borderWidth: 3,
          pointRadius: 5,
          pointHoverRadius: 7,
          pointBackgroundColor: "#1768cf",
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        intersect: false,
        mode: "index",
      },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function (context) {
              return " Score: " + context.parsed.y + "%";
            },
          },
        },
      },
      scales: {
        y: {
          beginAtZero: true,
          max: 100,
          ticks: {
            stepSize: 20,
            callback: (value) => value + "%",
          },
          grid: { color: "#edf1f7" },
        },
        x: {
          grid: { display: false },
        },
      },
    },
  });
}

document.addEventListener("DOMContentLoaded", function () {
  if (document.getElementById("performanceChart")) {
    loadPerformanceChart(6);

    const chartSelect = document
      .querySelector(".chart-area")
      ?.closest(".content-card")
      ?.querySelector("select");

    if (chartSelect) {
      chartSelect.addEventListener("change", function () {
        const count = this.selectedIndex === 0 ? 6 : 12;
        loadPerformanceChart(count);
      });
    }
  }

  document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (tab) {
    tab.addEventListener("shown.bs.tab", function () {
      requestAnimationFrame(function () {
        if (performanceChartInstance) {
          performanceChartInstance.resize();
        } else if (document.getElementById("performanceChart")) {
          loadPerformanceChart(6);
        }
      });
    });
  });
});

/* =========================================
 * Results Page Filter & Detail Modal
 * ========================================= */
document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("searchTest");
  const filterSelect = document.getElementById("filterStatus");
  const resultTable = document.getElementById("resultTable");

  if (!resultTable) return;

  function applyResultFilters() {
    const query = (searchInput?.value || "").trim().toLowerCase();
    const status = filterSelect?.value || "all";

    resultTable.querySelectorAll("tr").forEach(function (row) {
      const name = (row.querySelector(".test-name")?.textContent || "").toLowerCase();
      const rowStatus = row.dataset.status || "";
      const matchesQuery = !query || name.includes(query);
      const matchesStatus = status === "all" || rowStatus === status;
      row.style.display = matchesQuery && matchesStatus ? "" : "none";
    });
  }

  if (searchInput) searchInput.addEventListener("input", applyResultFilters);
  if (filterSelect) filterSelect.addEventListener("change", applyResultFilters);

  const modalEl = document.getElementById("resultModal");
  if (modalEl && typeof bootstrap !== "undefined") {
    resultTable.querySelectorAll("tr").forEach(function (row) {
      row.style.cursor = "pointer";
      row.addEventListener("click", function () {
        const cells = row.querySelectorAll("td");
        if (cells.length < 6) return;

        const nameEl = document.getElementById("modalTestName");
        const scoreEl = document.getElementById("modalScore");
        const accuracyEl = document.getElementById("modalAccuracy");
        const statusEl = document.getElementById("modalStatus");

        if (nameEl) nameEl.textContent = cells[0].textContent.trim();
        if (scoreEl) scoreEl.textContent = cells[3].textContent.trim();
        if (accuracyEl) accuracyEl.textContent = cells[4].textContent.trim();
        if (statusEl) {
          const isPass = row.dataset.status === "pass";
          statusEl.textContent = cells[5].textContent.trim();
          statusEl.className = isPass ? "text-success" : "text-danger";
        }

        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      });
    });
  }
});

/* =========================================
 * Online Exam Engine
 * ========================================= */
const examQuestionList = document.getElementById("questionList");
const questionBlocks = examQuestionList
  ? examQuestionList.querySelectorAll(".question-block")
  : [];
const totalQuestions = questionBlocks.length;

let currentQuestion = 0;
let answers = new Array(totalQuestions).fill(null);
let markedForReview = new Array(totalQuestions).fill(false);
let visitedQuestions = new Array(totalQuestions).fill(false);
let remainingSeconds = 3 * 60 * 60; // 3 hours default (overridden by data-duration-seconds)
let examSubmitted = false;
let examTimerInterval = null;

function renderQuestion() {
  if (!totalQuestions) return;

  questionBlocks.forEach(function (block, index) {
    block.classList.toggle("active", index === currentQuestion);

    block.querySelectorAll('input[type="radio"]').forEach(function (radio) {
      const checked = answers[index] !== null && answers[index] === parseInt(radio.value, 10);
      radio.checked = checked;
      const label = radio.closest(".option-item");
      if (label) label.classList.toggle("selected", checked);
    });
  });

  visitedQuestions[currentQuestion] = true;

  const questionNumber = document.getElementById("questionNumber");
  if (questionNumber) {
    questionNumber.textContent = "Question " + String(currentQuestion + 1).padStart(2, "0");
  }

  const questionCount = document.getElementById("questionCount");
  if (questionCount) {
    questionCount.textContent = "Question " + (currentQuestion + 1) + " of " + totalQuestions;
  }

  const reviewBtn = document.getElementById("reviewBtn");
  if (reviewBtn) {
    reviewBtn.classList.toggle("marked", markedForReview[currentQuestion]);
    reviewBtn.innerHTML = markedForReview[currentQuestion]
      ? '<i class="bi bi-bookmark-fill"></i> Marked for Review'
      : '<i class="bi bi-bookmark"></i> Mark for Review';
  }

  const prevBtn = document.getElementById("prevBtn");
  if (prevBtn) {
    prevBtn.disabled = currentQuestion === 0;
  }

  const nextBtnText = document.getElementById("nextBtnText");
  const nextBtnIcon = document.getElementById("nextBtnIcon");
  if (nextBtnText) {
    nextBtnText.textContent = currentQuestion === totalQuestions - 1 ? "Submit Exam" : "Save & Next";
  }
  if (nextBtnIcon) {
    nextBtnIcon.className =
      currentQuestion === totalQuestions - 1 ? "bi bi-send-check ms-1" : "bi bi-arrow-right ms-1";
  }

  renderPalette();
  updateProgress();
}

function nextQuestion() {
  if (currentQuestion < totalQuestions - 1) {
    currentQuestion++;
    renderQuestion();
  } else {
    submitExam(false);
  }
}

function previousQuestion() {
  if (currentQuestion > 0) {
    currentQuestion--;
    renderQuestion();
  }
}

function toggleReview() {
  if (!totalQuestions) return;
  markedForReview[currentQuestion] = !markedForReview[currentQuestion];
  renderQuestion();
}

function renderPalette() {
  const palette = document.getElementById("questionPalette");
  if (!palette) return;

  palette.innerHTML = "";

  questionBlocks.forEach(function (_, index) {
    const button = document.createElement("button");
    button.type = "button";
    button.className = "palette-btn";
    button.textContent = index + 1;

    if (markedForReview[index]) {
      button.classList.add("review");
    } else if (answers[index] !== null) {
      button.classList.add("answered");
    } else if (!visitedQuestions[index]) {
      button.classList.add("not-visited");
    } else {
      button.classList.add("not-answered");
    }

    if (currentQuestion === index) {
      button.classList.add("current");
    }

    button.addEventListener("click", function () {
      currentQuestion = index;
      visitedQuestions[index] = true;
      renderQuestion();
    });

    palette.appendChild(button);
  });

  updatePaletteSummary();
}

function updatePaletteSummary() {
  const answered = answers.filter((a) => a !== null).length;
  const review = markedForReview.filter(Boolean).length;
  const visited = visitedQuestions.filter(Boolean).length;
  const notVisited = totalQuestions - visited;
  const notAnswered = answers.filter((a, i) => a === null && visitedQuestions[i]).length;

  const setText = (id, value) => {
    const el = document.getElementById(id);
    if (el) el.textContent = value;
  };

  setText("paletteAnswered", answered);
  setText("paletteNotAnswered", notAnswered);
  setText("paletteReview", review);
  setText("paletteNotVisited", notVisited);
  setText("totalQuestionCount", totalQuestions + " Questions");
}

function updateProgress() {
  const answered = answers.filter((a) => a !== null).length;
  const percentage = totalQuestions ? Math.round((answered / totalQuestions) * 100) : 0;

  const bar = document.getElementById("progressBar");
  if (bar) bar.style.width = percentage + "%";

  const percentageEl = document.getElementById("progressPercentage");
  if (percentageEl) percentageEl.textContent = percentage + "%";

  const countEl = document.getElementById("answeredCount");
  if (countEl) countEl.textContent = answered + " / " + totalQuestions;

  updatePaletteSummary();
}

function updateTimer() {
  if (examSubmitted) return;

  const hours = Math.floor(remainingSeconds / 3600);
  const minutes = Math.floor((remainingSeconds % 3600) / 60);
  const seconds = remainingSeconds % 60;

  const timerElement = document.getElementById("timer");
  if (timerElement) {
    const formatted =
      String(hours).padStart(2, "0") +
      ":" +
      String(minutes).padStart(2, "0") +
      ":" +
      String(seconds).padStart(2, "0");
    timerElement.innerHTML = '<i class="bi bi-clock me-1"></i> ' + formatted;

    if (remainingSeconds <= 300) {
      timerElement.classList.add("timer-warning");
    }
  }

  if (remainingSeconds <= 0) {
    remainingSeconds = 0;
    clearInterval(examTimerInterval);
    submitExam(true);
    return;
  }

  remainingSeconds--;
}

function startExamTimer() {
  if (examTimerInterval !== null) return;
  const timerElement = document.getElementById("timer");
  const customDuration = parseInt(timerElement?.dataset?.durationSeconds || "", 10);
  if (!isNaN(customDuration) && customDuration > 0) {
    remainingSeconds = customDuration;
  }

  updateTimer();
  examTimerInterval = setInterval(updateTimer, 1000);
}

function submitExam(autoSubmit) {
  if (examSubmitted || !totalQuestions) return;

  if (!autoSubmit && !confirm("Are you sure you want to submit your exam?")) {
    return;
  }

  examSubmitted = true;
  clearInterval(examTimerInterval);

  let correct = 0;
  let wrong = 0;
  let skipped = 0;
  const marksPerQuestion = 4;

  questionBlocks.forEach(function (block, index) {
    const correctAnswer = parseInt(block.dataset.correct, 10);
    const selectedAnswer = answers[index];

    if (selectedAnswer === null) {
      skipped++;
    } else if (selectedAnswer === correctAnswer) {
      correct++;
    } else {
      wrong++;
    }
  });

  const obtainedMarks = correct * marksPerQuestion;
  const maximumMarks = totalQuestions * marksPerQuestion;
  const percentage = maximumMarks > 0 ? Math.round((obtainedMarks / maximumMarks) * 100) : 0;

  const setText = (id, val) => {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
  };

  setText("correctCount", correct);
  setText("wrongCount", wrong);
  setText("unansweredCount", skipped);
  setText("totalCount", totalQuestions);
  setText("resultMarks", obtainedMarks + " / " + maximumMarks);
  setText("resultPercentage", percentage + "%");

  const progress = document.getElementById("resultProgress");
  if (progress) progress.style.width = percentage + "%";

  const status = document.getElementById("resultStatus");
  if (status) {
    status.textContent =
      percentage >= 40 ? "Congratulations! You Passed" : "Better Luck Next Time!";
    status.className =
      percentage >= 40 ? "mt-4 fw-bold text-success" : "mt-4 fw-bold text-danger";
  }

  const modalEl = document.getElementById("resultModal");
  if (modalEl && typeof bootstrap !== "undefined") {
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }
}

if (examQuestionList) {
  examQuestionList.addEventListener("change", function (e) {
    if (!e.target.matches('input[type="radio"]')) return;

    const block = e.target.closest(".question-block");
    if (!block) return;

    const index = Array.from(questionBlocks).indexOf(block);
    if (index === -1) return;

    answers[index] = parseInt(e.target.value, 10);
    renderQuestion();
  });
}

document.addEventListener("DOMContentLoaded", function () {
  if (totalQuestions > 0) {
    renderQuestion();
    startExamTimer();
  }
});
