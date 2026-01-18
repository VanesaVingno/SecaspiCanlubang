<?php
session_start();
header('Content-Type: application/json');
require '../../config/connection.php';
require '../../config/openai.php';

// -----------------------------
// STEP 1: Read user input
// -----------------------------
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!$data || !isset($data['message'])) {
    echo json_encode(["reply" => "Tell me about your dream pet 😊 (friendly, playful, calm, etc.)"]);
    exit;
}
$userMessage = strtolower(trim($data['message']));

// -----------------------------
// STEP 2: Fetch adoptable animals
// -----------------------------
$query = "SELECT * FROM animal WHERE status='Adoptable'";
$result = mysqli_query($conn, $query);
$animals = [];
while ($row = mysqli_fetch_assoc($result)) {
    $animals[] = $row;
}
if (count($animals) == 0) {
    echo json_encode(["reply" => "No adoptable pets found right now 😔"]);
    exit;
}
$animalJSON = json_encode($animals, JSON_UNESCAPED_SLASHES);

// -----------------------------
// STEP 3: Save or update user preferences
// -----------------------------
if (!isset($_SESSION['user_preferences'])) {
    $_SESSION['user_preferences'] = '';
}
if (stripos($userMessage, 'show') === false && stripos($userMessage, 'more') === false) {
    $_SESSION['user_preferences'] = $userMessage; // save or replace
}

// -----------------------------
// STEP 4: If user mentions a pet name → show details instantly
// -----------------------------
foreach ($animals as $pet) {
    if (stripos($userMessage, strtolower($pet['animalName'])) !== false) {

        $reply = "
        <p>You're going to love <strong>{$pet['animalName']}</strong> 💕</p>
        <div style='width:100%; max-width:480px; border:1px solid #ddd; border-radius:10px; padding:12px; background:#fff; margin-top:6px;'>
            <h3 style='margin:0 0 6px 0; color:#36b9cc;'>{$pet['animalName']}</h3>
            <p><strong>Species:</strong> {$pet['species']}</p>
            <p><strong>Gender:</strong> {$pet['gender']}</p>
            <p><strong>Age:</strong> {$pet['age']}</p>
            <p><strong>Personality:</strong> {$pet['personality']}</p>
            <a href='https://secaspicanlubang.com/app/views/User/Adoption/adopt.php?animalId={$pet['animalId']}'
                style='display:inline-block; margin-top:8px; padding:6px 14px; background:#36b9cc; color:#fff; border-radius:6px; text-decoration:none; font-weight:bold;'>
                Adopt Me!
            </a>
        </div>
        ";

        unset($_SESSION['last_recommended_pet']);
        unset($_SESSION['waiting_for_pet_choice']);
        unset($_SESSION['personality_matches']);

        echo json_encode(["reply" => $reply]);
        exit;
    }
}

// -----------------------------
// STEP 5: Handle "show me more" requests
// -----------------------------
$extraNote = "";
if (isset($_SESSION['personality_matches']) && stripos($userMessage, 'more') !== false) {
    $shown = array_column($_SESSION['personality_matches'], 'animalId');
    $remaining = array_filter($animals, fn($a) => !in_array($a['animalId'], $shown));

    if (empty($remaining)) {
        echo json_encode(["reply" => "You've seen all available pets for now 😊"]);
        exit;
    }

    $animalJSON = json_encode(array_values($remaining), JSON_UNESCAPED_SLASHES);
    $extraNote = "(User asked for more pets matching their preferences.)";
}

// -----------------------------
// STEP 6: Combine memory + current message
// -----------------------------
$combinedMessage = trim($_SESSION['user_preferences'] . ' ' . $userMessage . ' ' . $extraNote);

// -----------------------------
// STEP 7: Call OpenAI API (LLM)
// -----------------------------
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.openai.com/v1/chat/completions",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_TIMEOUT => 15, // ⏱ Timeout after 15 seconds
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer $OPENAI_API_KEY"
    ],
    CURLOPT_POSTFIELDS => json_encode([
        "model" => "gpt-4o-mini",
        "messages" => [
            [
                "role" => "system",
                "content" => "
You are a warm, friendly, and expressive pet match assistant 🐾.
Your role: suggest 3–6 adoptable pets based on the user's stated preferences and the provided list.

Guidelines:
- ONLY suggest pets from this list:
$animalJSON
- Use both the user's past and current messages for matching.
- Be conversational, warm, and natural.
- Highlight pet names with <strong>.
- Add <br> between sentences for readability.
- At the end, ask which pet the user wants to know more about.
- Do NOT invent pets not in the list.
- Example style:
  \"Ay, perfect! Dahil gusto mo ng gentle at sweet na kasama, baka magustuhan mo sina <strong>Coco</strong>, <strong>Choco</strong>, at <strong>Luna</strong>!<br>
  Si Coco ay energetic at cuddly, si Choco ay loyal, at si Luna ay kalmado at affectionate.<br>
  Sino sa kanila gusto mong makita muna?\"
"
            ],
            [
                "role" => "user",
                "content" => $combinedMessage
            ]
        ]
    ])
]);

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$curlError = curl_error($curl);
curl_close($curl);

// -----------------------------
// STEP 8: AI Response Handling + Fallback
// -----------------------------
if (!$response || $httpCode !== 200) {
    // 💡 Fallback: If AI failed, suggest random 3 pets
    shuffle($animals);
    $fallback = array_slice($animals, 0, 3);

    $reply = "Hmm, medyo busy ang AI ngayon 😅 pero huwag mag-alala!<br>Base sa mga available pets, baka magustuhan mo sina:<br><br>";
    foreach ($fallback as $f) {
        $reply .= "<strong>{$f['animalName']}</strong> – {$f['personality']}<br>";
    }
    $reply .= "<br>Sino sa kanila gusto mong makita muna? 🐶🐱";

    echo json_encode(["reply" => $reply]);
    exit;
}

// -----------------------------
// STEP 9: Normal AI Response
// -----------------------------
$data = json_decode($response, true);
$reply = trim($data["choices"][0]["message"]["content"] ?? "");

// Fallback if AI gives empty text
if (empty($reply)) {
    shuffle($animals);
    $fallback = array_slice($animals, 0, 3);
    $reply = "I might have lost my connection 😅 pero tingnan mo ito:<br>";
    foreach ($fallback as $f) {
        $reply .= "<strong>{$f['animalName']}</strong> – {$f['personality']}<br>";
    }
    $reply .= "<br>Gusto mo bang makita ang isa sa kanila?";
}

// -----------------------------
// STEP 10: Save mentioned pets
// -----------------------------
$mentioned = [];
foreach ($animals as $animal) {
    if (stripos($reply, $animal['animalName']) !== false) {
        $mentioned[] = $animal;
    }
}
if (!empty($mentioned)) {
    $_SESSION['personality_matches'] = $mentioned;
}

echo json_encode(["reply" => $reply]);
exit;
?>
