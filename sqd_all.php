<?php
session_start();
if (!isset($_SESSION['sqd_all_answers'])) {
    $_SESSION['sqd_all_answers'] = [];
}
$control_id = isset($_SESSION['control_no']) ? $_SESSION['control_no'] : 'N/A';
require_once 'db_connect.php';
$action_page = 'process_sqd_all.php';
$final_next_page = 'suggestions.php';
$cc_questions_per_page = 3;
$cc_count_sql = "SELECT COUNT(survey_id) AS total_cc_count FROM tbl_survey WHERE question_category = 'CC' AND survey_status = 1";
$cc_count_result = $conn->query($cc_count_sql);
$total_cc_questions = 0;
if ($cc_count_result && $row = $cc_count_result->fetch_assoc()) {
    $total_cc_questions = (int) $row['total_cc_count'];
}

$total_cc_pages = ceil($total_cc_questions / $cc_questions_per_page);
$prev_survey_page = 'cc.php?page=' . max(1, $total_cc_pages);
$questions_per_page = 3;
$current_page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($current_page < 1)
    $current_page = 1; 

$count_sql = "SELECT COUNT(survey_id) AS total_count FROM tbl_survey WHERE question_category = 'SQD' AND survey_status = 1";
$count_result = $conn->query($count_sql);
$total_questions = 0;
if ($count_result && $row = $count_result->fetch_assoc()) {
    $total_questions = (int) $row['total_count'];
}

$total_pages = ceil($total_questions / $questions_per_page);

if ($current_page > $total_pages && $total_pages > 0) {
    if ($total_pages > 0) {
        header("Location: sqd_all.php?page=$total_pages");
        exit();
    } else {
        header("Location: $final_next_page");
        exit();
    }
}

$start_limit = ($current_page - 1) * $questions_per_page;
$sql = "SELECT 
            survey_id, 
            survey_type, 
            survey_question 
        FROM 
            tbl_survey 
        WHERE 
            question_category = 'SQD' AND survey_status = 1 
        ORDER BY 
            survey_id ASC
        LIMIT $questions_per_page OFFSET $start_limit";

