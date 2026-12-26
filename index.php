<?php
// Shamshad - CampusConnect 3-Step Student Registration Wizard
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusConnect — Semester Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <div class="wrapper">
        <header class="site-head">
            <div class="logo">CC</div>
            <div>
                <h1>CampusConnect Portal</h1>
                <p>Guided 3-Step Student Registration &bull; By Shamshad</p>
            </div>
        </header>

        <div class="wizard-card">
            <div class="progress-track">
                <div class="progress-fill" id="progressFill"></div>
            </div>

            <div class="steps-nav">
                <div class="step-item active" data-step="0"><span>1</span>Personal</div>
                <div class="step-item" data-step="1"><span>2</span>Contact</div>
                <div class="step-item" data-step="2"><span>3</span>Academic</div>
            </div>

            <form action="process.php" method="POST" id="wizardForm" novalidate>
                <!-- Step 1: Personal -->
                <div class="step-panel active" data-step="0">
                    <h2>Personal Details</h2>
                    <p class="desc">Let's start with your basic identity information.</p>

                    <label for="name">Student Full Name *</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>

                    <label for="usn">University Seat Number (USN) *</label>
                    <input type="text" id="usn" name="usn" placeholder="e.g. 1MS23CS052" maxlength="12" required>

                    <div class="grid-2">
                        <div>
                            <label for="dob">Date of Birth *</label>
                            <input type="date" id="dob" name="dob" required>
                            <span class="age-pill" id="ageDisplay">Age: —</span>
                        </div>
                        <div>
                            <label>Gender *</label>
                            <div class="radio-row">
                                <label class="radio-box"><input type="radio" name="gender" value="Male" required> Male</label>
                                <label class="radio-box"><input type="radio" name="gender" value="Female"> Female</label>
                                <label class="radio-box"><input type="radio" name="gender" value="Other"> Other</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Contact -->
                <div class="step-panel" data-step="1">
                    <h2>Contact Information</h2>
                    <p class="desc">Where should the college send registration updates?</p>

                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="name@example.com" required>

                    <label for="mobile">Mobile Number (10 digits) *</label>
                    <input type="tel" id="mobile" name="mobile" placeholder="9876543210" maxlength="10" required>

                    <label for="address">Permanent Address *</label>
                    <textarea id="address" name="address" rows="3" placeholder="Door No, Area, City, PIN" required></textarea>
                </div>

                <!-- Step 3: Academic -->
                <div class="step-panel" data-step="2">
                    <h2>Academic Details</h2>
                    <p class="desc">Confirm your branch, current semester, and quota.</p>

                    <div class="grid-2">
                        <div>
                            <label for="course">Course / Branch *</label>
                            <select id="course" name="course" required>
                                <option value="">Select Course</option>
                                <option value="CSE">CSE</option>
                                <option value="AIML">AIML</option>
                                <option value="ECE">ECE</option>
                                <option value="ISE">ISE</option>
                                <option value="ME">Mechanical</option>
                            </select>
                        </div>
                        <div>
                            <label for="semester">Semester *</label>
                            <select id="semester" name="semester" required>
                                <option value="">Select Semester</option>
                                <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <?php $suf = $i === 1 ? 'st' : ($i === 2 ? 'nd' : ($i === 3 ? 'rd' : 'th')); ?>
                                    <option value="<?= $i . $suf ?>"><?= $i . $suf ?> Semester</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <label for="quota">Admission Quota *</label>
                    <select id="quota" name="quota" required>
                        <option value="">Select Quota</option>
                        <option value="Government (CET)">Government (CET)</option>
                        <option value="COMEDK">COMEDK</option>
                        <option value="Management">Management</option>
                        <option value="Lateral Entry">Lateral Entry</option>
                    </select>

                    <div class="note-box">
                        Clicking <strong>Complete Registration</strong> displays your formatted academic summary sheet ready for printing.
                    </div>
                </div>

                <p class="step-error" id="stepError"></p>

                <div class="wizard-actions">
                    <button type="button" class="btn-outline" id="prevBtn" disabled>&larr; Back</button>
                    <div class="right-btns">
                        <button type="reset" class="btn-link" id="resetBtn">Reset</button>
                        <button type="button" class="btn-teal" id="nextBtn">Next Step &rarr;</button>
                        <button type="submit" class="btn-teal" id="submitBtn" style="display:none;">Complete Registration</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
