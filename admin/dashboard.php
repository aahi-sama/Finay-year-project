<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
?>
<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">

    <title>DashBoard</title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
<?php include("includes/header.php"); ?>

<div class="ts-main-content">
    <?php include("includes/sidebar.php"); ?>
    <div class="content-wrapper">
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-12">
                    <h2 class="page-title" style="margin-top:4%">Dashboard</h2>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">

                                <!-- Students Count -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-primary text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt = $mysqli->prepare("SELECT COUNT(*) FROM registration");
                                                $stmt->execute();
                                                $stmt->bind_result($count);
                                                $stmt->fetch();
                                                $stmt->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count; ?></div>
                                                <div class="stat-panel-title text-uppercase">Students</div>
                                            </div>
                                        </div>
                                        <a href="manage-students.php" class="block-anchor panel-footer">Full Detail <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>

                                <!-- Rooms Count -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-success text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt1 = $mysqli->prepare("SELECT COUNT(*) FROM rooms");
                                                $stmt1->execute();
                                                $stmt1->bind_result($count1);
                                                $stmt1->fetch();
                                                $stmt1->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count1; ?></div>
                                                <div class="stat-panel-title text-uppercase">Total Rooms</div>
                                            </div>
                                        </div>
                                        <a href="manage-rooms.php" class="block-anchor panel-footer text-center">See All <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>

                                <!-- Courses Count -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-info text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt2 = $mysqli->prepare("SELECT COUNT(*) FROM courses");
                                                $stmt2->execute();
                                                $stmt2->bind_result($count2);
                                                $stmt2->fetch();
                                                $stmt2->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count2; ?></div>
                                                <div class="stat-panel-title text-uppercase">Total Courses</div>
                                            </div>
                                        </div>
                                        <a href="manage-courses.php" class="block-anchor panel-footer text-center">See All <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>

                            </div>

                            <!-- Complaints Stats -->
                            <div class="row" style="margin-top:30px;">
                                <!-- Registered Complaints -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-info text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt = $mysqli->prepare("SELECT COUNT(*) FROM complaints");
                                                $stmt->execute();
                                                $stmt->bind_result($count);
                                                $stmt->fetch();
                                                $stmt->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count; ?></div>
                                                <div class="stat-panel-title text-uppercase">Registered Complaints</div>
                                            </div>
                                        </div>
                                        <a href="all-complaints.php" class="block-anchor panel-footer">Full Detail <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>

                                <!-- New Complaints -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-danger text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt1 = $mysqli->prepare("SELECT COUNT(*) FROM complaints WHERE complaintStatus IS NULL");
                                                $stmt1->execute();
                                                $stmt1->bind_result($count1);
                                                $stmt1->fetch();
                                                $stmt1->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count1; ?></div>
                                                <div class="stat-panel-title text-uppercase">New Complaints</div>
                                            </div>
                                        </div>
                                        <a href="new-complaints.php" class="block-anchor panel-footer text-center">See All <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>

                                <!-- In Process Complaints -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-warning text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt2 = $mysqli->prepare("SELECT COUNT(*) FROM complaints WHERE complaintStatus='In Process'");
                                                $stmt2->execute();
                                                $stmt2->bind_result($count2);
                                                $stmt2->fetch();
                                                $stmt2->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count2; ?></div>
                                                <div class="stat-panel-title text-uppercase">In Process Complaints</div>
                                            </div>
                                        </div>
                                        <a href="inprocess-complaints.php" class="block-anchor panel-footer text-center">See All <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <!-- Closed Complaints & Feedback -->
                            <div class="row" style="margin-top:30px;">
                                <!-- Closed Complaints -->
                                <div class="col-md-4">
                                    <div class="panel panel-default">
                                        <div class="panel-body bk-success text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt1 = $mysqli->prepare("SELECT COUNT(*) FROM complaints WHERE complaintStatus='Closed'");
                                                $stmt1->execute();
                                                $stmt1->bind_result($count1);
                                                $stmt1->fetch();
                                                $stmt1->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count1; ?></div>
                                                <div class="stat-panel-title text-uppercase">Closed Complaints</div>
                                            </div>
                                        </div>
                                        <a href="closed-complaints.php" class="block-anchor panel-footer text-center">See All <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>

                                <!-- Feedback -->
                                <div class="col-md-4">
                                    <div class="panel panel-success">
                                        <div class="panel-body bk-info text-light">
                                            <div class="stat-panel text-center">
                                                <?php
                                                $stmt2 = $mysqli->prepare("SELECT COUNT(*) FROM feedback");
                                                $stmt2->execute();
                                                $stmt2->bind_result($count2);
                                                $stmt2->fetch();
                                                $stmt2->close();
                                                ?>
                                                <div class="stat-panel-number h1"><?php echo $count2; ?></div>
                                                <div class="stat-panel-title text-uppercase">Total Feedbacks</div>
                                            </div>
                                        </div>
                                        <a href="feedbacks.php" class="block-anchor panel-footer text-center">See All <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>  

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= Chatbot Button ================= -->
<div id="chatbot-icon" 
     style="position: fixed; bottom: 20px; right: 20px; background-color: #007bff; 
     color: white; border-radius: 50%; width: 60px; height: 60px; 
     display: flex; justify-content: center; align-items: center; 
     cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.3); z-index: 9999; font-size: 24px;">
  💬
