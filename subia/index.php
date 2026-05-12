<?php
// --- DATABASE & API LOGIC ---
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "classroom_db";

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` COLLATE utf8mb4_general_ci");
    $pdo->exec("USE `$db_name`");

    // Table Creation
    $pdo->exec("CREATE TABLE IF NOT EXISTS classrooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_name VARCHAR(50) UNIQUE NOT NULL,
        capacity INT NOT NULL,
        building VARCHAR(50) NOT NULL,
        facilities TEXT
    )");

    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        room_id INT,
        booking_date DATE NOT NULL,
        time_slot VARCHAR(20) NOT NULL,
        subject VARCHAR(100),
        faculty_name VARCHAR(100),
        FOREIGN KEY (room_id) REFERENCES classrooms(id) ON DELETE CASCADE
    )");

    // Seed Data
    if ($pdo->query("SELECT COUNT(*) FROM classrooms")->fetchColumn() == 0) {
        $rooms = [
            ['A101', 40, 'A', 'Projector, AC'], ['A102', 30, 'A', 'Standard'], 
            ['A201', 50, 'A', 'Lab'], ['B101', 60, 'B', 'Smart Board'], 
            ['B102', 45, 'B', 'Standard'], ['B201', 35, 'B', 'Projector'], 
            ['C101', 25, 'C', 'Small Group'], ['C201', 40, 'C', 'Standard']
        ];
        $stmt = $pdo->prepare("INSERT INTO classrooms (room_name, capacity, building, facilities) VALUES (?, ?, ?, ?)");
        foreach ($rooms as $r) $stmt->execute($r);
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// --- ROUTING ENGINE ---
if (isset($_GET['action'])) {
    header("Content-Type: application/json");
    $action = $_GET['action'];
    $method = $_SERVER['REQUEST_METHOD'];

    if ($action === 'search') {
        $stmt = $pdo->prepare("SELECT * FROM classrooms WHERE id NOT IN (SELECT room_id FROM bookings WHERE booking_date = ? AND time_slot = ?) AND capacity >= ? AND (building = ? OR ? = '')");
        $stmt->execute([$_GET['date'], $_GET['time_slot'], $_GET['capacity'] ?? 0, $_GET['building'] ?? '', $_GET['building'] ?? '']);
        echo json_encode(["classrooms" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } 
    elseif ($action === 'schedule') {
        $stmt = $pdo->prepare("SELECT b.time_slot, b.subject, b.faculty_name FROM bookings b JOIN classrooms c ON b.room_id = c.id WHERE c.room_name = ? AND b.booking_date = ?");
        $stmt->execute([$_GET['classroom'], $_GET['date']]);
        echo json_encode(["schedule" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } 
    elseif ($action === 'booking') {
        if ($method === 'POST') {
            $data = json_decode(file_get_contents("php://input"), true);
            if (!$data) {
                echo json_encode(["success" => false, "message" => "Invalid JSON payload"]);
                exit;
            }

            $stmt = $pdo->prepare("SELECT id FROM classrooms WHERE room_name = ?");
            $stmt->execute([$data['classroom']]);
            $room = $stmt->fetch();

            if ($room) {
                $stmt = $pdo->prepare("INSERT INTO bookings (room_id, booking_date, time_slot, subject, faculty_name) VALUES (?, ?, ?, ?, ?)");
                $success = $stmt->execute([$room['id'], $data['date'], $data['time_slot'], $data['subject'], $data['faculty_name']]);
                echo json_encode(["success" => $success]);
            } else {
                echo json_encode(["success" => false, "message" => "Room not found in database"]);
            }
        } elseif ($method === 'GET') {
            $stmt = $pdo->prepare("SELECT b.*, c.room_name FROM bookings b JOIN classrooms c ON b.room_id = c.id WHERE b.booking_date = ?");
            $stmt->execute([$_GET['date']]);
            echo json_encode(["bookings" => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        } elseif ($method === 'DELETE') {
            $data = json_decode(file_get_contents("php://input"), true);
            $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
            echo json_encode(["success" => $stmt->execute([$data['id']])]);
        }
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classroom Availability Checker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🏫 Classroom Availability Checker</h1>
            <p>Check real-time classroom availability for your institution</p>
        </header>

        <section class="search-section">
            <div class="search-card">
                <h2>Find Available Classrooms</h2>
                <div class="search-form">
                    <div class="form-group">
                        <label for="date">📅 Date</label>
                        <input type="date" id="date">
                    </div>
                    <div class="form-group">
                        <label for="time-slot">⏰ Time Slot</label>
                        <select id="time-slot">
                            <option value="">Select Time Slot</option>
                            <option value="8:00-9:00">8:00 AM - 9:00 AM</option>
                            <option value="9:00-10:00">9:00 AM - 10:00 AM</option>
                            <option value="10:00-11:00">10:00 AM - 11:00 AM</option>
                            <option value="11:00-12:00">11:00 AM - 12:00 PM</option>
                            <option value="12:00-13:00">12:00 PM - 1:00 PM</option>
                            <option value="13:00-14:00">1:00 PM - 2:00 PM</option>
                            <option value="14:00-15:00">2:00 PM - 3:00 PM</option>
                            <option value="15:00-16:00">3:00 PM - 4:00 PM</option>
                            <option value="16:00-17:00">4:00 PM - 5:00 PM</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="capacity">👥 Capacity</label>
                        <input type="number" id="capacity" min="1" placeholder="e.g., 30">
                    </div>
                    <div class="form-group">
                        <label for="building">🏢 Building</label>
                        <select id="building">
                            <option value="">All Buildings</option>
                            <option value="A">Building A</option>
                            <option value="B">Building B</option>
                            <option value="C">Building C</option>
                        </select>
                    </div>
                    <button class="search-btn" onclick="searchClassrooms()">🔍 Search</button>
                </div>
            </div>
        </section>

        <section class="results-section" id="results-section" style="display:none;">
            <h2>Available Classrooms</h2>
            <div class="results-grid" id="results-grid"></div>
        </section>

        <section class="schedule-section">
            <div class="schedule-header">
                <h2>📋 Classroom Schedule</h2>
                <div class="schedule-controls">
                    <select id="classroom-select">
                        <option value="">Select Classroom</option>
                        <option value="A101">A101</option><option value="A102">A102</option><option value="A201">A201</option>
                        <option value="B101">B101</option><option value="B102">B102</option><option value="B201">B201</option>
                        <option value="C101">C101</option><option value="C201">C201</option>
                    </select>
                    <input type="date" id="schedule-date">
                    <button class="view-btn" onclick="viewSchedule()">📅 View</button>
                </div>
            </div>
            <div id="schedule-display"></div>
        </section>

        <section class="admin-section">
            <h2>⚙️ Admin Panel</h2>
            <div class="admin-tabs">
                <button class="tab-btn active" onclick="showTab('add-booking')">Add Booking</button>
                <button class="tab-btn" onclick="showTab('manage-bookings')">Manage Bookings</button>
            </div>
            <div class="tab-content active" id="add-booking">
                <div class="booking-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Classroom</label>
                            <select id="book-classroom">
                                <option value="">Select Classroom</option>
                                <option value="A101">A101</option><option value="A102">A102</option><option value="A201">A201</option>
                                <option value="B101">B101</option><option value="B102">B102</option><option value="B201">B201</option>
                                <option value="C101">C101</option><option value="C201">C201</option>
                            </select>
                        </div>
                        <div class="form-group"><label>Date</label><input type="date" id="book-date"></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Time Slot</label>
                            <select id="book-time">
                                <option value="">Select Time Slot</option>
                                <option value="8:00-9:00">8:00 AM - 9:00 AM</option>
                                <option value="9:00-10:00">9:00 AM - 10:00 AM</option>
                                <option value="10:00-11:00">10:00 AM - 11:00 AM</option>
                                <option value="11:00-12:00">11:00 AM - 12:00 PM</option>
                                <option value="12:00-13:00">12:00 PM - 1:00 PM</option>
                                <option value="13:00-14:00">1:00 PM - 2:00 PM</option>
                                <option value="14:00-15:00">2:00 PM - 3:00 PM</option>
                                <option value="15:00-16:00">3:00 PM - 4:00 PM</option>
                                <option value="16:00-17:00">4:00 PM - 5:00 PM</option>
                            </select>
                        </div>
                        <div class="form-group"><label>Subject</label><input type="text" id="book-subject"></div>
                    </div>
                    <div class="form-row"><div class="form-group"><label>Faculty</label><input type="text" id="book-faculty"></div></div>
                    <button class="add-btn" onclick="addBooking()">➕ Add Booking</button>
                </div>
            </div>
            <div class="tab-content" id="manage-bookings">
                <div class="manage-controls"><input type="date" id="manage-date"><button class="view-btn" onclick="loadBookings()">🔄 Load</button></div>
                <div id="bookings-table"></div>
            </div>
        </section>
    </div>
    <script src="script.js"></script>
</body>
</html>