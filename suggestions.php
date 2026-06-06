<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Suggestions Form - ValSyntrix</title>
  <link rel="stylesheet" href="suggestions-styles.css" />
</head>

<body>
  <div class="header">
    <img src="assets/VAL_LOGO.png" width="100" height="100" />
    <div class="header-text">
      <span class="small-text">CITY GOVERNMENT OF VALENZUELA</span>
      <span class="title">ValSyntrix</span>
      <span class="subtitle">HELP US TO SERVE YOU BETTER!</span>
    </div>
  </div>
  <form class="form-container" action="process_suggestion.php" method="POST" onsubmit="return validateSuggestion()">
    <label for="suggestions">
      <span class="label-red">Suggestions </span><span class="label-purple">on how we can further improve our services
        (Optional):</span>
    </label>
    <textarea id="suggestions" name="user_suggestion" placeholder="Enter your suggestions here..."></textarea>

    <label for="email" style="margin-top: 30px;">
      <span class="label-red">Email Address </span><span class="label-purple">(Optional):</span>
    </label>
    <input type="email" id="email" name="user_email" placeholder="your.email@example.com" />
    <div class="progress-container">
      <h2>Survey Progress</h2>
      <div class="progress-bar">
        <div class="progress" id="surveyProgress" style="width: 100%;"></div>
      </div>
    </div>
    <div class="buttons">
      <button type="button" onclick="goBack()">BACK</button>
      <button type="submit">SUBMIT</button>
    </div>
  </form>

  <script>
    function saveSuggestions() {
      const suggestionsData = {
        suggestions: document.getElementById('suggestions').value,
        email: document.getElementById('email').value
      };
      localStorage.setItem('valsyntrix_suggestions', JSON.stringify(suggestionsData));
    }

    function loadSuggestions() {
      const saved = localStorage.getItem('valsyntrix_suggestions');
      if (saved) {
        const suggestionsData = JSON.parse(saved);
        document.getElementById('suggestions').value = suggestionsData.suggestions || '';
        document.getElementById('email').value = suggestionsData.email || '';
      }
    }

    function goBack() {
      saveSuggestions();
      window.history.back();
    }

    function validateSuggestion() {
      saveSuggestions();
      return true;
    }

    document.getElementById('suggestions').addEventListener('input', saveSuggestions);
    document.getElementById('email').addEventListener('input', saveSuggestions);
    window.addEventListener('load', loadSuggestions);
  </script>
</body>

</html>