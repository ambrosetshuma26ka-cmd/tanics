<?php
include 'includes/admin_check.php';
include('includes/db_connection.php');
include 'includes/header.php';
?>

<!-- FullCalendar & Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .alert { display: none; }
    .success-alert { color: green; font-weight: bold; }
</style>

<div class="container my-5">
    <h2 class="text-center mb-4">Manage Appointments</h2>

    <!-- Success Message -->
    <div class="alert alert-success" id="successMessage">
        <i class="fa fa-check-circle"></i> <span id="successText"></span>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#calendarTab">
                <i class="fa fa-calendar"></i> Calendar Slots
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#appointmentsTab">
                <i class="fa fa-list"></i> Appointments
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Calendar Slots -->
        <div class="tab-pane fade show active" id="calendarTab">
            <button class="btn btn-success mb-3" onclick="insertMonthSlots()">
                <i class="fa fa-plus"></i> Insert Slots
            </button>
            <div id="calendar"></div>
        </div>

        <!-- Appointments -->
        <div class="tab-pane fade" id="appointmentsTab">
            <h3>Upcoming Appointments</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Zoom Link</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM appointments WHERE status = 'Booked'";
                    $result = mysqli_query($conn, $query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>{$row['user_name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['appointment_date']}</td>
                            <td>{$row['appointment_time']}</td>
                            <td>{$row['meeting_type']}</td>
                            <td>{$row['meeting_location']}</td>
                            <td><input type='text' class='form-control' id='zoomLink_{$row['id']}' placeholder='Paste Zoom link'></td>
                            <td>
                                <button class='btn btn-primary btn-sm' onclick='sendZoomLink({$row['id']})'>
                                    <i class='fa fa-paper-plane'></i> Send
                                </button>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Slot Modal -->
<div class="modal fade" id="slotModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Slot Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p><strong>Date:</strong> <span id="modalDate"></span></p>
                <p><strong>Time:</strong> <span id="modalTime"></span></p>
                <p><strong>Status:</strong> <span id="modalStatus"></span></p>
                <button class="btn btn-danger" id="deleteSlotBtn">Delete Slot</button>
                <button class="btn btn-warning" id="markBusyBtn">Mark as Busy</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
// Initialize FullCalendar
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: 'fetch_slots.php',
        eventClick: function(info) {
            let slot = info.event.extendedProps;
            document.getElementById('modalDate').innerText = slot.slot_date;
            document.getElementById('modalTime').innerText = slot.slot_time || "N/A";
            document.getElementById('modalStatus').innerText = slot.status || "Available";

            document.getElementById('deleteSlotBtn').setAttribute("data-id", slot.id);
            document.getElementById('markBusyBtn').setAttribute("data-date", slot.slot_date);

            var modal = new bootstrap.Modal(document.getElementById('slotModal'));
            modal.show();
        }
    });
    calendar.render();
});

// Delete Slot
document.getElementById('deleteSlotBtn').addEventListener('click', function() {
    let slotId = this.getAttribute("data-id");
    fetch('delete_slot.php?id=' + slotId)
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload();
        });
});

// Mark Date as Busy
document.getElementById('markBusyBtn').addEventListener('click', function() {
    let busyDate = this.getAttribute("data-date");
    fetch('mark_admin_as_busy.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'busy_date=' + busyDate
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        location.reload();
    });
});

// Insert Slots for Next Month
function insertMonthSlots() {
    fetch('insert_month_slots.php')
        .then(response => response.text())
        .then(data => {
            alert(data);
            location.reload();
        });
}

function sendZoomLink(appointmentId) {
    let zoomLink = document.getElementById('zoomLink_' + appointmentId).value;
    
    if (!zoomLink.trim()) {
        alert("Please enter a Zoom link before sending.");
        return;
    }

    fetch('send_zoom_email.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + appointmentId + '&zoom_link=' + encodeURIComponent(zoomLink)
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        location.reload();
    });
}
</script>
<!-- Footer Inclusion -->
<?php include 'includes/footer.php'; ?>
</body>
</html>