<?php
session_start();

// Generate a FRESH preview control number for THIS page visit
// Query the database to get the NEXT expected ID
include 'db_connect.php';

$result = $conn->query("SELECT MAX(user_id) as max_id FROM tbl_user");
$row = $result->fetch_assoc();
$next_id = ($row['max_id'] ? $row['max_id'] + 1 : 1);
$preview_control_id = 'VAL-' . date('Y') . '-' . str_pad($next_id, 6, '0', STR_PAD_LEFT);
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ValSyntrix Client Satisfaction Form</title>
    <link rel="stylesheet" href="user-styles.css" />
</head>

<body>
    <div id="consentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <img src="assets/VAL_LOGO.png" alt="City Government of Valenzuela Logo" class="modal-logo" />
                <div class="modal-text-container">
                    <p class="modal-top-line">CITY GOVERNMENT OF VALENZUELA</p>
                    <h1 class="modal-valsyntrix">ValSyntrix</h1>
                    <p class="modal-bottom-line">HELP US TO SERVE YOU BETTER!</p>
                </div>
            </div>
            <h2 class="modal-title">DATA PRIVACY CONSENT FORM</h2>
            <p>
                By proceeding, you agree to the collection and processing of your personal information through
                <strong>ValSyntrix</strong> for customer experience management and compliance with <strong>ARTA</strong>
                standards. Your data will only be used for analytics, reporting, and service improvement, and will not
                be shared with unauthorized third parties. You have the right to access, correct, or withdraw your data
                at any time, in accordance with the <strong>Data Privacy Act of 2012.</strong>
            </p>
            <div class="modal-buttons">
                <button class="btn-back" id="backBtn" onclick="window.location.href='index.html'">DECLINE</button>
                <button class="btn-proceed" id="proceedBtn">ACCEPT</button>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="left-panel">
            <div class="header">
                <img src="assets/VAL_LOGO.png" style="width: 100px; height: auto; position: relative;" />
                <div class="system-info">
                    <p class="city-government">CITY GOVERNMENT OF VALENZUELA</p>
                    <h1>ValSyntrix</h1>
                    <p class="help-text">HELP US TO SERVE YOU BETTER!</p>
                </div>
            </div>
            <p class="description">
                This Client Satisfaction Measurement (CSM) tracks the customer experience of government offices. Your
                feedback on your <strong>recently concluded transaction</strong> will help this office provide a better
                service.
            </p>
            <div class="information-box">
                <p>
                    Personal information shared will be kept confidential and you always have the option to not answer
                    the form.
                </p>
            </div>
        </div>
        <div class="right-panel">
            <div class="control-no">
                <label for="controlNo" class="label-control-no">CONTROL NO. </label>
                <!-- Display the FRESH preview control number (not from session) -->
                <input readonly value="<?php echo htmlspecialchars($preview_control_id); ?>" id="controlNo"
                    name="user_controlNo" />
            </div>
            <form action="save_user.php" method="post" onsubmit="return validateAndSubmit()">
                <div class="field">
                    <label for="clientType" class="label-red">CLIENT TYPE:</label>
                    <select id="clientType" name="user_type" required>
                        <option value="" disabled selected>Select</option>
                        <option value="citizen">Citizen</option>
                        <option value="business">Business</option>
                        <option value="government">Government (Employees or another agencies)</option>
                    </select>
                </div>
                <div class="field-row">
                    <div class="field small">
                        <label for="date" class="label-red">DATE:</label>
                        <input type="date" id="date" name="user_date" required />
                    </div>
                    <div class="field small">
                        <label for="age" class="label-red">AGE:</label>
                        <input type="number" id="age" name="user_age" min="18" required />
                    </div>
                </div>
                <div class="field-row sex-row">
                    <label class="label-red">SEX:</label>
                    <div class="sex-option">
                        <input type="radio" id="male" name="user_sex" value="1" required />
                        <label for="male" class="bold">MALE</label>
                    </div>
                    <div class="sex-option">
                        <input type="radio" id="female" name="user_sex" value="0" required />
                        <label for="female" class="bold">FEMALE</label>
                    </div>
                </div>
                <div class="field">
                    <label for="region" class="label-red">REGION OF RESIDENCE:</label>
                    <select id="region" name="user_residency" required>
                        <option value="" disabled selected>Select region</option>
                        <option value="Arkong Bato">Arkong Bato</option>
                        <option value="Bagbaguin">Bagbaguin</option>
                        <option value="Balangkas">Balangkas</option>
                        <option value="Bignay">Bignay</option>
                        <option value="Bisig">Bisig</option>
                        <option value="Canumay East">Canumay East</option>
                        <option value="Canumay West">Canumay West</option>
                        <option value="Coloong">Coloong</option>
                        <option value="Dalandanan">Dalandanan</option>
                        <option value="Gen. T. de Leon">Gen. T. de Leon</option>
                        <option value="Isla">Isla</option>
                        <option value="Karuhatan">Karuhatan</option>
                        <option value="Lawang Bato">Lawang Bato</option>
                        <option value="Lingunan">Lingunan</option>
                        <option value="Malanday">Malanday</option>
                        <option value="Malinta">Malinta</option>
                        <option value="Palasan">Palasan</option>
                        <option value="Parada">Parada</option>
                        <option value="Pariancillo Villa">Pariancillo Villa</option>
                        <option value="Paso de Blas">Paso de Blas</option>
                        <option value="Pasolo">Pasolo</option>
                        <option value="Pulo">Pulo</option>
                        <option value="Punturin">Punturin</option>
                        <option value="Rincon">Rincon</option>
                        <option value="Tagalag">Tagalag</option>
                        <option value="Ugong">Ugong</option>
                        <option value="Veinte Reales">Veinte Reales</option>
                        <option value="Wawang">Wawang Pulo</option>
                    </select>
                </div>
                <div class="field">
                    <label for="service" class="label-red">SERVICE AVAILED:</label>
                    <select id="service" name="user_serviceAvail" required>
                        <option value="" disabled selected></option>
                        <option value="Business Permit">Business Permit</option>
                        <option value="Building Permit">Building Permit</option>
                        <option value="Community Tax Certificate (Cedula)">Community Tax Certificate (Cedula)</option>
                        <option value="Civil Registry Services">Civil Registry Services</option>
                        <option value="Health Services">Health Services</option>
                        <option value="Social Services">Social Services</option>
                        <option value="other">Other</option>
                    </select>
                    <textarea id="otherServiceText" rows="2"
                        style="display: none; margin-top: 10px; resize: none;"></textarea>
                </div>
                <button type="submit" class="next-btn">NEXT</button>
            </form>
        </div>
    </div>

    <script>
        var modal = document.getElementById("consentModal");
        var proceedBtn = document.getElementById("proceedBtn");

        window.onload = function () {
            modal.style.display = "block";
            var today = new Date().toISOString().split('T')[0];
            document.getElementById('date').value = today;
            document.getElementById('age').value = 18;

            // Only load saved data if user navigated back (not a fresh start)
            if (performance.navigation.type === 2 || document.referrer.includes('cc.php') || document.referrer.includes('ccwantutri')) {
                loadUserInfo();
            }
        }

        proceedBtn.onclick = function () {
            modal.style.display = "none";
        }

        document.getElementById('service').addEventListener('change', function () {
            var otherTextarea = document.getElementById('otherServiceText');
            if (this.value === 'other') {
                otherTextarea.style.display = 'block';
            } else {
                otherTextarea.style.display = 'none';
                otherTextarea.value = '';
            }
            saveUserInfo();
        });

        // Ensure all input changes are saved to local storage
        document.getElementById('otherServiceText').addEventListener('input', saveUserInfo);
        document.getElementById('controlNo').addEventListener('input', saveUserInfo);
        document.getElementById('clientType').addEventListener('change', saveUserInfo);
        document.getElementById('date').addEventListener('input', saveUserInfo);
        document.getElementById('age').addEventListener('input', saveUserInfo);
        document.querySelectorAll('input[name="user_sex"]').forEach(radio => {
            radio.addEventListener('change', saveUserInfo);
        });
        document.getElementById('region').addEventListener('change', saveUserInfo);

        function saveUserInfo() {
            const userInfo = {
                controlNo: document.getElementById('controlNo').value,
                clientType: document.getElementById('clientType').value,
                date: document.getElementById('date').value,
                age: document.getElementById('age').value,
                sex: document.querySelector('input[name="user_sex"]:checked')?.value || null,
                region: document.getElementById('region').value,
                service: document.getElementById('service').value,
                otherServiceText: document.getElementById('otherServiceText').value
            };
            localStorage.setItem('valsyntrix_user_info', JSON.stringify(userInfo));
        }

        function loadUserInfo() {
            const saved = localStorage.getItem('valsyntrix_user_info');
            if (saved) {
                const userInfo = JSON.parse(saved);
                document.getElementById('controlNo').value = userInfo.controlNo || '';
                document.getElementById('clientType').value = userInfo.clientType || '';
                document.getElementById('date').value = userInfo.date || '';
                document.getElementById('age').value = userInfo.age || '';
                if (userInfo.sex) {
                    // Note: Use the number value (1 or 0) for checking
                    document.querySelector(`input[name="user_sex"][value="${userInfo.sex}"]`).checked = true;
                }
                document.getElementById('region').value = userInfo.region || 'NCR';
                document.getElementById('service').value = userInfo.service || '';
                document.getElementById('otherServiceText').value = userInfo.otherServiceText || '';
                if (userInfo.service === 'other') {
                    document.getElementById('otherServiceText').style.display = 'block';
                }
            }
        }

        function validateAndSubmit() {
            let isValid = true;
            let missing = [];

            if (!document.getElementById('clientType').value) { missing.push('Client Type'); isValid = false; }
            if (!document.getElementById('date').value) { missing.push('Date'); isValid = false; }
            if (!document.getElementById('age').value || parseInt(document.getElementById('age').value) < 18) { missing.push('Age (must be 18 or above)'); isValid = false; }
            if (!document.querySelector('input[name="user_sex"]:checked')) { missing.push('Sex'); isValid = false; }
            if (!document.getElementById('region').value) { missing.push('Region of Residence'); isValid = false; }
            if (!document.getElementById('service').value) { missing.push('Service Availed'); isValid = false; }

            const serviceSelect = document.getElementById('service');
            const otherTextarea = document.getElementById('otherServiceText');

            if (serviceSelect.value === 'other') {
                const customText = otherTextarea.value.trim();
                if (!customText) {
                    missing.push('Other Service description');
                    isValid = false;
                } else {
                    const tempOption = document.createElement('option');
                    tempOption.value = customText;
                    tempOption.textContent = customText;
                    tempOption.selected = true;
                    serviceSelect.appendChild(tempOption);
                }
            }

            if (!isValid) {
                alert('Please fill in the following required fields:\n' + missing.join('\n'));
                return false; 
            }
            return true;
        }

    </script>

</body>

</html>