</div>

<!-- ================= Chatbot Popup ================= -->
<div id="chatbot-container" 
     style="display:none; position: fixed; bottom: 90px; right: 20px; width: 350px; 
     height: 500px; background: #fff; border-radius: 15px; 
     box-shadow: 0 4px 20px rgba(0,0,0,0.3); overflow: hidden; z-index: 9999;">
  
  <div style="background-color: #007bff; color: white; padding: 10px; text-align: center; font-weight: bold;">
    🧩 Admin Assistant
  </div>
  
  <div id="chatbot-messages" style="height: 400px; padding: 10px; overflow-y: auto; font-size: 14px; background-color: #f8f9fa;"></div>
  
  <div style="display: flex; border-top: 1px solid #ccc;">
    <input id="chatbot-input" type="text" placeholder="Ask about students, rooms..." 
           style="flex: 1; border: none; padding: 10px; outline: none;">
    <button id="chatbot-send" 
            style="background-color: #007bff; color: white; border: none; padding: 10px 15px; cursor: pointer;">
      Send
    </button>
  </div>
</div>

<!-- ================= Scripts ================= -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-select.min.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>
<script src="js/Chart.min.js"></script>
<script src="js/fileinput.js"></script>
<script src="js/chartData.js"></script>
<script src="js/main.js"></script>

<script>
const icon = document.getElementById('chatbot-icon');
const chatbot = document.getElementById('chatbot-container');
const input = document.getElementById('chatbot-input');
const send = document.getElementById('chatbot-send');
const messages = document.getElementById('chatbot-messages');

// Toggle chatbot popup
icon.addEventListener('click', () => {
  chatbot.style.display = chatbot.style.display === 'none' ? 'block' : 'none';
});

// Append messages to chat
function appendMessage(sender, text) {
  const div = document.createElement('div');
  div.innerHTML = `<b>${sender}:</b> ${text}`;
  div.style.margin = '8px 0';
  messages.appendChild(div);
  messages.scrollTop = messages.scrollHeight;
}

// Send message
send.addEventListener('click', () => {
  const msg = input.value.trim();
  if (!msg) return;
  appendMessage('You', msg);
  input.value = '';

  fetch('chatbot/chatbot_backend.php', {  // <-- Correct relative path
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ query: msg })
  })
  .then(res => {
    if (!res.ok) throw new Error('Network response not ok');
    return res.json();
  })
  .then(data => appendMessage('Bot', data.reply))
  .catch(err => {
    console.error(err);
    appendMessage('Bot', '⚠️ Error connecting to server.');
  });
});
</script>

</body>
</html>
