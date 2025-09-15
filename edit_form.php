<?php
include 'connect.php';
session_start();

$patient_id = $_GET['id'] ?? null;
$form_id = $_GET['form'] ?? null;
$appointment_id = $_GET['appointment'] ?? null;
$patient_data = [];
$medical_history_data = [];
$appointment_data = [];

if ($patient_id) {
    // Fetch patient personal data from 'users' table
    $stmt_patient = $conn->prepare("SELECT * FROM users WHERE userID = ?");
    $stmt_patient->bind_param("i", $patient_id);
    $stmt_patient->execute();
    $result_patient = $stmt_patient->get_result();
    if ($result_patient->num_rows > 0) {
        $patient_data = $result_patient->fetch_assoc();
    }
    $stmt_patient->close();

    // Fetch medical history data from 'forms' table
    // If form_id is provided, fetch that specific form, otherwise get the latest one
    if ($form_id) {
        $stmt_medical = $conn->prepare("SELECT * FROM forms WHERE formID = ? AND userID = ?");
        $stmt_medical->bind_param("ii", $form_id, $patient_id);
    } else {
        $stmt_medical = $conn->prepare("SELECT * FROM forms WHERE userID = ? ORDER BY created_at DESC LIMIT 1");
        $stmt_medical->bind_param("i", $patient_id);
    }
    $stmt_medical->execute();
    $result_medical = $stmt_medical->get_result();
    if ($result_medical->num_rows > 0) {
        $medical_history_data = $result_medical->fetch_assoc();
    }
    $stmt_medical->close();

    // Fetch appointment data from 'appointments' table
    // If appointment_id is provided, fetch that specific appointment, otherwise get the latest one
    if ($appointment_id) {
        $stmt_appointment = $conn->prepare("SELECT * FROM appointments WHERE appointmentID = ? AND userID = ?");
        $stmt_appointment->bind_param("ii", $appointment_id, $patient_id);
    } else {
        $stmt_appointment = $conn->prepare("SELECT * FROM appointments WHERE userID = ? AND (status = 'pending' OR status = 'approved') ORDER BY appointment_date DESC, appointment_time DESC LIMIT 1");
        $stmt_appointment->bind_param("i", $patient_id);
    }
    $stmt_appointment->execute();
    $result_appointment = $stmt_appointment->get_result();
    if ($result_appointment->num_rows > 0) {
        $appointment_data = $result_appointment->fetch_assoc();
    }
    $stmt_appointment->close();
}

$conn->close();

