<?php
session_start();

require_once 'db_connect.php';

$prev_survey_page = 'user-information.php'; // The actual previous page (User Info form)
$action_page = 'process_cc.php'; // The script that handles saving answers
$questions_per_page = 3;
$current_page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($current_page < 1)
  $current_page = 1;
$count_sql = "SELECT COUNT(survey_id) AS total_count FROM tbl_survey WHERE question_category = 'CC' AND survey_status = 1";
$count_result = $conn->query($count_sql);
$total_questions = 0;
if ($count_result && $row = $count_result->fetch_assoc()) {
  $total_questions = (int) $row['total_count'];
}
$total_pages = ceil($total_questions / $questions_per_page);
if ($total_pages > 0 && $current_page > $total_pages) {
  header("Location: sqd_all.php?page=1");
  exit();
} elseif ($total_pages == 0) {
  header("Location: sqd_all.php?page=1");
  exit();
}
$start_limit = ($current_page - 1) * $questions_per_page;
$control_id = isset($_SESSION['control_no']) ? $_SESSION['control_no'] : 'N/A';
$sql = "SELECT survey_id,
        survey_type,
        survey_question,
        survey_options    /* <-- IMPORTANT: Fetching the options column */
    FROM
        tbl_survey
    WHERE
        question_category = 'CC' AND survey_status = 1
    ORDER BY
        survey_id ASC
    LIMIT $questions_per_page OFFSET $start_limit";
$result = $conn->query($sql);
$cc_questions = [];
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $cc_questions[] = $row; // Store the full question row
  }
}
if (empty($cc_questions)) {
  header("Location: sqd_all.php?page=1");
  exit();
}
// --- NEW LOGIC: Fetch TOTAL SQD pages (Must match SQD logic) ---
$sqd_questions_per_page = 3; // Must match sqd_all.php
$sqd_count_sql = "SELECT COUNT(survey_id) AS total_sqd_count FROM tbl_survey WHERE question_category = 'SQD' AND survey_status = 1";
$sqd_count_result = $conn->query($sqd_count_sql);
$total_sqd_questions = 0;
if ($sqd_count_result && $row = $sqd_count_result->fetch_assoc()) {
    $total_sqd_questions = (int)$row['total_sqd_count'];
}

$total_sqd_pages = ceil($total_sqd_questions / $sqd_questions_per_page);
// --- END NEW LOGIC ---
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ValSyntrix Survey - Citizen's Charter</title>
  <link rel="stylesheet" href="ccwantutri.css" />
</head>

