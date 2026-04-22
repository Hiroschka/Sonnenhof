<?php
// This is a temporary demo data insertion script
// Run it once, then delete it
session_start();
require_once '../includes/config.php';

if (!isset($_GET['confirm'])) {
    echo "This script will add 4-5 demo testimonials. Add ?confirm=1 to the URL to proceed.";
    exit;
}

$demoTestimonials = [
    [
        'name' => 'Maria Schmidt',
        'role' => 'Mutter von Leon (9 Jahre)',
        'content' => 'Die Reittherapie bei Sonnenhof hat Leon unglaublich geholfen. Er ist viel offener geworden und das Vertrauen zu den Pferden hat sein Selbstbewusstsein gestärkt.',
        'image' => 'https://via.placeholder.com/600x400?text=Testimonial+1',
        'order' => 0,
        'is_published' => 1
    ],
    [
        'name' => 'Dr. Peter Müller',
        'role' => 'Therapeut',
        'content' => 'Ich empfehle Sonnenhof gerne meinen Patienten. Die professionelle und einfühlsame Betreuung hat bei vielen Kindern beeindruckende Fortschritte gebracht.',
        'image' => 'https://via.placeholder.com/600x400?text=Testimonial+2',
        'order' => 1,
        'is_published' => 1
    ],
    [
        'name' => 'Anna Weber',
        'role' => 'Eltern eines Kindes mit ADHS',
        'content' => 'Wir sind begeistert! Nicht nur die therapeutische Betreuung ist exzellent, sondern auch der respektvolle Umgang mit den Pferden lehrt unseren Sohn viel.',
        'image' => 'https://via.placeholder.com/600x400?text=Testimonial+3',
        'order' => 2,
        'is_published' => 1
    ],
    [
        'name' => 'Thomas Keller',
        'role' => 'Pädagoge',
        'content' => 'Sonnenhof ist für viele Kinder der Wendepunkt. Die Kombination aus professioneller Therapie und der ganzheitlichen Arbeit mit den Pferden ist einzigartig.',
        'image' => 'https://via.placeholder.com/600x400?text=Testimonial+4',
        'order' => 3,
        'is_published' => 1
    ],
    [
        'name' => 'Claudia Bergmann',
        'role' => 'Großmutter',
        'content' => 'Mein Enkelin freut sich jede Woche auf ihren Termin. Die Mitarbeiter sind geduldig und verständnisvoll – genau das, was Sophie braucht.',
        'image' => 'https://via.placeholder.com/600x400?text=Testimonial+5',
        'order' => 4,
        'is_published' => 1
    ]
];

// First, clear existing testimonials (optional - comment out to keep existing ones)
// $pdo->query("DELETE FROM testimonials");

// Insert demo testimonials
foreach ($demoTestimonials as $testimonial) {
    $stmt = $pdo->prepare("INSERT INTO testimonials (name, role, content, image, `order`, is_published) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $testimonial['name'],
        $testimonial['role'],
        $testimonial['content'],
        $testimonial['image'],
        $testimonial['order'],
        $testimonial['is_published']
    ]);
}

echo json_encode([
    'success' => true,
    'message' => 'Demo testimonials added successfully!',
    'count' => count($demoTestimonials),
    'next' => 'You can delete this file now.'
], JSON_PRETTY_PRINT);
?>
