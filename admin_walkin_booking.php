<?php
session_start();
include 'connect.php';

// Fetch available services
$services_sql = "SELECT serviceID, title, price FROM services ORDER BY title";
$services_result = $conn->query($services_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Walk-in Patient | JSkin Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="walkin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="admin.php">Users</a>
                <a href="admin_appoinment.php">Appointments</a>
                <a href="admin_viewservices.php">Services</a>
                <a href="admin_walkin.php" class="active">Walk-in</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <div class="content">
            <div class="booking-container">
                <div class="booking-header">
                    <h1><i class="fas fa-user-plus"></i> Add Walk-in Patient</h1>
                    <p>Complete the 6-step process to register a new walk-in patient</p>
                </div>

                <!-- Progress Indicator -->
                <div class="progress-container">
                    <div class="progress-steps">
                        <div class="progress-line"></div>
                        <div class="progress-line-active" id="progressLine"></div>
                        
                        <div class="step active" id="step1">
                            <div class="step-number">1</div>
                            <div class="step-label">Select Service</div>
                        </div>
                        <div class="step" id="step2">
                            <div class="step-number">2</div>
                            <div class="step-label">Personal Info</div>
                        </div>
                        <div class="step" id="step3">
                            <div class="step-number">3</div>
                            <div class="step-label">Medical History</div>
                        </div>
                        <div class="step" id="step4">
                            <div class="step-number">4</div>
                            <div class="step-label">Date & Time</div>
                        </div>
                        <div class="step" id="step5">
                            <div class="step-number">5</div>
                            <div class="step-label">Confirmation</div>
                        </div>
                        <div class="step" id="step6">
                            <div class="step-number">6</div>
                            <div class="step-label">Complete</div>
                        </div>
                    </div>
                </div>

                <form action="submit_walkin_booking_steps.php" method="POST" id="bookingForm">
                    <!-- Step 1: Select Service -->
                    <div class="form-section" id="section1">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-stethoscope"></i>
                            </div>
                            <div class="section-title">Select Service</div>
                        </div>

                        <div class="service-grid">
                            <?php if ($services_result->num_rows > 0): ?>
                                <?php while ($service = $services_result->fetch_assoc()): ?>
                                    <div class="service-card" data-service-id="<?php echo $service['serviceID']; ?>" data-service-title="<?php echo htmlspecialchars($service['title']); ?>" data-service-price="<?php echo $service['price']; ?>">
                                        <div class="service-title"><?php echo htmlspecialchars($service['title']); ?></div>
                                        <div class="service-price">₱<?php echo number_format($service['price'], 2); ?></div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>No services available.</p>
                            <?php endif; ?>
                        </div>
                        <input type="hidden" name="serviceID" id="selectedServiceID">
                    </div>

                    <!-- Step 2: Personal Information -->
                    <div class="form-section hidden" id="section2">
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
                                        <label for="male">Male</label>
                                    </div>
                                    <div class="radio-option">
                                        <input type="radio" name="gender" value="Female" id="female" required>
                                        <label for="female">Female</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group full-width">
                                <label for="address">Address <span class="required">*</span></label>
                                <textarea name="address" id="address" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number <span class="required">*</span></label>
                                <input type="tel" name="phone" id="phone" required>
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

                    <!-- Step 3: Medical History -->
                    <div class="form-section hidden" id="section3">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div class="section-title">Medical History</div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="existing_conditions">Existing Medical Conditions</label>
                                <textarea name="existing_conditions" id="existing_conditions" placeholder="Please describe any medical conditions you currently have..."></textarea>
                            </div>

                            <div class="form-group full-width">
                                <label for="medications">Current Medications</label>
                                <textarea name="medications" id="medications" placeholder="Please list all medications you are currently taking..."></textarea>
                            </div>

                            <div class="form-group full-width">
                                <label for="allergies">Known Allergies</label>
                                <textarea name="allergies" id="allergies" placeholder="Please list any allergies to medications, foods, or other substances..."></textarea>
                            </div>

                            <div class="form-group full-width">
                                <label for="previous_conditions">Previous Skin Conditions</label>
                                <textarea name="previous_conditions" id="previous_conditions" placeholder="Please describe any previous skin conditions or treatments..."></textarea>
                            </div>

                            <div class="form-group full-width">
                                <label for="skin_cancer_history">Family History of Skin Cancer</label>
                                <textarea name="skin_cancer_history" id="skin_cancer_history" placeholder="Please provide details about any family history of skin cancer..."></textarea>
                            </div>

                            <div class="form-group">
                                <label for="pregnancy_status">Pregnancy/Breastfeeding Status</label>
                                <select name="pregnancy_status" id="pregnancy_status">
                                    <option value="">Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                    <option value="Not Applicable">Not Applicable</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Date & Time -->
                    <div class="form-section hidden" id="section4">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="section-title">Select Date & Time</div>
                        </div>

                        <div class="calendar-container">
                            <div class="calendar-header">
                                <button type="button" class="nav-btn" id="prevMonth">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <div class="calendar-month" id="currentMonth"></div>
                                <button type="button" class="nav-btn" id="nextMonth">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </div>

                            <div id="calendarGrid" class="calendar-grid">
                                <!-- Calendar will be generated by JavaScript -->
                            </div>

                            <div id="timeSlots" class="time-slots" style="display: none;">
                                <!-- Time slots will be generated by JavaScript -->
                            </div>
                        </div>

                        <input type="hidden" name="appointment_date" id="selectedDate">
                        <input type="hidden" name="appointment_time" id="selectedTime">
                    </div>

                    <!-- Step 5: Confirmation -->
                    <div class="form-section hidden" id="section5">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="section-title">Confirmation</div>
                        </div>

                        <div class="booking-summary">
                            <div class="summary-title">
                                <i class="fas fa-clipboard-list"></i>
                                Booking Summary
                            </div>
                            <div class="summary-item">
                                <span>Patient Name:</span>
                                <span id="summaryName">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Service:</span>
                                <span id="summaryService">-</span>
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
                                <span id="summaryPrice">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Step 6: Complete -->
                    <div class="form-section hidden" id="section6">
                        <div class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="section-title">Booking Complete</div>
                        </div>

                        <div style="text-align: center; padding: 40px;">
                            <i class="fas fa-check-circle" style="font-size: 64px; color: #48bb78; margin-bottom: 20px;"></i>
                            <h2 style="color: #2d3748; margin-bottom: 16px;">Walk-in Patient Successfully Added!</h2>
                            <p style="color: #718096; margin-bottom: 30px;">The patient has been registered and the appointment has been scheduled.</p>
                            <a href="admin_walkin.php" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                Back to Walk-in Management
                            </a>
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
                </form>
            </div>
        </div>
    </div>

    <script>
        // Multi-step form functionality
        let currentStep = 1;
        const totalSteps = 6;
        let selectedService = null;
        let selectedDate = null;
        let selectedTime = null;

        // Calendar functionality
        let currentDate = new Date();
        const timeSlots = [
            '09:00', '10:00', '11:00', 
            '13:00', '14:00', '15:00', '16:00'
        ];

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateStepDisplay();
            setupServiceSelection();
            generateCalendar();
            
            // Event listeners
            document.getElementById('nextBtn').addEventListener('click', nextStep);
            document.getElementById('prevBtn').addEventListener('click', prevStep);
            document.getElementById('prevMonth').addEventListener('click', () => changeMonth(-1));
            document.getElementById('nextMonth').addEventListener('click', () => changeMonth(1));
        });

        function updateStepDisplay() {
            // Update progress line
            const progressLine = document.getElementById('progressLine');
            const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressLine.style.width = progressPercentage + '%';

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
            
            if (currentStep === 5) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'inline-flex';
            } else if (currentStep === 6) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'none';
            } else {
                nextBtn.style.display = 'inline-flex';
                submitBtn.style.display = 'none';
            }
        }

        function nextStep() {
            if (validateCurrentStep()) {
                if (currentStep === 5) {
                    // Update summary before showing confirmation
                    updateSummary();
                }
                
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
            if (currentStep === 1) {
                if (!selectedService) {
                    alert('Please select a service.');
                    return false;
                }
            } else if (currentStep === 2) {
                const requiredFields = ['name', 'age', 'dob', 'address', 'phone', 'email', 'emergency'];
                for (let field of requiredFields) {
                    const element = document.getElementById(field);
                    if (!element.value.trim()) {
                        element.focus();
                        alert('Please fill in all required fields.');
                        return false;
                    }
                }
                
                const gender = document.querySelector('input[name="gender"]:checked');
                if (!gender) {
                    alert('Please select a gender.');
                    return false;
                }
            } else if (currentStep === 4) {
                if (!selectedDate || !selectedTime) {
                    alert('Please select both date and time for the appointment.');
                    return false;
                }
            }

            return true;
        }

        function setupServiceSelection() {
            const serviceCards = document.querySelectorAll('.service-card');
            serviceCards.forEach(card => {
                card.addEventListener('click', function() {
                    // Remove previous selection
                    serviceCards.forEach(c => c.classList.remove('selected'));
                    
                    // Select current card
                    this.classList.add('selected');
                    
                    // Store selected service
                    selectedService = {
                        id: this.dataset.serviceId,
                        title: this.dataset.serviceTitle,
                        price: this.dataset.servicePrice
                    };
                    
                    document.getElementById('selectedServiceID').value = selectedService.id;
                });
            });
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
            
            // Add empty cells for days before month starts
            for (let i = 0; i < firstDay.getDay(); i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'calendar-day';
                grid.appendChild(emptyDay);
            }
            
            // Add days of the month
            for (let day = 1; day <= lastDay.getDate(); day++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day available';
                dayElement.textContent = day;
                
                const dayDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
                dayElement.addEventListener('click', () => selectDate(dayDate, dayElement));
                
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
            document.getElementById('selectedDate').value = date.toISOString().split('T')[0];
            
            // Show time slots
            showTimeSlots();
        }

        function showTimeSlots() {
            const timeSlotsContainer = document.getElementById('timeSlots');
            timeSlotsContainer.innerHTML = '';
            timeSlotsContainer.style.display = 'grid';
            
            timeSlots.forEach(time => {
                const timeSlot = document.createElement('div');
                timeSlot.className = 'time-slot';
                timeSlot.textContent = formatTime(time);
                timeSlot.addEventListener('click', () => selectTime(time, timeSlot));
                timeSlotsContainer.appendChild(timeSlot);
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
            document.getElementById('selectedTime').value = time + ':00';
        }

        function formatTime(time) {
            const [hours, minutes] = time.split(':');
            const hour = parseInt(hours);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            const displayHour = hour > 12 ? hour - 12 : (hour === 0 ? 12 : hour);
            return `${displayHour}:${minutes} ${ampm}`;
        }

        function changeMonth(direction) {
            currentDate.setMonth(currentDate.getMonth() + direction);
            generateCalendar();
            
            // Reset date selection
            selectedDate = null;
            document.getElementById('selectedDate').value = '';
            document.getElementById('timeSlots').style.display = 'none';
        }

        function updateSummary() {
            document.getElementById('summaryName').textContent = document.getElementById('name').value || '-';
            document.getElementById('summaryService').textContent = selectedService ? selectedService.title : '-';
            document.getElementById('summaryDate').textContent = selectedDate ? selectedDate.toLocaleDateString() : '-';
            document.getElementById('summaryTime').textContent = selectedTime ? formatTime(selectedTime) : '-';
            document.getElementById('summaryPrice').textContent = selectedService ? `₱${parseFloat(selectedService.price).toLocaleString('en-US', {minimumFractionDigits: 2})}` : '-';
        }

        // Handle form submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show step 6 (completion)
            currentStep = 6;
            updateStepDisplay();
            
            // Submit form data
            const formData = new FormData(this);
            
            fetch('submit_walkin_booking_steps.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log('Booking submitted successfully');
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error submitting booking. Please try again.');
            });
        });
    </script>
</body>
</html>

