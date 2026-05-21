<?php
/**
 * DB Migration: Create table for FAQs Feature and seed initial FAQs
 * Run once: http://localhost/hbh-website/Website/admin-hbh/migrate_faqs.php
 */
require_once 'includes/config.php';
if (php_sapi_name() !== 'cli') {
    require_once 'includes/auth.php';
    check_login();
}

try {
    // 1. Create FAQs Table
    $sql = "CREATE TABLE IF NOT EXISTS `faqs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `question` TEXT NOT NULL,
        `answer` TEXT NOT NULL,
        `position` INT DEFAULT 0,
        `status` ENUM('Active', 'Inactive') DEFAULT 'Active',
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "<h2>Running DB Migrations for FAQs Feature...</h2>";
    echo "<p style='color:green'>✔ OK: FAQs table created successfully.</p>";

    // 2. Seed default data if empty
    $count = $pdo->query("SELECT COUNT(*) FROM faqs")->fetchColumn();
    if ($count == 0) {
        $seed_faqs = [
            [
                'question' => 'How do I start searching for a property in Dubai?',
                'answer' => '<p>You can start by browsing our curated listings or by contacting one of our agents via WhatsApp. We\'ll help you narrow down locations based on your lifestyle and investment goals.</p>',
                'position' => 1
            ],
            [
                'question' => 'What are the costs associated with buying a property?',
                'answer' => '<p>Typically, costs include a 4% DLD fee, 2% agency commission, and administrative fees. We provide a full transparency breakdown before any transaction begins.</p>',
                'position' => 2
            ],
            [
                'question' => 'Can non-residents buy property in Dubai?',
                'answer' => '<p>Yes, Dubai is an open market. Non-residents can buy property in designated "Freehold" areas. You can even qualify for a residency visa depending on the investment value.</p>',
                'position' => 3
            ],
            [
                'question' => 'What exactly is an "Off-plan" property?',
                'answer' => '<p>Off-plan refers to properties that are still under construction. These often come with attractive post-handover payment plans and the potential for high capital appreciation.</p>',
                'position' => 4
            ],
            [
                'question' => 'How does the mortgage process work for expats?',
                'answer' => '<p>Expats can get mortgages for up to 75-80% of the property value. We work with leading banks to ensure you get the best interest rates and a smooth approval process.</p>',
                'position' => 5
            ],
            [
                'question' => 'What documents do I need for a property transaction?',
                'answer' => '<p>Initially, all you need is a valid Passport and a down payment. If you are a resident, your Emirates ID will also be required for official registration.</p>',
                'position' => 6
            ],
            [
                'question' => 'Do you provide property management services?',
                'answer' => '<p>Absolutely. From finding tenants to handling maintenance and legal documentation, our management team ensures your investment is hassle-free.</p>',
                'position' => 7
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO faqs (question, answer, position, status) VALUES (?, ?, ?, 'Active')");
        foreach ($seed_faqs as $faq) {
            $stmt->execute([$faq['question'], $faq['answer'], $faq['position']]);
        }
        echo "<p style='color:green'>✔ OK: 7 initial FAQs seeded successfully.</p>";
    } else {
        echo "<p style='color:blue'>ℹ Info: FAQs table already contains data. Seeding skipped.</p>";
    }

} catch (PDOException $e) {
    echo "<h2>Running DB Migrations for FAQs Feature...</h2>";
    echo "<p style='color:red'>✘ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
echo "<br><strong>Done!</strong> Database configuration completed.";
?>
