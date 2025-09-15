
<?php
session_start();
include 'connect.php';
include 'get_pending_count.php';

$pendingCount = getPendingAppointmentsCount($conn);

// Uncomment the lines below if you want to enforce admin login
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: login.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JSkin Admin - Appointments</title>
    <link rel="stylesheet" href="admin_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- FullCalendar CSS + JS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>JSkin Admin</h2> 
            <nav>
                <a href="admin.php">Users</a>
                <a href="#" class="active nav-with-badge">
                    Appointments
                    <?php if ($pendingCount > 0): ?>
                        <span class="notification-badge"><?php echo $pendingCount; ?></span>
                    <?php endif; ?>
                </a>
                <a href="admin_viewservices.php">Services</a>
                <a href="admin_walkin.php">Walk-in</a>
                <a href="logout.php">Logout</a>
            </nav>
        </aside>

        <div class="content">
            <header>
                <h1>Appointment Management</h1>
                <div class="pending-summary" id="pendingSummary">
                    <!-- Pending appointments summary will be loaded here -->
                </div>
            </header>

            <section>
                <!-- Pending Appointments Section -->
                <div class="pending-appointments-section">
                    <h2>
                        <i class="fas fa-clock" style="color: #ed8936;"></i>
                        Pending Appointments
                        <span class="pending-count" id="pendingCount">0</span>
                    </h2>
                    <div id="pendingAppointmentsList" class="pending-list">
                        <!-- Pending appointments will be loaded here -->
                    </div>
                </div>

                <div id="calendar"></div>

                <!-- Enhanced Modal -->
                <div id="appointmentModal" class="modal">
                    <div class="modal-content">
                        <span class="close-btn" onclick="closeModal()">&times;</span>
                        <h2>Appointments on <span id="selectedDate"></span></h2>
                        <div id="appointmentList"></div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script>
document.addEventListener('DOMContentLoaded', function () {
  const calendarEl = document.getElementById('calendar');
  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    events: 'fetch_appointments.php',
    dateClick: function(info) {
      const clickedDate = info.dateStr;
      document.getElementById('selectedDate').textContent = clickedDate;

      fetch('get_appointments_by_date.php?date=' + clickedDate)
        .then(response => response.json())
        .then(data => {
          const container = document.getElementById('appointmentList');
          container.innerHTML = '';

          if (data.length === 0) {
            container.innerHTML = '<p style="text-align: center; color: #4a5568; padding: 2rem;">No appointments scheduled for this date.</p>';
          } else {
            data.forEach(appointment => {
              const statusColor = appointment.status === 'approved' ? '#48bb78' : 
                                 appointment.status === 'pending' ? '#ed8936' : '#f56565';
              
              const div = document.createElement('div');
              div.style.cssText = `
                background: #f7fafc; 
                border-radius: 12px; 
                padding: 1.5rem; 
                margin-bottom: 1rem; 
                border-left: 4px solid ${statusColor};
              `;
              
              div.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                  <div>
                    <h3 style="color: #2d3748; margin-bottom: 0.5rem;">${appointment.fullname}</h3>
                    <p style="color: #4a5568; margin-bottom: 0.25rem;"><strong>Time:</strong> ${appointment.time}</p>
                    <p style="color: #4a5568; margin-bottom: 0.25rem;"><strong>Service:</strong> ${appointment.service}</p>
                    <p style="color: #4a5568; margin-bottom: 0.25rem;"><strong>Email:</strong> ${appointment.email}</p>
                    <p style="color: #4a5568;"><strong>Contact:</strong> ${appointment.contact}</p>
                  </div>
                  <span style="
                    background: ${appointment.status === 'approved' ? '#c6f6d5' : appointment.status === 'pending' ? '#fed7aa' : '#fed7d7'}; 
                    color: ${appointment.status === 'approved' ? '#22543d' : appointment.status === 'pending' ? '#c05621' : '#c53030'}; 
                    padding: 0.25rem 0.75rem; 
                    border-radius: 12px; 
                    font-size: 0.875rem; 
                    font-weight: 600;
                  ">${appointment.status.charAt(0).toUpperCase() + appointment.status.slice(1)}</span>
                </div>
                ${appointment.status === 'pending' ? `
                  <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                    <button onclick="updateAppointmentStatus(${appointment.appointmentID}, 'approved')" 
                            style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                      Approve
                    </button>
                    <button onclick="updateAppointmentStatus(${appointment.appointmentID}, 'rejected')" 
                            style="background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%); color: white; padding: 0.5rem 1rem; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">
                      Reject
                    </button>
                  </div>
                ` : ''}
              `;
              container.appendChild(div);
            });
          }

          document.getElementById('appointmentModal').style.display = 'block';
        })
        .catch(error => {
          console.error('Error fetching appointments:', error);
          document.getElementById('appointmentList').innerHTML = '<p style="color: #f56565; text-align: center;">Error loading appointments.</p>';
          document.getElementById('appointmentModal').style.display = 'block';
        });
    },
    eventClick: function(info) {
      alert('Appointment: ' + info.event.title + '\nStatus: ' + info.event.extendedProps.status);
    }
  });

  calendar.render();
  
  // Load pending appointments on page load
  loadPendingAppointments();
});

function loadPendingAppointments() {
  fetch('get_pending_appointments.php')
    .then(response => response.json())
    .then(data => {
      const pendingCount = document.getElementById('pendingCount');
      const pendingList = document.getElementById('pendingAppointmentsList');
      
      pendingCount.textContent = data.length;
      pendingList.innerHTML = '';
      
      if (data.length === 0) {
        pendingList.innerHTML = '<p style="text-align: center; color: #4a5568; padding: 1rem;">No pending appointments.</p>';
      } else {
        data.forEach(appointment => {
          const div = document.createElement('div');
          div.className = 'pending-appointment-card';
          div.innerHTML = `
            <div class="appointment-info">
              <h4>${appointment.fullname}</h4>
              <p><i class="fas fa-calendar"></i> ${appointment.appointment_date}</p>
              <p><i class="fas fa-clock"></i> ${appointment.time}</p>
              <p><i class="fas fa-stethoscope"></i> ${appointment.service}</p>
            </div>
            <div class="appointment-actions">
              <button onclick="updateAppointmentStatus(${appointment.appointmentID}, 'approved')" class="btn-approve">
                <i class="fas fa-check"></i> Approve
              </button>
              <button onclick="updateAppointmentStatus(${appointment.appointmentID}, 'rejected')" class="btn-reject">
                <i class="fas fa-times"></i> Reject
              </button>
            </div>
          `;
          pendingList.appendChild(div);
        });
      }
    })
    .catch(error => {
      console.error('Error loading pending appointments:', error);
    });
}

function updateAppointmentStatus(appointmentID, status) {
  if (confirm(`Are you sure you want to ${status} this appointment?`)) {
    fetch('update_appointment_status.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: `appointmentID=${appointmentID}&status=${status}`
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(`Appointment ${status} successfully!`);
        location.reload(); // Refresh to update calendar and pending list
      } else {
        alert('Error updating appointment: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error updating appointment status.');
    });
  }
}

function closeModal() {
  document.getElementById('appointmentModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('appointmentModal');
  if (event.target === modal) {
    modal.style.display = 'none';
  }
}
</script>

</body>
</html>
