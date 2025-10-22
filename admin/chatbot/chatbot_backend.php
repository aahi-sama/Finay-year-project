<?php
header('Content-Type: application/json');

// ===============================
// 🧩 Database Connection
// ===============================
$mysqli = new mysqli("localhost", "root", "", "hostel");
if ($mysqli->connect_error) {
    echo json_encode(['reply' => '⚠️ Database connection failed: ' . $mysqli->connect_error]);
    exit;
}

// ===============================
// 🧠 Helper Functions (Basic NLP + Algorithms)
// ===============================

// Normalize text (remove symbols, lowercase)
function normalize($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s]/', ' ', $text);
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

// Tokenize sentence
function tokenize($text) {
    return explode(' ', normalize($text));
}

// Create term-frequency vector
function termFreqVector($tokens, $vocab) {
    $vec = array_fill(0, count($vocab), 0.0);
    $counts = array_count_values($tokens);
    foreach ($vocab as $i => $term) {
        if (isset($counts[$term])) $vec[$i] = $counts[$term];
    }
    return $vec;
}

// Cosine similarity calculation
function cosine($v1, $v2) {
    $dot = 0.0; $n1 = 0.0; $n2 = 0.0;
    for ($i = 0; $i < count($v1); $i++) {
        $dot += $v1[$i] * $v2[$i];
        $n1 += $v1[$i] ** 2;
        $n2 += $v2[$i] ** 2;
    }
    if ($n1 == 0 || $n2 == 0) return 0.0;
    return $dot / (sqrt($n1) * sqrt($n2));
}

// Complaint Trend Analysis
function complaint_trend($mysqli) {
    $sql = "SELECT DATE(complaintDate) AS date, COUNT(*) AS total 
            FROM complaints GROUP BY DATE(complaintDate) 
            ORDER BY date DESC LIMIT 7";
    $res = $mysqli->query($sql);
    if (!$res || $res->num_rows == 0) return "No complaint trend data found.";
    $trend = "📈 Complaint Trend (Last 7 Days):\n";
    while ($r = $res->fetch_assoc()) {
        $trend .= "{$r['date']} → {$r['total']} complaints\n";
    }
    return $trend;
}

// Complaint Clustering (Keyword-based)
function cluster_complaints($mysqli) {
    $res = $mysqli->query("SELECT complaintDetails FROM complaints");
    if (!$res || $res->num_rows == 0) return "No complaint data found.";
    $data = "";
    while ($r = $res->fetch_assoc()) {
        $data .= " " . strtolower($r['complaintDetails']);
    }

    $keywords = ['water', 'electric', 'wifi', 'food', 'dirty', 'noise', 'fan', 'light'];
    $counts = [];
    foreach ($keywords as $word) {
        $counts[$word] = substr_count($data, $word);
    }

    arsort($counts);
    $result = "🧩 Complaint Clusters:\n";
    foreach ($counts as $k => $v) {
        $result .= ucfirst($k) . " issues: {$v}\n";
    }
    return $result;
}

// Sentiment Analysis for feedback
function sentiment_check($text) {
    $positive = ['good', 'great', 'excellent', 'clean', 'happy'];
    $negative = ['bad', 'dirty', 'poor', 'terrible', 'worst'];
    $score = 0;
    foreach ($positive as $p) if (strpos($text, $p) !== false) $score++;
    foreach ($negative as $n) if (strpos($text, $n) !== false) $score--;
    if ($score > 0) return "🙂 Positive Feedback";
    elseif ($score < 0) return "☹️ Negative Feedback";
    else return "😐 Neutral Feedback";
}

// ===============================
// 🧠 Load Intents for Matching
// ===============================
$intents = [
    "student" => "total students",
    "room" => "available rooms",
    "complaint" => "recent complaints",
    "trend" => "complaint trend",
    "cluster" => "cluster complaints",
    "feedback" => "feedback summary",
    "course" => "list courses"
];
$vocab = [];
foreach ($intents as $text) {
    foreach (tokenize($text) as $word) {
        if (!in_array($word, $vocab)) $vocab[] = $word;
    }
}
$intent_vectors = [];
foreach ($intents as $key => $text) {
    $intent_vectors[$key] = termFreqVector(tokenize($text), $vocab);
}

function detect_intent($query, $vocab, $intent_vectors) {
    $tokens = tokenize($query);
    $query_vec = termFreqVector($tokens, $vocab);
    $best_intent = 'unknown';
    $best_score = 0.0;

    foreach ($intent_vectors as $key => $vec) {
        $score = cosine($query_vec, $vec);
        if ($score > $best_score) {
            $best_score = $score;
            $best_intent = $key;
        }
    }
    if ($best_score < 0.25) $best_intent = 'unknown';
    return $best_intent;
}

// ===============================
// 💬 Handle Admin Query
// ===============================
$input = json_decode(file_get_contents('php://input'), true);
$msg = strtolower(trim($input['query'] ?? ''));
$intent = detect_intent($msg, $vocab, $intent_vectors);
$reply = "❓ Sorry, I couldn’t understand that.";

// ===============================
// ⚙️ Handle Intents
// ===============================
switch ($intent) {
    case "student":
        $result = $mysqli->query("SELECT COUNT(*) AS total FROM registration");
        $row = $result->fetch_assoc();
        $reply = "🎓 Total registered students: " . $row['total'];
        break;

    case "room":
        $result = $mysqli->query("SELECT room_no, seater, fees FROM rooms LIMIT 5");
        if ($result && $result->num_rows > 0) {
            $reply = "🏠 Available rooms:\n";
            while ($r = $result->fetch_assoc()) {
                $reply .= "• Room {$r['room_no']} ({$r['seater']} seater) - Rs {$r['fees']}\n";
            }
        } else {
            $reply = "No room data found.";
        }
        break;

    case "complaint":
        $result = $mysqli->query("SELECT complaintType, complaintStatus FROM complaints ORDER BY id DESC LIMIT 5");
        $reply = "🧾 Recent complaints:\n";
        while ($r = $result->fetch_assoc()) {
            $reply .= "- {$r['complaintType']} ({$r['complaintStatus']})\n";
        }
        break;

    case "trend":
        $reply = complaint_trend($mysqli);
        break;

    case "cluster":
        $reply = cluster_complaints($mysqli);
        break;

    case "feedback":
        $result = $mysqli->query("SELECT FeedbackMessage FROM feedback ORDER BY id DESC LIMIT 5");
        $reply = "💬 Feedback Summary:\n";
        while ($r = $result->fetch_assoc()) {
            $sent = sentiment_check(strtolower($r['FeedbackMessage']));
            $reply .= "- {$r['FeedbackMessage']} → {$sent}\n";
        }
        break;

    case "course":
        $result = $mysqli->query("SELECT course_sn, course_fn FROM courses");
        $reply = "🎓 Available Courses:\n";
        while ($r = $result->fetch_assoc()) {
            $reply .= "- {$r['course_sn']} ({$r['course_fn']})\n";
        }
        break;

    default:
        $reply = "💡 I couldn’t understand. Try typing:\n
- total students\n
- available rooms\n
- recent complaints\n
- complaint trend\n
- cluster complaints\n
- feedback summary";
        break;
}

// ===============================
// 🪵 Log the Chat
// ===============================
if ($msg !== '') {
    $stmt = $mysqli->prepare("INSERT INTO chatbot_logs (query_text, intent_key, response_text) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param('sss', $msg, $intent, $reply);
        $stmt->execute();
        $stmt->close();
    }
}

// ===============================
// 📤 Send Reply Back to JS
// ===============================
echo json_encode(['reply' => nl2br($reply)]);
exit;
?>
