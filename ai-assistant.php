<?php
$responseText = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $question = $_POST["question"];

  // DB Setup
  $pdo = new PDO("mysql:host=localhost;dbname=monefy", "root", "");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Replace with actual user ID logic later
  $userId = 1;

  // Get transactions + join with categories
  $stmt = $pdo->prepare("
    SELECT t.amount, t.transaction_date, c.name as category_name
    FROM transactions t
    JOIN categories c ON t.category_id = c.category_id
    WHERE t.user_id = ? AND MONTH(t.transaction_date) = 4
  ");
  $stmt->execute([$userId]);
  $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Format prompt
  $formatted = "User's transactions for April:\n";
  foreach ($transactions as $tx) {
    $formatted .= "- {$tx['transaction_date']}: KES {$tx['amount']} on {$tx['category_name']}\n";
  }

  $fullPrompt = $formatted . "\n" . $question;

  // DeepSeek via /chat
  $body = json_encode([
    "model" => "deepseek-r1:1.5bb",
    "messages" => [
      ["role" => "user", "content" => $fullPrompt]
    ],
    "stream" => false
  ]);

  $ch = curl_init("http://localhost:11434/api/chat");
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
  curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
  $response = curl_exec($ch);
  curl_close($ch);

  $json = json_decode($response, true);
  $responseText = $json["message"]["content"] ?? "No response from AI.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Monefy AI Assistant</title>
  <style>
    body { font-family: sans-serif; padding: 20px; }
    textarea { width: 100%; height: 100px; margin-top: 10px; }
    .response { border: 1px solid #ccc; padding: 10px; margin-top: 20px; white-space: pre-wrap; }
  </style>
</head>
<body>
  <h2>Ask the AI about your expenses</h2>
  <form method="POST">
    <label for="question">Your question:</label>
    <textarea name="question" required placeholder="e.g. Summarize my April expenses"><?php echo $_POST['question'] ?? ''; ?></textarea>
    <button type="submit">Ask AI</button>
  </form>

  <?php if ($responseText): ?>
    <div class="response">
      <strong>AI Response:</strong><br>
      <?php echo htmlspecialchars($responseText); ?>
    </div>
  <?php endif; ?>
</body>
</html>
