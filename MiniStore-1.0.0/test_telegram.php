<?php
// ── test_telegram.php ─────────────────────────────────────────────────────────
$telegramToken = "8534570497:AAHKCumDR9qJYOPWIret11swwmEtR0sY-jU"; // 👈 paste your token here

echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green} .err{color:red} .box{background:#f5f5f5;padding:15px;border-radius:8px;margin:10px 0;}</style>";
echo "<h2>🤖 Telegram Debug</h2>";

// ── Step 1: Verify token ──────────────────────────────────────────────────────
$ch = curl_init("https://api.telegram.org/bot{$telegramToken}/getMe");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$res  = json_decode(curl_exec($ch), true);
curl_close($ch);

if (!$res['ok']) {
    echo "<p class='err'>❌ Token is invalid! Get a new one from @BotFather → /revoke</p>";
    exit;
}
echo "<p class='ok'>✅ Bot: <b>" . $res['result']['first_name'] . "</b> (@" . $res['result']['username'] . ")</p>";

// ── Step 2: Get ALL updates to find your real Chat ID ────────────────────────
echo "<h3>🔍 Finding your Chat ID automatically...</h3>";
echo "<p>First, <b>send any message in your Telegram group right now</b>, then refresh this page.</p>";

$ch = curl_init("https://api.telegram.org/bot{$telegramToken}/getUpdates?limit=20");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$updates = json_decode(curl_exec($ch), true);
curl_close($ch);

if (empty($updates['result'])) {
    echo "<div class='box'>";
    echo "<p class='err'>⚠️ No messages found yet!</p>";
    echo "<p>Do these steps:</p>";
    echo "<ol>
        <li>Go to your Telegram group</li>
        <li>Make sure your bot is added to the group</li>
        <li>Make your bot an <b>Admin</b> in the group</li>
        <li>Send any message like 'hello' in the group</li>
        <li>Come back and <b>refresh this page</b></li>
    </ol>";
    echo "</div>";
} else {
    echo "<div class='box'>";
    echo "<p class='ok'>✅ Found messages! Here are all your Chat IDs:</p><br>";
    
    $foundChats = [];
    foreach ($updates['result'] as $update) {
        $msg = $update['message'] 
            ?? $update['my_chat_member'] 
            ?? $update['channel_post'] 
            ?? null;
        
        if ($msg && isset($msg['chat'])) {
            $chat   = $msg['chat'];
            $chatId = $chat['id'];
            
            if (!in_array($chatId, $foundChats)) {
                $foundChats[] = $chatId;
                $type  = $chat['type']  ?? 'unknown';
                $title = $chat['title'] ?? ($chat['first_name'] ?? 'Private');
                
                echo "<div style='border:2px solid #0d6efd;border-radius:8px;padding:12px;margin-bottom:10px;'>";
                echo "<b>Type:</b> $type<br>";
                echo "<b>Name:</b> $title<br>";
                echo "<b style='font-size:1.2rem'>Chat ID: <code style='background:#fff3cd;padding:3px 8px;border-radius:4px;'>$chatId</code></b><br><br>";
                
                // Try sending test message
                $ch = curl_init("https://api.telegram.org/bot{$telegramToken}/sendMessage");
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
                    'chat_id'    => $chatId,
                    'text'       => "✅ MiniStore Bot is working!\nChat ID: `$chatId`",
                    'parse_mode' => 'Markdown'
                ]));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                $sendRes = json_decode(curl_exec($ch), true);
                curl_close($ch);
                
                if ($sendRes['ok']) {
                    echo "<span class='ok'><b>✅ Test message sent! Check your Telegram now.</b></span><br>";
                    echo "<span style='color:green;font-size:1.1rem'>👆 Copy this Chat ID and paste it in cart.php!</span>";
                } else {
                    echo "<span class='err'>❌ Send failed: " . $sendRes['description'] . "</span>";
                    if (strpos($sendRes['description'], 'not enough rights') !== false || strpos($sendRes['description'], 'kicked') !== false) {
                        echo "<br>💡 <b>Fix:</b> Make the bot an <b>Admin</b> in your group!";
                    }
                }
                echo "</div>";
            }
        }
    }
    
    if (empty($foundChats)) {
        echo "<p class='err'>No chats found. Send a message in your group first then refresh!</p>";
    }
    echo "</div>";
}

echo "<hr><p style='color:red'>⚠️ Delete this file after testing!</p>";
?>