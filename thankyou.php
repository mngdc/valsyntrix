<?php
session_start();

$control_id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : 'N/A';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Thank You - ValSyntrix</title>
  <link rel="stylesheet" href="thankyou-styles.css" />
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

  <div class="thank-you-container">
    <h1>THANK <span>YOU!</span></h1>
    <h2><?php echo htmlspecialchars($control_id); ?></h2>

    <button class="btn" onclick="goToMainPage()">
      BACK TO MAIN PAGE
    </button>
    <script>
    const CONTROL_ID = '<?php echo $control_id; ?>'; 

    function goToMainPage() {
        localStorage.removeItem('valsyntrix_user_info');
        localStorage.removeItem('valsyntrix_suggestions');

        if (CONTROL_ID !== 'N/A') {
            localStorage.removeItem('valsyntrix_cc_answers_' + CONTROL_ID);
            localStorage.removeItem('valsyntrix_sqd_answers_' + CONTROL_ID);
            console.log("Cleared all survey data for control:", CONTROL_ID);
        }
        
        window.location.href = 'index.html';
    }

    setTimeout(function () {
        goToMainPage();
    }, 7000);

</script>
  </div>
</body>

</html>