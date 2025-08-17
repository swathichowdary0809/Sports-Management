<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sports";
$port = 3307;
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success_message = $error_message = '';

if (isset($_POST['verify_attendance'])) {
    $event_id = $_POST['event_id'];
    $reg_number = $_POST['reg_number'];
    $verification_code = $_POST['verification_code'];
    
    $code_query = "SELECT id FROM attendance_verification 
                  WHERE event_id = ? AND verification_code = ? AND is_active = 1";
    $stmt = $conn->prepare($code_query);
    $stmt->bind_param("is", $event_id, $verification_code);
    $stmt->execute();
    $code_result = $stmt->get_result();
    
    if ($code_result->num_rows > 0) {
        $found = false;
        $person_id = null;
        $person_type = null;
        
        $query = "SELECT id FROM students WHERE reg_number = ? AND event_name = (SELECT name FROM event WHERE id = ?) AND player_type = 'single'";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $reg_number, $event_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $person_id = $result->fetch_assoc()['id'];
            $person_type = 'single';
            $found = true;
        } else {
            $query = "SELECT id FROM students WHERE reg_number = ? AND event_name = (SELECT name FROM event WHERE id = ?) AND player_type = 'group'";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("si", $reg_number, $event_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $person_id = $result->fetch_assoc()['id'];
                $person_type = 'group';
                $found = true;
            } else {
                $query = "SELECT id FROM students WHERE reg_number = ? AND event_name = (SELECT name FROM event WHERE id = ?) AND player_type = 'volunteer'";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("si", $reg_number, $event_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $person_id = $result->fetch_assoc()['id'];
                    $person_type = 'volunteer';
                    $found = true;
                }
            }
        }
        
        if ($found) {
            $check_query = "SELECT id FROM attendance_records 
                          WHERE person_id = ? AND person_type = ? AND event_id = ? AND verification_code = ?";
            $stmt = $conn->prepare($check_query);
            $stmt->bind_param("isis", $person_id, $person_type, $event_id, $verification_code);
            $stmt->execute();
            $check_result = $stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $success_message = "Your attendance has already been marked for this event.";
            } else {
                $insert_query = "INSERT INTO attendance_records (person_id, reg_number, person_type, event_id, verification_code) 
                               VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($insert_query);
                $stmt->bind_param("issis", $person_id, $reg_number, $person_type, $event_id, $verification_code);
                
                if ($stmt->execute()) {
                    $success_message = "Attendance marked successfully!";
                } else {
                    $error_message = "Error marking attendance: " . $conn->error;
                }
            }
        } else {
            $error_message = "Registration number not found for this event.";
        }
    } else {
        $error_message = "Invalid or expired verification code.";
    }
}

$events_query = "SELECT id, name FROM event ORDER BY name";
$events_result = $conn->query($events_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Attendance Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background-color:#f8f9fa}.container{max-width:600px;margin:50px auto}.card{border-radius:10px;box-shadow:0 0 20px rgba(0,0,0,0.1)}.card-header{border-radius:10px 10px 0 0}.form-control{margin-bottom:15px}.btn-primary{width:100%;padding:10px;font-weight:bold;text-transform:uppercase;letter-spacing:1px}</style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header bg-primary text-white text-center py-3">
                <h3>Event Attendance Verification</h3>
            </div>
            <div class="card-body p-4">
                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-danger"><?php echo $error_message; ?></div>
                <?php endif; ?>
                
                <form method="post" action="">
                    <div class="mb-3">
                        <label for="event_id" class="form-label">Select Event:</label>
                        <select class="form-select" name="event_id" id="event_id" required>
                            <option value="">-- Select Event --</option>
                            <?php while ($event = $events_result->fetch_assoc()): ?>
                                <option value="<?php echo $event['id']; ?>" <?php echo (isset($_POST['event_id']) && $_POST['event_id'] == $event['id']) ? 'selected' : ''; ?>>
                                    <?php echo $event['name']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reg_number" class="form-label">Registration Number:</label>
                        <input type="text" class="form-control" name="reg_number" id="reg_number" required
                               value="<?php echo isset($_POST['reg_number']) ? $_POST['reg_number'] : ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="verification_code" class="form-label">Verification Code:</label>
                        <input type="text" class="form-control" name="verification_code" id="verification_code" required
                               placeholder="Enter the code provided by your event coordinator">
                    </div>
                    
                    <button type="submit" name="verify_attendance" class="btn btn-primary mt-3">Verify Attendance</button>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $conn->close(); ?>