<?php
include('includes/header.php');
include('includes/db_connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book an Appointment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <style>
        .booked-slot { background-color: red !important; color: white; }
        .busy-slot { background-color: yellow !important; }
    </style>
</head>
<body>
    <div class="container my-5">
        <h2 class="text-center mb-4">Book an Appointment</h2>
        <div class="card shadow p-4">
            <form action="appointment_process.php" method="POST">
                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" required>
                </div>
                
                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <!-- Meeting Type -->
                <div class="mb-3">
                    <label for="meeting_type" class="form-label">Meeting Type</label>
                    <select id="meeting_type" name="meeting_type" class="form-select" required>
                        <option value="Face-to-Face">Face-to-Face</option>
                        <option value="Online" selected>Online (Zoom)</option>
                    </select>
                </div>
                
                <!-- Dynamic Fields -->
                <div id="location_field" class="mb-3">
                    <label for="location" class="form-label">Meeting Location</label>
                    <input type="text" id="location" name="location" class="form-control">
                </div>
                
                <div id="zoom_field" class="mb-3" style="display: none;">
                    <label for="zoom_link" class="form-label">Zoom Meeting Link</label>
                    <input type="text" id="zoom_link" name="zoom_link" class="form-control" value="Zoom link will be provided upon confirmation" readonly>
                </div>
                
                <!-- Date Picker -->
                <div class="mb-3">
                    <label for="appointment_date" class="form-label">Appointment Date</label>
                    <input type="text" id="appointment_date" name="appointment_date" class="form-control" required>
                </div>
                
                <!-- Time Selection -->
                <div class="mb-3">
                    <label for="appointment_time" class="form-label">Preferred Time</label>
                    <select id="appointment_time" name="appointment_time" class="form-select" required>
                        <option value="">Select a time</option>
                    </select>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary w-100">Book Appointment</button>
            </form>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $('#appointment_date').datepicker({
                format: 'yyyy-mm-dd',
                startDate: '0d',
                daysOfWeekDisabled: [6], // Disable Saturdays
                autoclose: true
            });

            $('#meeting_type').on('change', function() {
                if (this.value === 'Online') {
                    $('#zoom_field').show();
                    $('#location_field').hide();
                } else {
                    $('#zoom_field').hide();
                    $('#location_field').show();
                }
            }).trigger('change');

            function loadAvailableSlots(date) {
                $.ajax({
                    url: 'get_slots.php',
                    type: 'POST',
                    data: { date: date },
                    success: function(response) {
                        $('#appointment_time').html(response);
                    }
                });
            }

            $('#appointment_date').on('change', function() {
                var selectedDate = $(this).val();
                loadAvailableSlots(selectedDate);
            });
        });
    </script>
<script>
$(document).ready(function () {
    let bookedDates = [];
    let busyDates = [];

    // Fetch booked & busy dates
    $.ajax({
        url: "fetch_dates.php",
        type: "GET",
        dataType: "json",
        success: function (response) {
            bookedDates = response.booked;
            busyDates = response.busy;
            initializeDatepicker();
        }
    });

    function initializeDatepicker() {
        $("#appointment_date").datepicker({
            dateFormat: "yy-mm-dd",
            beforeShowDay: function (date) {
                let formattedDate = $.datepicker.formatDate('yy-mm-dd', date);
                let day = date.getDay();

                if (day === 6) {
                    return [false, "", "Saturdays are not available"];
                } else if (bookedDates.includes(formattedDate)) {
                    return [false, "booked-date", "This date is fully booked"];
                } else if (busyDates.includes(formattedDate)) {
                    return [false, "busy-date", "Admin is unavailable"];
                }
                return [true, "available-date", "Slots available"];
            }
        });
    }
});
</script>

<style>
/* Styling for different date types */
.booked-date a {
    background-color: red !important;
    color: white !important;
    border-radius: 5px;
    pointer-events: none; /* Makes it unclickable */
}

.busy-date a {
    background-color: yellow !important;
    color: black !important;
    border-radius: 5px;
}

.available-date a {
    background-color: green !important;
    color: white !important;
    border-radius: 5px;
}
</style>

<?php include('includes/footer.php'); ?>
</body>
</html>