<body>
  <header>
    <img src="assets/VAL_LOGO.png" alt="Valenzuela City Logo" />
    <div class="header-text">
      <p class="government-text">CITY GOVERNMENT OF VALENZUELA</p>
      <h1>ValSyntrix</h1>
      <p class="tagline">HELP US TO SERVE YOU BETTER!</p>
    </div>
  </header>
  <div class="instructions">
    <p>
      INSTRUCTIONS: Please place a <b>Check mark (✓)</b> in the designated box that corresponds to your answer on the
      Citizen’s Charter (CC) questions. The Citizen’s Charter is an official document that reflects the services of a
      government agency/office including its requirements, fees, and processing times among others.
    </p>
  </div>
  <div class="container">
    <form method="POST" action="<?php echo $action_page; ?>" onsubmit="return validateAndNext();">
      <input type="hidden" name="user_controlID" value="<?php echo htmlspecialchars($control_id); ?>" />
      <input type="hidden" name="current_page" value="<?php echo $current_page; ?>">
      <?php
      if ($current_page < $total_pages) {
        // Next CC page
        $redirect_target = 'cc.php?page=' . ($current_page + 1);
        $final_submit = 0;
      } else {
        // Last CC page, redirect to the next survey section
        $redirect_target = 'sqd_all.php?page=1';
        $final_submit = 1;
      }
      ?>
      <input type="hidden" name="next_page_url" value="<?php echo htmlspecialchars($redirect_target); ?>">
      <input type="hidden" name="final_submit" value="<?php echo $final_submit; ?>">
      <?php foreach ($cc_questions as $q):
        $radio_name = strtolower($q['survey_type']);
        $options_html = '';

        // 1. Split the comma-separated string from the database
        $options = array_filter(array_map('trim', explode(',', $q['survey_options'] ?? '')));

        // 2. Generate options dynamically
        if (!empty($options)) {
          $value_counter = 1;
          foreach ($options as $option_text) {
            // The value for saving remains numeric (1, 2, 3...)
            $options_html .= '
                      <li><label><input type="radio" name="' . $radio_name . '" value="' . $value_counter . '" /> ' . $value_counter . '. ' . htmlspecialchars($option_text) . '</label></li>
                  ';
            $value_counter++;
          }
        }
        ?>
        <section class="question-section cc-section-<?php echo htmlspecialchars($q['survey_type']); ?>">
          <div class="cc-badge"><?php echo htmlspecialchars($q['survey_type']); ?></div>
          <h2>
            <?php echo htmlspecialchars($q['survey_question']); ?>
          </h2>
          <ul class="options">
            <?php echo $options_html; ?>
          </ul>
        
        </section>
        
      <?php endforeach; ?>
        <div class="progress-container">
        <h2>Survey Progress</h2>
          <div class="progress-bar">
              <div class="progress" id="surveyProgress" style="width: 20%;"></div>
          </div>
      </div>
      <div class="buttons">

        <?php if ($current_page > 1): ?>

          <button type="button" class="back"
            onclick="window.location.href='cc.php?page=<?php echo $current_page - 1; ?>'">BACK</button>

        <?php else: ?>

          <button type="button" class="back"
            onclick="window.location.href='<?php echo $prev_survey_page; ?>'">BACK</button>

        <?php endif; ?>

        <button type="submit" class="next">

          <?php echo ($current_page == $total_pages) ? 'NEXT' : 'NEXT'; ?>

        </button>

    </form>

  </div>

  <script>
    
    (function () {
      const STORAGE_PREFIX = 'valsyntrix_cc_answers_';
      const CONTROL_ID = '<?php echo addslashes($control_id); ?>'; // server-side value from cc.php
      const PAGE = <?php echo (int) $current_page; ?>;

      function storageKey() {
        return STORAGE_PREFIX + CONTROL_ID;
      }

      function readStorage() {
        try {
          return JSON.parse(localStorage.getItem(storageKey()) || '{"pages":{}}');
        } catch (e) {
          return { pages: {} };
        }
      }

      function writeStorage(obj) {
        try {
          localStorage.setItem(storageKey(), JSON.stringify(obj));
        } catch (e) {
          // ignore quota errors
          console.warn('Could not save answers', e);
        }
      }

      function collectPageAnswers() {
        const answers = {};
        // radio groups and checkboxes and textareas/inputs
        document.querySelectorAll('input[name], textarea[name], select[name]').forEach(el => {
          const name = el.name;
          if (!name) return;
          if (el.type === 'radio') {
            if (el.checked) answers[name] = el.value;
          } else if (el.type === 'checkbox') {
            // store array of checked values for checkbox groups
            answers[name] = answers[name] || [];
            if (el.checked) answers[name].push(el.value);
          } else {
            answers[name] = el.value;
          }
        });
        return answers;
      }

      function applyAnswersToPage(savedAnswers) {
        if (!savedAnswers) return;
        Object.keys(savedAnswers).forEach(name => {
          const val = savedAnswers[name];
          const els = Array.from(document.getElementsByName(name));
          if (!els.length) return;
          if (els[0].type === 'radio') {
            const radio = els.find(r => r.value === val);
            if (radio) radio.checked = true;
          } else if (els[0].type === 'checkbox') {
            // val expected to be array
            els.forEach(cb => cb.checked = Array.isArray(val) && val.includes(cb.value));
          } else {
            els[0].value = val;
          }
        });
      }

      function saveCurrentPage() {
        const storage = readStorage();
        storage.pages = storage.pages || {};
        storage.pages[PAGE] = collectPageAnswers();
        storage.updatedAt = Date.now();
        writeStorage(storage);
      }

      function loadCurrentPage() {
        const storage = readStorage();
        const pageAnswers = storage.pages ? storage.pages[PAGE] : null;
        if (!pageAnswers) return;
        applyAnswersToPage(pageAnswers);
      }

      function clearErrors() {
        document.querySelectorAll('.question-section.error').forEach(section => {
          section.classList.remove('error');
        });
      }

      function highlightSection(sectionClass) {
        const section = document.querySelector(`.${sectionClass}`);
        if (section) {
          section.classList.add('error');
          section.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
      }

      function validateAndNext() {
        clearErrors();
        
        // Get all question sections on current page
        const sections = document.querySelectorAll('.question-section');
        let allAnswered = true;
        let firstUnanswered = null;

        sections.forEach(section => {
          const radios = section.querySelectorAll('input[type="radio"]');
          const isAnswered = Array.from(radios).some(r => r.checked);
          
          if (!isAnswered) {
            allAnswered = false;
            if (!firstUnanswered) {
              firstUnanswered = section;
            }
            section.classList.add('error');
          }
        });

        if (!allAnswered) {
          alert('Please answer all questions on this page.');
          if (firstUnanswered) {
            firstUnanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
          return false;
        }

        saveCurrentPage();
        return true;
      }

      // Auto-save when any input changes on the page
      document.addEventListener('change', function (e) {
        const target = e.target;
        if (!target || !target.name) return;
        saveCurrentPage();
        // Remove error highlight when user selects an answer
        const section = target.closest('.question-section');
        if (section) {
          section.classList.remove('error');
        }
      }, true);

      // Save before the page unloads (navigation, back/forward)
      window.addEventListener('beforeunload', function () {
        saveCurrentPage();
      });

      // Ensure form submit validates and saves
      const form = document.querySelector('form');
      if (form) {
        form.addEventListener('submit', function (e) {
          if (!validateAndNext()) {
            e.preventDefault();
            return false;
          }
          saveCurrentPage();
        });
      }

      // Load stored answers for current control id + page on DOM ready
      document.addEventListener('DOMContentLoaded', function () {
        // only load if there is a valid control id
        if (CONTROL_ID && CONTROL_ID !== 'N/A') {
          loadCurrentPage();
          updateProgress();
        }
      });

      // Public helpers (optional) - can be used by other pages to clear data after final submit:
      window.ValSyntrixCC = {
        saveCurrentPage,
        loadCurrentPage,
        clearAllForCurrentControl: function () {
          localStorage.removeItem(storageKey());
        }
      };
    })();
    const TOTAL_CC_PAGES = <?php echo $total_pages; ?>; // Total CC pages on this file
const TOTAL_SQD_PAGES = <?php echo $total_sqd_pages; ?>; // Total SQD pages fetched above
const TOTAL_STEPS = TOTAL_CC_PAGES + TOTAL_SQD_PAGES;
    function updateProgress() {
    // CC is the first section. Current step is the CC page number.
    const currentStep = PAGE; 
    const percentage = (currentStep / TOTAL_STEPS) * 100;

    const progressBar = document.getElementById('surveyProgress');
    
    if (progressBar) {
        // Limit the minimum progress to 1% to make it visible on page 1
        progressBar.style.width = Math.max(1, percentage) + '%';
    }
}

    
  </script>
</body>

</html>