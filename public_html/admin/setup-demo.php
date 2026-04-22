<?php
session_start();
require_once '../includes/config.php';

// Check for authorization token (simple security)
$token = $_GET['token'] ?? $_POST['token'] ?? null;
$correctToken = 'setup_' . md5('sonnenhof_demo_2026');

if ($token !== $correctToken) {
    die('<h1>Unauthorized</h1><p>Invalid access token.</p>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_demo') {
    $demoTestimonials = [
        [
            'name' => 'Maria Schmidt',
            'role' => 'Mutter von Leon (9 Jahre)',
            'content' => 'Die Reittherapie bei Sonnenhof hat Leon unglaublich geholfen. Er ist viel offener geworden und das Vertrauen zu den Pferden hat sein Selbstbewusstsein gestärkt.',
            'image_url' => 'https://via.placeholder.com/600x400?text=Testimonial+1',
            'order' => 0,
        ],
        [
            'name' => 'Dr. Peter Müller',
            'role' => 'Therapeut',
            'content' => 'Ich empfehle Sonnenhof gerne meinen Patienten. Die professionelle und einfühlsame Betreuung hat bei vielen Kindern beeindruckende Fortschritte gebracht.',
            'image_url' => 'https://via.placeholder.com/600x400?text=Testimonial+2',
            'order' => 1,
        ],
        [
            'name' => 'Anna Weber',
            'role' => 'Eltern eines Kindes mit ADHS',
            'content' => 'Wir sind begeistert! Nicht nur die therapeutische Betreuung ist exzellent, sondern auch der respektvolle Umgang mit den Pferden lehrt unseren Sohn viel.',
            'image_url' => 'https://via.placeholder.com/600x400?text=Testimonial+3',
            'order' => 2,
        ],
        [
            'name' => 'Thomas Keller',
            'role' => 'Pädagoge',
            'content' => 'Sonnenhof ist für viele Kinder der Wendepunkt. Die Kombination aus professioneller Therapie und der ganzheitlichen Arbeit mit den Pferden ist einzigartig.',
            'image_url' => 'https://via.placeholder.com/600x400?text=Testimonial+4',
            'order' => 3,
        ],
        [
            'name' => 'Claudia Bergmann',
            'role' => 'Großmutter',
            'content' => 'Mein Enkelin freut sich jede Woche auf ihren Termin. Die Mitarbeiter sind geduldig und verständnisvoll – genau das, was Sophie braucht.',
            'image_url' => 'https://via.placeholder.com/600x400?text=Testimonial+5',
            'order' => 4,
        ]
    ];

    $inserted = 0;
    foreach ($demoTestimonials as $testimonial) {
        $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, content, image_url, `order`, is_published) VALUES (?, ?, ?, ?, ?, 1)");
        if ($stmt->execute([
            $testimonial['name'],
            $testimonial['role'],
            $testimonial['content'],
            $testimonial['image_url'],
            $testimonial['order']
        ])) {
            $inserted++;
        }
    }
    
    $success = true;
    $message = "✓ $inserted demo testimonials added successfully!";
}
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Demo Data</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 3rem auto; padding: 2rem; background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h1 { color: #5a7c3c; margin-bottom: 1rem; }
        .success { background-color: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; }
        .info { background-color: #e7f3ff; color: #004085; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; }
        .warning { background-color: #fff3cd; color: #856404; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem; }
        button { background-color: #5a7c3c; color: white; padding: 0.75rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; }
        button:hover { background-color: #4a6c2c; }
        a { color: #5a7c3c; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🐴 Sonnenhof Demo Setup</h1>
        
        <?php if (isset($success)): ?>
            <div class="success"><strong>Success!</strong> <?php echo $message; ?></div>
            <p>Your carousel on the homepage should now display 5 demo testimonials.</p>
            <p><a href="../../index.html">← View homepage</a></p>
        <?php else: ?>
            <div class="info">
                <strong>Demo Testimonials Setup</strong>
                <p>This will populate your carousel with 5 realistic demo testimonials.</p>
            </div>
            
            <div class="warning">
                <strong>Note:</strong> These are placeholder images. For production, replace image URLs with real photos.
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="add_demo">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($correctToken); ?>">
                <button type="submit">Add Demo Testimonials</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
