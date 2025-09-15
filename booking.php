<?php
include 'connect.php';
session_start();

if (!isset($_SESSION['UserID'])) {
  // User is not logged in — redirect to login page
  header("Location: login.php");
  exit;
}

$userID = $_SESSION['UserID'];

$serviceID = isset($_GET['serviceID']) ? intval($_GET['serviceID']) : 0;
if ($serviceID <= 0) {
  echo "Invalid service ID.";
  exit;
}

$sql = "SELECT title, price FROM services WHERE serviceID = $serviceID";
$result = $conn->query($sql);
if (!$result || $result->num_rows === 0) {
  echo "Service not found.";
  exit;
}
$service = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Consultation | JSkin Aesthetic Clinic</title>
  <link rel="stylesheet" href="booking_style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

</head>
<body>
  <div class="header">
    <h1><i class="fas fa-calendar-check"></i> Book Your Appointment</h1>
    <div class="service-info">
      <h2><?php echo htmlspecialchars($service['title']); ?></h2>
      <div class="service-price">₱<?php echo number_format($service['price'], 2); ?></div>
    </div>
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

    <form action="submit_booking.php" method="POST" id="bookingForm">
      <input type="hidden" name="serviceID" value="<?php echo $serviceID; ?>">
      <input type="hidden" name="appointment_date" id="selectedDate">
      <input type="hidden" name="appointment_time" id="selectedTime">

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
              <input type="text" name="name" id="name" required>
            </div>

            <div class="form-group">
              <label for="age">Age <span class="required">*</span></label>
              <input type="number" name="age" id="age" min="1" max="120" required>
            </div>

            <div class="form-group">
              <label for="dob">Date of Birth <span class="required">*</span></label>
              <input type="date" name="dob" id="dob" required>
            </div>

            <div class="form-group">
              <label>Gender <span class="required">*</span></label>
              <div class="radio-group">
                <div class="radio-option">
                  <input type="radio" name="gender" value="Male" id="male" required>
                  <label for="male" class="radio-label">Male</label>
                </div>
                <div class="radio-option">
                  <input type="radio" name="gender" value="Female" id="female" required>
                  <label for="female" class="radio-label">Female</label>
                </div>
              </div>
            </div>

            <div class="form-group full-width">
              <label for="address">Address <span class="required">*</span></label>
              <textarea name="address" id="address" required></textarea>
            </div>

            <div class="form-group">
              <label for="phone">Phone Number <span class="required">*</span></label>
              <input type="tel" name="phone" id="phone" pattern="[0-9]{10,}" title="Please enter a valid phone number" required>
            </div>

            <div class="form-group">
              <label for="email">Email Address <span class="required">*</span></label>
              <input type="email" name="email" id="email" required>
            </div>

            <div class="form-group full-width">
              <label for="emergency">Emergency Contact <span class="required">*</span></label>
              <input type="text" name="emergency" id="emergency" required>
            </div>
          </div>
        </div>

        <!-- Step 2: Medical History -->
        <div class="form-section" id="section2">
          <div class="section-header">
            <div class="section-icon">
              <i class="fas fa-heartbeat"></i>
            </div>
            <div class="section-title">Medical History</div>
          </div>

          <div class="form-grid">
            <div class="form-group full-width">
              <label for="existing_conditions">Do you have any existing medical conditions?</label>
              <textarea name="existing_conditions" id="existing_conditions" placeholder="Please describe any medical conditions you currently have..."></textarea>
            </div>

            <div class="form-group full-width">
              <label for="medications">Are you currently taking any medications? (Name and dosage)</label>
              <textarea name="medications" id="medications" placeholder="Please list all medications you are currently taking..."></textarea>
            </div>

            <div class="form-group full-width">
              <label for="allergies">Do you have any known allergies?</label>
              <textarea name="allergies" id="allergies" placeholder="Please list any allergies to medications, foods, or other substances..."></textarea>
            </div>

            <div class="form-group full-width">
              <label for="previous_conditions">Previous skin conditions or treatments?</label>
              <textarea name="previous_conditions" id="previous_conditions" placeholder="Please describe any previous skin conditions or treatments you have had..."></textarea>
            </div>

            <div class="form-group full-width">
              <label for="skin_cancer_history">Any history of skin cancer in the family?</label>
              <textarea name="skin_cancer_history" id="skin_cancer_history" placeholder="Please provide details about any family history of skin cancer..."></textarea>
            </div>

            <div class="form-group">
              <label for="pregnancy_status">Are you pregnant or breastfeeding?</label>
              <select name="pregnancy_status" id="pregnancy_status">
                <option value="">Select</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
                <option value="Not Applicable">Not Applicable</option>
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
            <div class="section-title">Booking Confirmation</div>
          </div>

          <div class="booking-summary">
            <div class="summary-title">
              <i class="fas fa-clipboard-list"></i>
              Booking Summary
            </div>
            <div class="summary-item">
              <span>Service:</span>
              <span><?php echo htmlspecialchars($service['title']); ?></span>
            </div>
            <div class="summary-item">
              <span>Date:</span>
              <span id="summaryDate">-</span>
            </div>
            <div class="summary-item">
              <span>Time:</span>
              <span id="summaryTime">-</span>
            </div>
            <div class="summary-item">
              <span>Total Amount:</span>
              <span>₱<?php echo number_format($service['price'], 2); ?></span>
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
            <i class="fas fa-check"></i> Confirm Booking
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
    let selectedDate = null;
    let selectedTime = null;

    // Available time slots
    const timeSlots = [
      '09:00 AM', '10:00 AM', '11:00 AM', 
      '01:00 PM', '02:00 PM', '03:00 PM', '04:00 PM'
    ];

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
      updateStepDisplay();
      generateCalendar();
      
      // Event listeners
      document.getElementById('nextBtn').addEventListener('click', nextStep);
      document.getElementById('prevBtn').addEventListener('click', prevStep);
      document.getElementById('prevMonth').addEventListener('click', () => changeMonth(-1));
      document.getElementById('nextMonth').addEventListener('click', () => changeMonth(1));
    });

    function updateStepDisplay() {
      // Update progress steps
      for (let i = 1; i <= totalSteps; i++) {
        const step = document.getElementById(`step${i}`);
        const section = document.getElementById(`section${i}`);
        
        if (i < currentStep) {
          step.classList.add('completed');
          step.classList.remove('active');
        } else if (i === currentStep) {
          step.classList.add('active');
          step.classList.remove('completed');
        } else {
          step.classList.remove('active', 'completed');
        }
        
        if (i === currentStep) {
          section.classList.remove('hidden');
          section.classList.add('fade-in');
        } else {
          section.classList.add('hidden');
          section.classList.remove('fade-in');
        }
      }

      // Update navigation buttons
      const prevBtn = document.getElementById('prevBtn');
      const nextBtn = document.getElementById('nextBtn');
      const submitBtn = document.getElementById('submitBtn');

      prevBtn.style.display = currentStep > 1 ? 'inline-flex' : 'none';
      
      if (currentStep === totalSteps) {
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'inline-flex';
      } else {
        nextBtn.style.display = 'inline-flex';
        submitBtn.style.display = 'none';
      }
    }

    function nextStep() {
      if (validateCurrentStep()) {
        if (currentStep < totalSteps) {
          currentStep++;
          updateStepDisplay();
        }
      }
    }

    function prevStep() {
      if (currentStep > 1) {
        currentStep--;
        updateStepDisplay();
      }
    }

    function validateCurrentStep() {
      const currentSection = document.getElementById(`section${currentStep}`);
      const requiredFields = currentSection.querySelectorAll('[required]');
      
      for (let field of requiredFields) {
        if (!field.value.trim()) {
          field.focus();
          field.style.borderColor = '#dc3545';
          setTimeout(() => {
            field.style.borderColor = '#e9ecef';
          }, 3000);
          return false;
        }
      }

      // Special validation for step 3 (calendar)
      if (currentStep === 3) {
        if (!selectedDate || !selectedTime) {
          alert('Please select both date and time for your appointment.');
          return false;
        }
      }

      return true;
    }

    function generateCalendar() {
      const grid = document.getElementById('calendarGrid');
      const monthDisplay = document.getElementById('currentMonth');
      
      // Clear previous calendar
      grid.innerHTML = '';
      
      // Set month display
      const monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
      ];
      monthDisplay.textContent = `${monthNames[currentDate.getMonth()]} ${currentDate.getFullYear()}`;
      
      // Add day headers
      const dayHeaders = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
      dayHeaders.forEach(day => {
        const header = document.createElement('div');
        header.className = 'calendar-day-header';
        header.textContent = day;
        grid.appendChild(header);
      });
      
      // Get first day of month and number of days
      const firstDay = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
      const lastDay = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 0);
      const today = new Date();
      
      // Add empty cells for days before month starts
      for (let i = 0; i < firstDay.getDay(); i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'calendar-day';
        grid.appendChild(emptyDay);
      }
      
      // Add days of the month
      for (let day = 1; day <= lastDay.getDate(); day++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day';
        dayElement.textContent = day;
        
        const dayDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
        
        // Check if day is available (not past and not Sunday)
        if (dayDate >= today && dayDate.getDay() !== 0) {
          dayElement.classList.add('available');
          dayElement.addEventListener('click', () => selectDate(dayDate, dayElement));
        } else {
          dayElement.classList.add('disabled');
        }
        
        grid.appendChild(dayElement);
      }
    }

    function selectDate(date, element) {
      // Remove previous selection
      document.querySelectorAll('.calendar-day.selected').forEach(day => {
        day.classList.remove('selected');
      });
      
      // Select new date
      element.classList.add('selected');
      selectedDate = date;
      document.getElementById("selectedDate").value = date.toLocaleDateString("en-CA");
      
      // Show time slots
      displayTimeSlots();
    }

    function changeMonth(delta) {
      currentDate.setMonth(currentDate.getMonth() + delta);
      generateCalendar();
      // Hide time slots when month changes
      document.getElementById('timeSlots').style.display = 'none';
      selectedDate = null; // Reset selected date
      selectedTime = null; // Reset selected time
    }

    function displayTimeSlots() {
      const timeSlotsContainer = document.getElementById('timeSlots');
      timeSlotsContainer.innerHTML = ''; // Clear previous time slots
      timeSlotsContainer.style.display = 'grid'; // Show the container

      timeSlots.forEach(slot => {
        const timeSlotElement = document.createElement('div');
        timeSlotElement.className = 'time-slot';
        timeSlotElement.textContent = slot;
        timeSlotElement.addEventListener('click', () => selectTime(slot, timeSlotElement));
        timeSlotsContainer.appendChild(timeSlotElement);
      });
    }

    function selectTime(time, element) {
      // Remove previous selection
      document.querySelectorAll('.time-slot.selected').forEach(slot => {
        slot.classList.remove('selected');
      });

      // Select new time
      element.classList.add('selected');
      selectedTime = time;
      document.getElementById('selectedTime').value = time;
    }

    // Update summary for confirmation step
    function updateSummary() {
      document.getElementById('summaryDate').textContent = selectedDate ? selectedDate.toDateString() : '-';
      document.getElementById('summaryTime').textContent = selectedTime || '-';
    }

    // Override nextStep for step 3 to update summary
    const originalNextStep = nextStep;
    nextStep = function() {
      if (currentStep === 3) {
        if (validateCurrentStep()) {
          updateSummary();
          originalNextStep();
        }
      } else {
        originalNextStep();
      }
    };
  </script>
</body>
</html>