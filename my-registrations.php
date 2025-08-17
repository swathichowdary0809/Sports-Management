<?php
session_start();
include("connection.php");
if (!isset($_SESSION['reg_number'])) {
    header("Location: registration.php");
    exit();
}
$app_number = $_SESSION['reg_number'];
function getUserDetails($conn, $app_number) {
    $query = "SELECT name, email, phone, department, section FROM singleplayer WHERE reg_number = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $app_number);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    $query = "SELECT name, email, phone, department, section FROM groupplayers WHERE reg_number = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $app_number);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return [];
}
function getSinglePlayerRegistrations($conn, $app_number) {
    $query = "SELECT * FROM singleplayer WHERE reg_number = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $app_number);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
function getGroupGameLeaderRegistrations($conn, $app_number) {
    $query = "SELECT * FROM groupplayers WHERE reg_number = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $app_number);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
function getGroupGameMemberRegistrations($conn, $app_number) {
    $query = "SELECT * FROM groupplayers WHERE FIND_IN_SET(?, team_member_reg_number) > 0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $app_number);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
$userDetails = getUserDetails($conn, $app_number);
$singlePlayerRegistrations = getSinglePlayerRegistrations($conn, $app_number);
$groupGameLeaderRegistrations = getGroupGameLeaderRegistrations($conn, $app_number);
$groupGameMemberRegistrations = getGroupGameMemberRegistrations($conn, $app_number);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Registrations - Sports Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body{font-family:Arial,sans-serif;margin:0;padding:0;background-color:#f4f4f9;min-height:100vh;display:flex;flex-direction:column}header,footer{background-color:#484622;color:white;padding:15px 0;position:relative}header{display:flex;justify-content:space-between;align-items:center;padding:15px 30px}.header-title{font-size:24px;margin:0}.container{flex-grow:1;padding:30px;max-width:1200px;margin:0 auto}.card{background-color:#fff;border-radius:8px;box-shadow:0 4px 8px rgba(0,0,0,0.1);margin-bottom:30px;overflow:hidden}.card-header{background-color:rgb(188, 131, 25);color:white;padding:15px 20px;font-size:18px;font-weight:bold}.card-body{padding:20px}.registration-item{border-bottom:1px solid #eee;padding:15px 0}.registration-item:last-child{border-bottom:none}.registration-title{font-size:18px;font-weight:bold;margin-bottom:5px;color:#333}.registration-info{display:flex;flex-wrap:wrap;margin-top:10px}.info-item{margin-right:20px;margin-bottom:10px}.info-label{font-weight:bold;color:#555}.empty-message{text-align:center;padding:20px;color:#777;font-style:italic}.button{display:inline-block;padding:10px 15px;background-color:#484622;color:white;text-decoration:none;border-radius:4px;margin-top:20px}.button:hover{background-color:#5a582d}.team-members{margin-top:15px;padding:10px;background-color:#f9f9f9;border-radius:5px}.team-members h4{margin-top:0;margin-bottom:10px;color:#333}.member-item{padding:5px 0}.user-profile{position:relative;display:inline-block}.profile-icon{font-size:24px;color:white;cursor:pointer;width:40px;height:40px;background-color:#5a582d;border-radius:50%;display:flex;align-items:center;justify-content:center;transition:background-color 0.3s}.profile-icon:hover{background-color:#706e3c}.dropdown-menu{position:absolute;top:50px;right:0;background-color:white;min-width:200px;box-shadow:0 8px 16px rgba(0,0,0,0.2);border-radius:5px;z-index:100;display:none}.dropdown-menu.show{display:block}.dropdown-menu a,.dropdown-menu button{color:#333;padding:12px 16px;text-decoration:none;display:block;text-align:left;border:none;background:none;width:100%;font-size:16px;cursor:pointer;border-bottom:1px solid #f0f0f0}.dropdown-menu a:hover,.dropdown-menu button:hover{background-color:#f5f5f5}.dropdown-menu .user-info{padding:16px;border-bottom:1px solid #e0e0e0;text-align:center}.dropdown-menu .user-info .user-name{font-weight:bold;font-size:18px;color:#333}.dropdown-menu .user-info .user-email{font-size:14px;color:#777;margin-top:5px}.logout-btn{color:#d9534f !important;border-bottom:none !important}.back-button{display:inline-block;padding:10px 15px;background-color:#6c757d;color:white;text-decoration:none;border-radius:4px;margin-top:20px}.back-button:hover{background-color:#5a6268}.payment-status{display:inline-block;padding:3px 8px;border-radius:3px;font-size:12px;font-weight:bold}.payment-status.paid{background-color:#d4edda;color:#155724}.payment-status.pending{background-color:#fff3cd;color:#856404}.status-badge{display:inline-block;padding:3px 8px;border-radius:3px;margin-left:10px;font-size:12px;font-weight:bold}.social-media{margin-top:15px;display:flex;justify-content:center;gap:15px}
        .social-media a{color:#fff;font-size:1.5rem;transition:color 0.3s}
        .social-media a:hover{color:#d1a74a}
        footer{background-color:#484622;color:white;text-align:center;padding:20px;margin-top:50px}
    </style>
</head>
<body>
    <header>
        <h1 class="header-title">Sports Portal</h1>
        <div class="user-profile">
            <div class="profile-icon" id="profileIcon"><i class="fas fa-user"></i></div>
            <div class="dropdown-menu" id="profileDropdown">
                <div class="user-info">
                    <div class="user-name"><?php echo htmlspecialchars($app_number); ?></div>
                    <?php if(isset($userDetails['email'])): ?>
                    <div class="user-email"><?php echo htmlspecialchars($userDetails['email']); ?></div>
                    <?php endif; ?>
                </div>
                <a href="my-registrations.php"><i class="fas fa-clipboard-list"></i> My Registrations</a>
                <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
                <a href="volunteers.php"><i class="fas fa-hands-helping"></i> Volunteers</a>
                <a href="javascript:void(0);" onclick="showSettingsForm()"><i class="fas fa-cog"></i> Settings</a>
                <button type="button" class="logout-btn" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </div>
        </div>
    </header>

    <div class="container">
        <h2>My Registrations</h2>
        <p>Welcome, <?php echo isset($userDetails['name']) ? htmlspecialchars($userDetails['name']) : htmlspecialchars($app_number); ?>! Here are all your sports event registrations.</p>
        
        <div class="card">
            <div class="card-header">Single Player Registrations</div>
            <div class="card-body">
                <?php if(empty($singlePlayerRegistrations)): ?>
                    <div class="empty-message">You have not registered for any single player events yet.</div>
                <?php else: ?>
                    <?php foreach($singlePlayerRegistrations as $registration): ?>
                        <div class="registration-item">
                            <div class="registration-title">
                                <?php echo htmlspecialchars($registration['game']); ?> 
                                (<?php echo htmlspecialchars($registration['event']); ?>)
                                <?php if(isset($registration['payment_status'])): ?>
                                    <span class="status-badge <?php echo strtolower($registration['payment_status']) === 'paid' ? 'paid' : 'pending'; ?>">
                                        <?php echo htmlspecialchars($registration['payment_status']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="registration-info">
                                <div class="info-item">
                                    <span class="info-label">Category:</span> 
                                    <?php echo htmlspecialchars($registration['game_category']); ?>
                                </div>
                                <?php if(!empty($registration['event_category'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Event Category:</span> 
                                    <?php echo htmlspecialchars($registration['event_category']); ?>
                                </div>
                                <?php endif; ?>
                                <div class="info-item">
                                    <span class="info-label">Department:</span> 
                                    <?php echo htmlspecialchars($registration['department']); ?>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Section:</span> 
                                    <?php echo htmlspecialchars($registration['section']); ?>
                                </div>
                                <?php if(isset($registration['amount'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Amount:</span> 
                                    ₹<?php echo htmlspecialchars($registration['amount']); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['registration_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Registration Date:</span> 
                                    <?php echo date('M d, Y', strtotime($registration['registration_date'])); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['transaction_id']) && !empty($registration['transaction_id'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Transaction ID:</span> 
                                    <?php echo htmlspecialchars($registration['transaction_id']); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['payment_date']) && !empty($registration['payment_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Payment Date:</span> 
                                    <?php echo date('M d, Y', strtotime($registration['payment_date'])); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">Group Game Registrations (Team Leader)</div>
            <div class="card-body">
                <?php if(empty($groupGameLeaderRegistrations)): ?>
                    <div class="empty-message">You have not registered as a team leader for any group events yet.</div>
                <?php else: ?>
                    <?php foreach($groupGameLeaderRegistrations as $registration): ?>
                        <div class="registration-item">
                            <div class="registration-title">
                                <?php echo htmlspecialchars($registration['game']); ?> 
                                (<?php echo htmlspecialchars($registration['event']); ?>)
                                <?php if(isset($registration['payment_status'])): ?>
                                    <span class="status-badge <?php echo strtolower($registration['payment_status']) === 'paid' ? 'paid' : 'pending'; ?>">
                                        <?php echo htmlspecialchars($registration['payment_status']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="registration-info">
                                <div class="info-item">
                                    <span class="info-label">Category:</span> 
                                    <?php echo htmlspecialchars($registration['game_category']); ?>
                                </div>
                                <?php if(!empty($registration['event_category'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Event Category:</span> 
                                    <?php echo htmlspecialchars($registration['event_category']); ?>
                                </div>
                                <?php endif; ?>
                                <div class="info-item">
                                    <span class="info-label">Department:</span> 
                                    <?php echo htmlspecialchars($registration['department']); ?>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Section:</span> 
                                    <?php echo htmlspecialchars($registration['section']); ?>
                                </div>
                                <?php if(isset($registration['amount'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Amount:</span> 
                                    ₹<?php echo htmlspecialchars($registration['amount']); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['registration_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Registration Date:</span> 
                                    <?php echo date('M d, Y', strtotime($registration['registration_date'])); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['transaction_id']) && !empty($registration['transaction_id'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Transaction ID:</span> 
                                    <?php echo htmlspecialchars($registration['transaction_id']); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['payment_date']) && !empty($registration['payment_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Payment Date:</span> 
                                    <?php echo date('M d, Y', strtotime($registration['payment_date'])); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="team-members">
                                <h4>Team Members</h4>
                                <?php
                                if (!empty($registration['team_member_name']) && !empty($registration['team_member_reg_number'])) {
                                    $memberNames = explode(',', $registration['team_member_name']);
                                    $memberRegs = explode(',', $registration['team_member_reg_number']);
                                    $count = min(count($memberNames), count($memberRegs));
                                    
                                    if ($count > 0) {
                                        for ($i = 0; $i < $count; $i++) {
                                            ?>
                                            <div class="member-item">
                                                <strong><?php echo htmlspecialchars(trim($memberNames[$i])); ?></strong>
                                                (<?php echo htmlspecialchars(trim($memberRegs[$i])); ?>)
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="empty-message">No team members found.</div>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <div class="empty-message">No team members found.</div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">Group Game Registrations (Team Member)</div>
            <div class="card-body">
                <?php if(empty($groupGameMemberRegistrations)): ?>
                    <div class="empty-message">You have not been added as a team member to any group events yet.</div>
                <?php else: ?>
                    <?php foreach($groupGameMemberRegistrations as $registration): ?>
                        <div class="registration-item">
                            <div class="registration-title">
                                <?php echo htmlspecialchars($registration['game']); ?> 
                                (<?php echo htmlspecialchars($registration['event']); ?>)
                                <?php if(isset($registration['payment_status'])): ?>
                                    <span class="status-badge <?php echo strtolower($registration['payment_status']) === 'paid' ? 'paid' : 'pending'; ?>">
                                        <?php echo htmlspecialchars($registration['payment_status']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="registration-info">
                                <div class="info-item">
                                    <span class="info-label">Team Leader:</span> 
                                    <?php echo htmlspecialchars($registration['name']); ?> 
                                    (<?php echo htmlspecialchars($registration['reg_number']); ?>)
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Category:</span> 
                                    <?php echo htmlspecialchars($registration['game_category']); ?>
                                </div>
                                <?php if(!empty($registration['event_category'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Event Category:</span> 
                                    <?php echo htmlspecialchars($registration['event_category']); ?>
                                </div>
                                <?php endif; ?>
                                <div class="info-item">
                                    <span class="info-label">Department:</span> 
                                    <?php echo htmlspecialchars($registration['department']); ?>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Section:</span> 
                                    <?php echo htmlspecialchars($registration['section']); ?>
                                </div>
                                <?php if(isset($registration['amount'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Amount:</span> 
                                    ₹<?php echo htmlspecialchars($registration['amount']); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['registration_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Registration Date:</span> 
                                    <?php echo date('M d, Y', strtotime($registration['registration_date'])); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['transaction_id']) && !empty($registration['transaction_id'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Transaction ID:</span> 
                                    <?php echo htmlspecialchars($registration['transaction_id']); ?>
                                </div>
                                <?php endif; ?>
                                <?php if(isset($registration['payment_date']) && !empty($registration['payment_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Payment Date:</span> 
                                    <?php echo date('M d, Y', strtotime($registration['payment_date'])); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="team-members">
                                <h4>Team Members</h4>
                                <?php
                                if (!empty($registration['team_member_name']) && !empty($registration['team_member_reg_number'])) {
                                    $memberNames = explode(',', $registration['team_member_name']);
                                    $memberRegs = explode(',', $registration['team_member_reg_number']);
                                    $count = min(count($memberNames), count($memberRegs));
                                    
                                    if ($count > 0) {
                                        for ($i = 0; $i < $count; $i++) {
                                            $currentMemberReg = trim($memberRegs[$i]);
                                            ?>
                                            <div class="member-item">
                                                <strong><?php echo htmlspecialchars(trim($memberNames[$i])); ?></strong>
                                                (<?php echo htmlspecialchars($currentMemberReg); ?>)
                                                <?php if($currentMemberReg == $app_number): ?>
                                                    <span style="color: #484622; font-weight: bold;"> (You)</span>
                                                <?php endif; ?>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="empty-message">No team members found.</div>
                                        <?php
                                    }
                                } else {
                                    ?>
                                    <div class="empty-message">No team members found.</div>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <a href="open_single_group.php" class="back-button"><i class="fas fa-arrow-left"></i> Back to Sports Portal</a>
    </div>
        <footer>
        <p>&copy; 2025 SRM University AP - All Rights Reserved</p>
        <div class="social-media">
        <a href="https://www.facebook.com/SRMUAP/" target="_blank">
            <i class="fab fa-facebook"></i>
        </a>
        <a href="https://www.linkedin.com/school/srmuap/" target="_blank">
            <i class="fab fa-linkedin"></i>
        </a>
        <a href="https://www.instagram.com/sportscouncilsrmuap/" target="_blank">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://x.com/SRMUAP" target="_blank">
            <i class="fab fa-twitter"></i>
        </a>
        <a href="https://www.youtube.com/c/SRMUniversityAP" target="_blank">
            <i class="fab fa-youtube"></i>
        </a>
        </div>
    </footer>

    <script>
        document.getElementById('profileIcon').addEventListener('click', function() {
            document.getElementById('profileDropdown').classList.toggle('show');
        });
        
        window.addEventListener('click', function(event) {
            if (!event.target.matches('.profile-icon') && !event.target.matches('.fa-user')) {
                var dropdown = document.getElementById('profileDropdown');
                if (dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        });
        
        function logout() {
            fetch('logout.php')
                .finally(() => {
                    window.location.href = "registration.php";
                });
        }
        
        function showSettingsForm() {
            window.location.href = "sports.php";
            setTimeout(() => {
                if (typeof showSettingsForm === 'function') {
                    showSettingsForm();
                }
            }, 100);
        }
    </script>
</body>
</html>