$result = $conn->query($sql);
$sqd_questions = [];
$question_ids = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $sqd_questions[] = $row;
        $question_ids[] = $row['survey_id'];
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ValSyntrix Survey (Page <?php echo $current_page; ?> of <?php echo $total_pages; ?>)</title>
    <link rel="stylesheet" href="sdq-styles.css" />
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
            INSTRUCTIONS: Please select the best that corresponds to your answer.
    </div>
    <div class="container">
        <form method="POST" action="<?php echo $action_page; ?>" id="sqd-form">
            <input type="hidden" name="user_controlID" value="<?php echo htmlspecialchars($control_id); ?>">
            <?php
            if ($current_page < $total_pages) {
                $redirect_target = 'sqd_all.php?page=' . ($current_page + 1);
            } else {
                $redirect_target = $final_next_page;
            }
            ?>
            <input type="hidden" name="next_page_url" value="<?php echo htmlspecialchars($redirect_target); ?>">
            <input type="hidden" name="current_page" value="<?php echo $current_page; ?>">
            <?php if ($current_page == $total_pages && $total_pages > 0): ?>
                <input type="hidden" name="final_submit" value="1">
            <?php endif; ?>

            <?php if (!empty($sqd_questions)): ?>
                <?php foreach ($sqd_questions as $q):
                    $slider_id = 'sqd-slider-' . $q['survey_id'];
                    $input_name = 'sqd_' . $q['survey_id'];
                    ?>
                    <section class="question-section cc1-section">
                        <div class="cc-badge"><?php echo htmlspecialchars($q['survey_type']); ?></div>
                        <h2>
                            <?php echo htmlspecialchars($q['survey_question']); ?>
                        </h2>

                        <div class="satisfaction-slider-container">
                            <input type="range" min="0" max="6" value="0" step="1" id="<?php echo $slider_id; ?>"
                                name="<?php echo $input_name; ?>" class="satisfaction-slider" required>
                            <div class="scale-labels">
                                <div class="label-point" data-value="0">
                                </div>
                                <div class="label-point" data-value="1">
                                    <span class="text">Strongly <br> Disagree</span>
                                </div>
                                <div class="label-point" data-value="2">
                                    <span class="text">Disagree</span>
                                </div>
                                <div class="label-point" data-value="3">
                                    <span class="text">Neither Agree <br> or Disagree</span>
                                </div>
                                <div class="label-point" data-value="4">
                                    <span class="text">Agree</span>
                                </div>
                                <div class="label-point" data-value="5">
                                    <span class="text">Strongly <br> Agree</span>
                                </div>
                                <div class="label-point" data-value="6">
                                    <span class="text">Not<br>Applicable</span>
                                </div>
                            </div>
                        </div>
                    </section>

                <?php endforeach; ?>
                <div class="progress-container">
                    <h2>Survey Progress</h2>
                    <div class="progress-bar">
                        <div class="progress" id="surveyProgress" style="width: 40%;"></div>
                    </div>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 20px;">No SQD questions were found for this page.</p>
            <?php endif; ?>


            <div class="buttons">
                <?php if ($current_page > 1): ?>
                    <button type="button" class="back"
                        data-target-url="sqd_all.php?page=<?php echo $current_page - 1; ?>">BACK</button>
                <?php elseif ($current_page == 1): ?>
                    <button type="button" class="back" data-target-url="<?php echo $prev_survey_page; ?>">BACK</button>
                <?php else: ?>
                    <div style="width: 100px;"></div>
                <?php endif; ?>

                <?php if ($current_page <= $total_pages || $total_pages == 0): ?>
                    <button type="button" class="next"
                        data-is-final="<?php echo ($current_page == $total_pages || $total_pages == 0) ? 'true' : 'false'; ?>">
                        <?php echo ($current_page == $total_pages || $total_pages == 0) ? 'NEXT' : 'NEXT'; ?>
                    </button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <script>
        const CURRENT_PAGE_QUESTION_IDS = <?php echo json_encode($question_ids); ?>;
        const STORAGE_PREFIX = 'valsyntrix_sqd_answers_';
        const CONTROL_ID = document.querySelector('input[name="user_controlID"]').value;
        // MODIFICATION: Set default value to 0
        const DEFAULT_VALUE = 0;
        // MODIFICATION: Max value is now 7 points (0 to 6)
        const MAX_VALUE = 6;
        const MIN_VALUE = 0;

        function storageKey() {
            return CONTROL_ID && CONTROL_ID !== 'N/A' ? STORAGE_PREFIX + CONTROL_ID : STORAGE_PREFIX + 'temp';
        }

        function getFullAnswers() {
            try {
                const saved = localStorage.getItem(storageKey());
                return saved ? JSON.parse(saved) : {};
            } catch (e) {
                console.error("Error reading Local Storage:", e);
                return {};
            }
        }
        function clearAllSavedData() {
            localStorage.removeItem(storageKey());
            console.log('SQD Answers cleared from Local Storage for control:', CONTROL_ID);
        }

        function saveAnswers() {
            const currentAnswers = getFullAnswers();
            const pageAnswers = {};

            CURRENT_PAGE_QUESTION_IDS.forEach(surveyId => {
                const inputName = `sqd_${surveyId}`;
                const slider = document.querySelector(`[name="${inputName}"]`);
                if (slider) {
                    pageAnswers[inputName] = slider.value;
                }
            });

            const mergedAnswers = {
                ...currentAnswers,
                ...pageAnswers
            };
            try {
                localStorage.setItem(storageKey(), JSON.stringify(mergedAnswers));
                console.log('SQD Answers merged and saved to Local Storage.');
            } catch (e) {
                console.error("Error writing to Local Storage:", e);
            }
        }

        function loadAnswers() {
            const answers = getFullAnswers();
            CURRENT_PAGE_QUESTION_IDS.forEach(surveyId => {
                const inputName = `sqd_${surveyId}`;
                const slider = document.querySelector(`[name="${inputName}"]`);
                if (slider) {
                    // Check if a stored answer exists, otherwise use DEFAULT_VALUE (0)
                    const storedValue = answers[inputName];
                    if (storedValue) {
                        slider.value = storedValue;
                    } else {
                        slider.value = DEFAULT_VALUE;
                    }
                }
            });
            console.log('SQD Answers loaded from Local Storage.');
        }

        function handleNext(event) {
            event.preventDefault();
            const form = document.getElementById('sqd-form');
            const isFinal = event.currentTarget.getAttribute('data-is-final') === 'true';

            // MODIFICATION: Check that the value is NOT 0 (the unselected state)
            const allAnswered = CURRENT_PAGE_QUESTION_IDS.every(surveyId => {
                const inputName = `sqd_${surveyId}`;
                const slider = document.querySelector(`[name="${inputName}"]`);
                // Ensure the slider exists AND its value is not the default unselected state (0)
                return slider && slider.value !== '' && slider.value !== '0';
            });

            if (!allAnswered) {
                alert('Please answer all questions on this page by selecting a response.');
                return;
            }

            saveAnswers();

            if (isFinal) {
                const allAnswers = getFullAnswers();

                for (const name in allAnswers) {
                    if (allAnswers.hasOwnProperty(name)) {
                        // Exclude the unselected answer (0) from being submitted as an official answer
                        if (allAnswers[name] !== '0') {
                            if (!form.querySelector(`input[name="${name}"][type="hidden"]`)) {
                                const hiddenInput = document.createElement('input');
                                hiddenInput.type = 'hidden';
                                hiddenInput.name = name;
                                hiddenInput.value = allAnswers[name];
                                form.appendChild(hiddenInput);
                            }
                        }
                    }
                }

                clearAllSavedData();

                form.submit();

            } else {
                const nextPageUrl = form.elements['next_page_url'].value;
                window.location.href = nextPageUrl;
            }
        }

        function handleBack(event) {
            saveAnswers();
            const targetUrl = event.currentTarget.getAttribute('data-target-url');
            window.location.href = targetUrl;
        }
        document.addEventListener('DOMContentLoaded', () => {
            const sliders = document.querySelectorAll('.satisfaction-slider');
            // MODIFICATION: Use MIN_VALUE and MAX_VALUE constants
            updateProgress();

            const updateSliderFeedback = (slider, value) => {
                const numValue = parseInt(value);
                for (let i = MIN_VALUE; i <= MAX_VALUE; i++) {
                    slider.classList.remove(`thumb-v${i}`);
                }
                slider.classList.add(`thumb-v${numValue}`);
                // Use new MIN_VALUE and MAX_VALUE for percentage calculation
                const percentage = ((numValue - MIN_VALUE) / (MAX_VALUE - MIN_VALUE)) * 100;
                slider.style.setProperty('--emoji-left', `${percentage}%`);
            };

            loadAnswers();

            sliders.forEach(slider => {
                const container = slider.closest('.satisfaction-slider-container');
                const labels = container.querySelectorAll('.scale-labels .label-point');
                updateSliderFeedback(slider, slider.value);

                slider.addEventListener('input', () => {
                    updateSliderFeedback(slider, slider.value);
                    saveAnswers();
                });

                labels.forEach(label => {
                    label.addEventListener('click', () => {
                        const value = label.getAttribute('data-value');
                        slider.value = value;
                        updateSliderFeedback(slider, value);
                        saveAnswers();
                    });
                });
            });

            const backButton = document.querySelector('.back');
            if (backButton) {
                backButton.removeEventListener('click', handleBack);
                backButton.addEventListener('click', handleBack);
            }

            const nextButton = document.querySelector('.next');
            if (nextButton) {
                nextButton.addEventListener('click', handleNext);
            }
        });
        const CURRENT_SQD_PAGE = <?php echo $current_page; ?>;
        const TOTAL_CC_PAGES = <?php echo $total_cc_pages; ?>;
        const TOTAL_SQD_PAGES = <?php echo $total_pages; ?>;
        const TOTAL_STEPS = TOTAL_CC_PAGES + TOTAL_SQD_PAGES + 1;
        function updateProgress() {
            const currentStep = TOTAL_CC_PAGES + CURRENT_SQD_PAGE;
            if (TOTAL_STEPS === 0) {
                return;
            }

            const percentage = (currentStep / TOTAL_STEPS) * 100;

            const progressBar = document.getElementById('surveyProgress');

            if (progressBar) {
                progressBar.style.width = Math.min(100, percentage) + '%';
            }
        }

    </script>
</body>

</html>