// Helper function to safely get value from array
function getValue($array, $key, $default = '') {
    return isset($array[$key]) && $array[$key] !== null ? $array[$key] : $default;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient Information</title>
    <link rel="stylesheet" href="editform_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-user-edit"></i> Edit Patient Information</h1>
    </div>
    
    <div class="container">
        <!-- Progress Indicator -->
        <div class="progress-container">
            <div class="progress-steps">
                <div class="step active" id="step1">
                    <div class="step-number">1</div>
                    <div class="step-label">Personal Info</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step" id="step2">
                    <div class="step-number">2</div>
                    <div class="step-label">Medical History</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step" id="step3">
                    <div class="step-number">3</div>
                    <div class="step-label">Schedule</div>
                    <div class="step-connector"></div>
                </div>
                <div class="step" id="step4">
                    <div class="step-number">4</div>
                    <div class="step-label">Confirmation</div>
                </div>
            </div>
        </div>

        <form action="update_patient.php" method="POST" id="editForm">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($patient_id); ?>">
            <input type="hidden" name="appointment_id" value="<?php echo htmlspecialchars($appointment_id); ?>">
            <input type="hidden" name="form_id" value="<?php echo htmlspecialchars($form_id); ?>">
            <input type="hidden" name="selected_date" id="selectedDate" value="<?php echo htmlspecialchars(getValue($appointment_data, 'appointment_date')); ?>">
            <input type="hidden" name="selected_time" id="selectedTime" value="<?php echo htmlspecialchars(getValue($appointment_data, 'appointment_time')); ?>">

            <div class="form-container">
                <!-- Step 1: Personal Information -->
                <div class="form-section" id="section1">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="section-title">Personal Information</div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Full Name <span class="required">*</span></label>
                            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars(getValue($medical_history_data, 'name', getValue($patient_data, 'name'))); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="age">Age <span class="required">*</span></label>
                            <input type="number" name="age" id="age" min="1" max="120" value="<?php echo htmlspecialchars(getValue($medical_history_data, 'age')); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required">*</span></label>
                            <input type="date" name="dob" id="dob" value="<?php echo htmlspecialchars(getValue($medical_history_data, 'dob')); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Gender <span class="required">*</span></label>
                            <div class="radio-group">
                                <div class="radio-option">
                                    <input type="radio" name="gender" value="Male" id="male" <?php echo (getValue($medical_history_data, 'gender') == 'Male') ? 'checked' : ''; ?> required>
                                    <label for="male" class="radio-label">Male</label>
                                </div>
                                <div class="radio-option">
                                    <input type="radio" name="gender" value="Female" id="female" <?php echo (getValue($medical_history_data, 'gender') == 'Female') ? 'checked' : ''; ?> required>
                                    <label for="female" class="radio-label">Female</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">Address <span class="required">*</span></label>
                            <textarea name="address" id="address" required><?php echo htmlspecialchars(getValue($medical_history_data, 'address')); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" name="phone" id="phone" pattern="[0-9]{10,}" title="Please enter a valid phone number" value="<?php echo htmlspecialchars(getValue($medical_history_data, 'phone')); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars(getValue($medical_history_data, 'email', getValue($patient_data, 'email'))); ?>" required>
                        </div>

                        <div class="form-group full-width">
                            <label for="emergency">Emergency Contact <span class="required">*</span></label>
                            <input type="text" name="emergency" id="emergency" value="<?php echo htmlspecialchars(getValue($medical_history_data, 'emergency_contact')); ?>" required>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Medical History -->
                <div class="form-section hidden" id="section2">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <div class="section-title">Medical History</div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="existing_conditions">Do you have any existing medical conditions?</label>
                            <textarea name="existing_conditions" id="existing_conditions" placeholder="Please describe any medical conditions you currently have..."><?php echo htmlspecialchars(getValue($medical_history_data, 'medical_conditions')); ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="medications">Are you currently taking any medications? (Name and dosage)</label>
                            <textarea name="medications" id="medications" placeholder="Please list all medications you are currently taking..."><?php echo htmlspecialchars(getValue($medical_history_data, 'current_medications')); ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="allergies">Do you have any known allergies?</label>
                            <textarea name="allergies" id="allergies" placeholder="Please list any allergies to medications, foods, or other substances..."><?php echo htmlspecialchars(getValue($medical_history_data, 'allergies')); ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="previous_conditions">Previous skin conditions or treatments?</label>
                            <textarea name="previous_conditions" id="previous_conditions" placeholder="Please describe any previous skin conditions or treatments you have had..."><?php echo htmlspecialchars(getValue($medical_history_data, 'skin_history')); ?></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label for="skin_cancer_history">Any history of skin cancer in the family?</label>
                            <textarea name="skin_cancer_history" id="skin_cancer_history" placeholder="Please provide details about any family history of skin cancer..."><?php echo htmlspecialchars(getValue($medical_history_data, 'family_skin_cancer')); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="pregnancy_status">Are you pregnant or breastfeeding?</label>
                            <select name="pregnancy_status" id="pregnancy_status">
                                <option value="">Select</option>
                                <option value="Yes" <?php echo (getValue($medical_history_data, 'pregnancy_status') == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                <option value="No" <?php echo (getValue($medical_history_data, 'pregnancy_status') == 'No') ? 'selected' : ''; ?>>No</option>
                                <option value="Not Applicable" <?php echo (getValue($medical_history_data, 'pregnancy_status') == 'Not Applicable') ? 'selected' : ''; ?>>Not Applicable</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Schedule Appointment -->
                <div class="form-section hidden" id="section3">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="section-title">Select Appointment Date & Time</div>
                    </div>

                    <div class="calendar-container">
                        <div class="calendar-header">
                            <div class="calendar-nav">
                                <button type="button" class="nav-btn" id="prevMonth">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                            </div>
                            <div class="calendar-month" id="currentMonth"></div>
                            <div class="calendar-nav">
                                <button type="button" class="nav-btn" id="nextMonth">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>
                        </div>

                        <div id="calendarGrid" class="calendar-grid">
                            <!-- Calendar will be generated by JavaScript -->
                        </div>

                        <div id="timeSlots" class="time-slots" style="display: none;">
                            <!-- Time slots will be generated by JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Step 4: Confirmation -->
                <div class="form-section hidden" id="section4">
                    <div class="section-header">
                        <div class="section-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="section-title">Confirmation</div>
                    </div>

                    <div class="booking-summary">
                        <div class="summary-title">
                            <i class="fas fa-clipboard-list"></i>
                            Summary of Changes
                        </div>
                        <div class="summary-item">
                            <span>Name:</span>
                            <span id="summaryName"></span>
                        </div>
                        <div class="summary-item">
                            <span>Email:</span>
                            <span id="summaryEmail"></span>
                        </div>
                        <div class="summary-item">
                            <span>Phone:</span>
                            <span id="summaryPhone"></span>
                        </div>
                        <div class="summary-item">
                            <span>Date:</span>
                            <span id="summaryDateDisplay"></span>
                        </div>
                        <div class="summary-item">
                            <span>Time:</span>
                            <span id="summaryTimeDisplay"></span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="form-navigation">
                    <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <div></div>
                    <button type="button" class="btn btn-primary" id="nextBtn">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">
                        <i class="fas fa-check"></i> Update Information
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Multi-step form functionality
        let currentStep = 1;
        const totalSteps = 4;

        // Calendar functionality
        let currentDate = new Date();
        let selectedDate = "<?php echo htmlspecialchars(getValue($appointment_data, 'appointment_date')); ?>";
        let selectedTime = "<?php echo htmlspecialchars(getValue($appointment_data, 'appointment_time')); ?>";

        // Available time slots (in 24-hour format)
        const timeSlots = [
            '09:00:00', '10:00:00', '11:00:00', '13:00:00', '14:00:00', '15:00:00', '16:00:00'
        ];

        document.addEventListener('DOMContentLoaded', function() {
            generateCalendar();
            updateSummary();
            
            // Pre-select date and time if they exist
            if (selectedDate) {
                // Find and select the date in calendar
                setTimeout(() => {
                    const dateElements = document.querySelectorAll('.calendar-day');
                    dateElements.forEach(element => {
                        if (element.getAttribute('data-date') === selectedDate) {
                            element.classList.add('selected');
                            displayTimeSlots(selectedDate);
                        }
                    });
                }, 100);
            }

            document.getElementById('nextBtn').addEventListener('click', nextStep);
            document.getElementById('prevBtn').addEventListener('click', prevStep);
            document.getElementById('prevMonth').addEventListener('click', () => changeMonth(-1));
            document.getElementById('nextMonth').addEventListener('click', () => changeMonth(1));
        });

        function nextStep() {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    // Hide current step
                    document.getElementById(`section${currentStep}`).classList.add('hidden');
                    document.getElementById(`step${currentStep}`).classList.remove('active');

                    // Show next step
                    currentStep++;
                    document.getElementById(`section${currentStep}`).classList.remove('hidden');
                    document.getElementById(`step${currentStep}`).classList.add('active');

                    // Update buttons
                    document.getElementById('prevBtn').style.display = 'block';
                    
                    if (currentStep === totalSteps) {
                        document.getElementById('nextBtn').style.display = 'none';
                        document.getElementById('submitBtn').style.display = 'block';
                        updateSummary();
                    }
                }
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                // Hide current step
                document.getElementById(`section${currentStep}`).classList.add('hidden');
                document.getElementById(`step${currentStep}`).classList.remove('active');

                // Show previous step
                currentStep--;
                document.getElementById(`section${currentStep}`).classList.remove('hidden');
                document.getElementById(`step${currentStep}`).classList.add('active');

                // Update buttons
                if (currentStep === 1) {
                    document.getElementById('prevBtn').style.display = 'none';
                }
                
                document.getElementById('nextBtn').style.display = 'block';
                document.getElementById('submitBtn').style.display = 'none';
            }
        }

        function validateStep(step) {
            const section = document.getElementById(`section${step}`);
            const requiredFields = section.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    isValid = false;
                } else {
                    field.classList.remove('error');
                }
            });

            if (step === 3 && (!selectedDate || !selectedTime)) {
                alert('Please select both date and time for your appointment.');
                isValid = false;
            }

            return isValid;
        }

        function generateCalendar() {
            const calendarGrid = document.getElementById('calendarGrid');
            const currentMonth = document.getElementById('currentMonth');
            
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            
            currentMonth.textContent = new Date(year, month).toLocaleDateString('en-US', { 
                month: 'long', 
                year: 'numeric' 
            });

            // Clear previous calendar
            calendarGrid.innerHTML = '';

            // Add day headers
            const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            dayHeaders.forEach(day => {
                const dayHeader = document.createElement('div');
                dayHeader.className = 'calendar-day-header';
                dayHeader.textContent = day;
                calendarGrid.appendChild(dayHeader);
            });

            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();

            // Add empty cells for days before month starts
            for (let i = 0; i < firstDay; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'calendar-day empty';
                calendarGrid.appendChild(emptyDay);
            }

            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                dayElement.textContent = day;
                
                const currentDateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                dayElement.setAttribute('data-date', currentDateStr);

                // Disable past dates
                const dayDate = new Date(year, month, day);
                if (dayDate < today.setHours(0, 0, 0, 0)) {
                    dayElement.classList.add('disabled');
                } else {
                    dayElement.addEventListener('click', () => selectDate(currentDateStr, dayElement));
                }

                // Mark selected date
                if (selectedDate === currentDateStr) {
                    dayElement.classList.add('selected');
                }

                calendarGrid.appendChild(dayElement);
            }
        }

        function changeMonth(delta) {
            currentDate.setMonth(currentDate.getMonth() + delta);
            generateCalendar();
            // Don't reset selected date when month changes, just hide time slots if date is not in current month
            const selectedDateObj = new Date(selectedDate);
            if (selectedDate && (selectedDateObj.getMonth() !== currentDate.getMonth() || selectedDateObj.getFullYear() !== currentDate.getFullYear())) {
                document.getElementById('timeSlots').style.display = 'none';
            } else if (selectedDate) {
                displayTimeSlots(selectedDate);
            }
        }

        function selectDate(date, element) {
            document.querySelectorAll('.calendar-day.selected').forEach(day => {
                day.classList.remove('selected');
            });
            element.classList.add('selected');
            selectedDate = date;
            document.getElementById('selectedDate').value = selectedDate;
            displayTimeSlots(date);
        }

        function displayTimeSlots(date) {
            const timeSlotsContainer = document.getElementById('timeSlots');
            timeSlotsContainer.innerHTML = '';
            timeSlotsContainer.style.display = 'grid';

            timeSlots.forEach(time => {
                const timeElement = document.createElement('div');
                timeElement.className = 'time-slot';
                timeElement.textContent = formatTime(time);
                timeElement.setAttribute('data-time', time);
                timeElement.addEventListener('click', () => selectTime(time, timeElement));
                timeSlotsContainer.appendChild(timeElement);
            });

            // Pre-select the time if it matches the selected time
            if (selectedTime) {
                const preSelectedTimeElement = timeSlotsContainer.querySelector(`.time-slot[data-time="${selectedTime}"]`);
                if (preSelectedTimeElement) {
                    preSelectedTimeElement.classList.add("selected");
                }
            }
        }

        function selectTime(time, element) {
            document.querySelectorAll('.time-slot.selected').forEach(slot => {
                slot.classList.remove('selected');
            });
            element.classList.add('selected');
            selectedTime = time;
            document.getElementById('selectedTime').value = selectedTime;
        }

        function formatTime(time24) {
            const [hours, minutes, seconds] = time24.split(':');
            const date = new Date();
            date.setHours(hours, minutes, seconds);
            return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function updateSummary() {
            document.getElementById('summaryName').textContent = document.getElementById('name').value;
            document.getElementById('summaryEmail').textContent = document.getElementById('email').value;
            document.getElementById('summaryPhone').textContent = document.getElementById('phone').value;
            document.getElementById('summaryDateDisplay').textContent = selectedDate ? new Date(selectedDate).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'Not selected';
            document.getElementById('summaryTimeDisplay').textContent = selectedTime ? formatTime(selectedTime) : 'Not selected';
        }
    </script>
</body>
</html>