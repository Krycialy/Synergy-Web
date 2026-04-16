<?php
// Content Management Handler - Manages page content, products, and customizations
header('Content-Type: application/json');
include '../config.php';

// Set error reporting
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Get action from request
$action = $_GET['action'] ?? $_POST['action'] ?? '';

function ensureContentTables($conn) {
    $contentSQL = "CREATE TABLE IF NOT EXISTS page_content (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_name VARCHAR(100) NOT NULL UNIQUE,
        section_title VARCHAR(255),
        section_description LONGTEXT,
        hero_title VARCHAR(500),
        hero_subtitle VARCHAR(500),
        about_text LONGTEXT,
        custom_data JSON,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(section_name)
    )";

    $productsSQL = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        product_name VARCHAR(255) NOT NULL,
        product_description LONGTEXT,
        product_image VARCHAR(255),
        product_price DECIMAL(10,2),
        product_category VARCHAR(100),
        is_active BOOLEAN DEFAULT 1,
        display_order INT DEFAULT 0,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(is_active),
        INDEX(display_order)
    )";

    $serviceItemsSQL = "CREATE TABLE IF NOT EXISTS service_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tab_key VARCHAR(50) NOT NULL,
        item_name VARCHAR(255) NOT NULL,
        item_variant VARCHAR(255),
        item_description LONGTEXT,
        item_features LONGTEXT,
        item_image VARCHAR(255),
        item_image_2 VARCHAR(255),
        item_image_3 VARCHAR(255),
        is_active BOOLEAN DEFAULT 1,
        display_order INT DEFAULT 0,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(tab_key),
        INDEX(is_active),
        INDEX(display_order)
    )";

    $aboutSliderSQL = "CREATE TABLE IF NOT EXISTS about_slider_images (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image_path VARCHAR(255) NOT NULL,
        image_caption VARCHAR(255) NULL,
        display_order INT DEFAULT 0,
        is_active BOOLEAN DEFAULT 1,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX(is_active),
        INDEX(display_order)
    )";

    if (!$conn->query($contentSQL)) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare content table: ' . $conn->error]);
        exit;
    }

    if (!$conn->query($productsSQL)) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare products table: ' . $conn->error]);
        exit;
    }

    if (!$conn->query($serviceItemsSQL)) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare service items table: ' . $conn->error]);
        exit;
    }

    if (!$conn->query($aboutSliderSQL)) {
        echo json_encode(['success' => false, 'message' => 'Failed to prepare about slider table: ' . $conn->error]);
        exit;
    }

    // Backward compatibility for existing databases.
    $hasImage2 = $conn->query("SHOW COLUMNS FROM service_items LIKE 'item_image_2'");
    if ($hasImage2 && $hasImage2->num_rows === 0) {
        $conn->query("ALTER TABLE service_items ADD COLUMN item_image_2 VARCHAR(255) NULL AFTER item_image");
    }

    $hasImage3 = $conn->query("SHOW COLUMNS FROM service_items LIKE 'item_image_3'");
    if ($hasImage3 && $hasImage3->num_rows === 0) {
        $conn->query("ALTER TABLE service_items ADD COLUMN item_image_3 VARCHAR(255) NULL AFTER item_image_2");
    }

    $hasFeatures = $conn->query("SHOW COLUMNS FROM service_items LIKE 'item_features'");
    if ($hasFeatures && $hasFeatures->num_rows === 0) {
        $conn->query("ALTER TABLE service_items ADD COLUMN item_features LONGTEXT NULL AFTER item_description");
    }

    // Seed default template cards if table is empty (first-run experience).
    $seedCheck = $conn->query("SELECT COUNT(*) AS total FROM service_items");
    $seedCount = $seedCheck ? (int)($seedCheck->fetch_assoc()['total'] ?? 0) : 0;

    if ($seedCount === 0) {
        $defaults = [
            ['stickers', 'Vinyl Outdoor Sticker', 'Gloss Finish', 1],
            ['stickers', 'Vinyl Indoor Sticker', 'Gloss & Matte Lamination', 2],
            ['stickers', 'Clear Sticker', 'Gloss & Matte Lamination', 3],
            ['stickers', 'Photo Luminescent', 'Glow Effect', 4],
            ['stickers', 'Outdoor on Foldcote', 'Durable Material', 5],
            ['stickers', 'Frosted Sticker', 'Matte Frosted Effect', 6],
            ['stickers', 'Reflectorized Sticker', 'Reflective Finish', 7],
            ['pms', 'Matte Lamination', 'PMS Color Match', 1],
            ['pms', 'Gloss Lamination', 'PMS Color Match', 2],
            ['pms', 'On 1.5mm Sintra', 'Lightweight Substrate', 3],
            ['pms', 'On 3mm Sintra', 'Mid-Range Substrate', 4],
            ['pms', 'On 6mm Sintra', 'Heavy-Duty Substrate', 5],
            ['pms', 'On Foam Board', 'Lightweight & Rigid', 6],
            ['photopaper', 'Photopaper Gloss', 'Gloss Lamination', 1],
            ['photopaper', 'Photopaper Matte', 'Matte Lamination', 2],
            ['photopaper', 'Blacklit Gloss', 'Gloss Lamination', 3],
            ['photopaper', 'Blacklit Matte', 'Matte Lamination', 4],
            ['tarpaulin', '10oz Tarpaulin', 'Light to Medium Duty', 1],
            ['tarpaulin', '13oz Tarpaulin Gloss', 'Gloss Finish', 2],
            ['tarpaulin', '13oz Matte Tarpaulin', 'Matte Finish', 3],
            ['blockout', 'Blockout 15oz', 'Black Back', 1],
            ['blockout', 'Blockout 18oz', 'Premium Coverage', 2],
            ['blockout', 'Blockout 20oz', 'Heavy Duty', 3],
            ['blockout', 'Flex', 'Flexible Blockout', 4]
        ];

        $insertSQL = "INSERT INTO service_items (tab_key, item_name, item_variant, item_description, item_features, display_order, is_active) VALUES (?, ?, ?, '', '', ?, 1)";
        $insertStmt = $conn->prepare($insertSQL);
        if ($insertStmt) {
            foreach ($defaults as $row) {
                $tabKey = $row[0];
                $itemName = $row[1];
                $itemVariant = $row[2];
                $displayOrder = $row[3];
                $insertStmt->bind_param('sssi', $tabKey, $itemName, $itemVariant, $displayOrder);
                $insertStmt->execute();
            }
            $insertStmt->close();
        }
    }

    // Seed default page content sections if table is empty (first-run experience).
    $pageContentCheck = $conn->query("SELECT COUNT(*) AS total FROM page_content");
    $pageContentCount = $pageContentCheck ? (int)($pageContentCheck->fetch_assoc()['total'] ?? 0) : 0;

    if ($pageContentCount === 0) {
        $pageDefaults = [
            [
                'video',
                'Homepage Video',
                '',
                '',
                'Homepage video reveal content',
                '',
                json_encode([
                    'video_src' => 'public/assets/videos/SGCO.mp4',
                    'video_poster' => 'public/assets/images/synergy.png',
                    'video_description' => 'Behind the scenes video of Synergy printing services'
                ])
            ],
            [
                'about',
                'About Synergy',
                'Building partnerships that matter',
                'Your Trusted Business Partner Since 2015',
                'Synergy Business Solutions is a leading provider of innovative business services and products designed to help companies thrive in today\'s competitive landscape. With over 8 years of experience, we\'ve helped hundreds of businesses streamline their operations, increase efficiency, and achieve their goals.',
                'Our team of dedicated professionals brings together diverse expertise in technology, consulting, and business development. We believe in building long-term partnerships with our clients, understanding their unique challenges, and delivering tailored solutions that drive real results.',
                '{}'
            ],
            [
                'mission-vision',
                'Mission & Vision',
                'Our Purpose',
                '',
                '',
                '',
                json_encode([
                    'mission_title' => 'Our Mission',
                    'mission_text' => 'To empower businesses with innovative solutions and exceptional service that drive sustainable growth and success. We are committed to understanding our clients\' unique needs and delivering customized strategies that exceed expectations.',
                    'mission_points' => [
                        'Deliver exceptional value to our clients',
                        'Foster innovation and continuous improvement',
                        'Build lasting partnerships based on trust',
                        'Maintain the highest standards of integrity'
                    ],
                    'vision_title' => 'Our Vision',
                    'vision_text' => 'To be the most trusted and innovative business solutions provider globally, recognized for transforming challenges into opportunities and helping businesses achieve their full potential in an ever-evolving marketplace.',
                    'vision_points' => [
                        'Lead the industry in innovation',
                        'Expand our global reach and impact',
                        'Create sustainable value for stakeholders',
                        'Champion ethical business practices'
                    ]
                ])
            ],
            [
                'testimonials',
                'What They Think About Us',
                '',
                '',
                '',
                '',
                json_encode([
                    'items' => [
                        [
                            'name' => 'Sarah Johnson',
                            'role' => 'CEO, TechStart Inc.',
                            'quote' => 'Synergy transformed our business operations completely. Their SynergyFlow product helped us automate 80% of our manual processes, saving countless hours and significantly reducing errors. The team is professional, responsive, and truly cares about our success.',
                            'image' => ''
                        ],
                        [
                            'name' => 'Michael Chen',
                            'role' => 'Operations Director, Global Logistics',
                            'quote' => 'Working with Synergy has been a game-changer for our company. Their consulting services helped us identify key growth opportunities, and their implementation support ensured we achieved our goals. Highly recommend their services!',
                            'image' => ''
                        ],
                        [
                            'name' => 'Emma Rodriguez',
                            'role' => 'CTO, FinanceHub',
                            'quote' => 'The cloud migration project was seamless thanks to Synergy\'s expertise. They handled everything from planning to execution, and our systems are now faster, more secure, and scalable. Excellent work!',
                            'image' => ''
                        ]
                    ]
                ])
            ],
            [
                'faq',
                'Frequently Asked Questions',
                '',
                '',
                '',
                '',
                json_encode([
                    'items' => [
                        [
                            'question' => 'What types of businesses do you work with?',
                            'answer' => 'We work with businesses of all sizes across various industries, from startups to enterprise-level organizations. Our solutions are tailored to meet the specific needs of each client, whether you\'re in technology, finance, healthcare, retail, or any other sector.'
                        ],
                        [
                            'question' => 'How long does a typical project take?',
                            'answer' => 'Project timelines vary depending on scope and complexity. Small projects may take 2-4 weeks, while larger implementations can span several months. After our initial consultation, we\'ll provide you with a detailed timeline and milestones for your specific project.'
                        ],
                        [
                            'question' => 'What is your pricing model?',
                            'answer' => 'We offer flexible pricing options including fixed-price projects, time-and-materials engagements, and retainer agreements. We work with you to find a pricing model that aligns with your budget and project requirements.'
                        ],
                        [
                            'question' => 'Do you provide ongoing support after project completion?',
                            'answer' => 'Yes, we offer comprehensive post-project support including maintenance, updates, and optimization services. We\'re committed to ensuring your solutions continue to deliver value long after implementation.'
                        ],
                        [
                            'question' => 'How do you ensure data security and confidentiality?',
                            'answer' => 'Data security is paramount. We implement industry-leading security practices, maintain strict confidentiality agreements, and comply with all relevant data protection regulations including GDPR and SOC 2.'
                        ]
                    ]
                ])
            ]
        ];

        $pageContentSQL = "INSERT INTO page_content (section_name, section_title, hero_subtitle, hero_title, section_description, about_text, custom_data) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $pageContentStmt = $conn->prepare($pageContentSQL);
        if ($pageContentStmt) {
            foreach ($pageDefaults as $row) {
                $pageContentStmt->bind_param('sssssss', $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6]);
                $pageContentStmt->execute();
            }
            $pageContentStmt->close();
        }
    }

    $videoSectionCheck = $conn->query("SELECT id FROM page_content WHERE section_name = 'video' LIMIT 1");
    if ($videoSectionCheck && $videoSectionCheck->num_rows === 0) {
        $videoCustomData = json_encode([
            'video_src' => 'public/assets/videos/SGCO.mp4',
            'video_poster' => 'public/assets/images/synergy.png',
            'video_description' => 'Behind the scenes video of Synergy printing services'
        ]);
        $videoStmt = $conn->prepare("INSERT INTO page_content (section_name, section_title, section_description, hero_title, hero_subtitle, about_text, custom_data) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($videoStmt) {
            $sectionName = 'video';
            $sectionTitle = 'Homepage Video';
            $sectionDescription = 'Homepage video reveal content';
            $heroTitle = '';
            $heroSubtitle = '';
            $aboutText = '';
            $videoStmt->bind_param('sssssss', $sectionName, $sectionTitle, $sectionDescription, $heroTitle, $heroSubtitle, $aboutText, $videoCustomData);
            $videoStmt->execute();
            $videoStmt->close();
        }
    }
}

ensureContentTables($conn);

if ($action === 'get-about-slider') {
    $result = $conn->query("SELECT id, image_path, image_caption, display_order FROM about_slider_images WHERE is_active = 1 ORDER BY display_order ASC, id ASC");
    $images = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    echo json_encode(['success' => true, 'data' => $images]);
    exit;
}

if ($action === 'add-about-slider-image' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $imagePath = trim($_POST['image_path'] ?? '');
    $imageCaption = trim($_POST['image_caption'] ?? '');

    if ($imagePath === '') {
        echo json_encode(['success' => false, 'message' => 'Image path is required']);
        exit;
    }

    $orderResult = $conn->query("SELECT COALESCE(MAX(display_order), -1) AS max_order FROM about_slider_images WHERE is_active = 1");
    $nextOrder = 0;
    if ($orderResult) {
        $row = $orderResult->fetch_assoc();
        $nextOrder = ((int)($row['max_order'] ?? -1)) + 1;
    }

    $sql = "INSERT INTO about_slider_images (image_path, image_caption, display_order, is_active) VALUES (?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    $captionValue = $imageCaption !== '' ? $imageCaption : null;
    $stmt->bind_param('ssi', $imagePath, $captionValue, $nextOrder);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Slider image added', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

if ($action === 'update-about-slider-image' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $imageCaption = trim($_POST['image_caption'] ?? '');

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Image ID is required']);
        exit;
    }

    $sql = "UPDATE about_slider_images SET image_caption = ? WHERE id = ? AND is_active = 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }

    $captionValue = $imageCaption !== '' ? $imageCaption : null;
    $stmt->bind_param('si', $captionValue, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Slider image updated']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

if ($action === 'reorder-about-slider-images' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $imagesJson = $_POST['images'] ?? '[]';
    $images = json_decode($imagesJson, true);

    if (!is_array($images)) {
        echo json_encode(['success' => false, 'message' => 'Invalid slider image payload']);
        exit;
    }

    $conn->begin_transaction();

    try {
        $sql = "UPDATE about_slider_images SET display_order = ?, image_caption = ? WHERE id = ? AND is_active = 1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception('Database error: ' . $conn->error);
        }

        foreach ($images as $index => $imageItem) {
            $id = (int)($imageItem['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }
            $caption = trim((string)($imageItem['image_caption'] ?? ''));
            $captionValue = $caption !== '' ? $caption : null;
            $displayOrder = (int)$index;
            $stmt->bind_param('isi', $displayOrder, $captionValue, $id);
            if (!$stmt->execute()) {
                throw new Exception($stmt->error);
            }
        }

        $stmt->close();
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Slider order updated']);
    } catch (Exception $ex) {
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => $ex->getMessage()]);
    }
    exit;
}

if ($action === 'delete-about-slider-image' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Image ID is required']);
        exit;
    }

    $pathStmt = $conn->prepare("SELECT image_path FROM about_slider_images WHERE id = ? LIMIT 1");
    if ($pathStmt) {
        $pathStmt->bind_param('i', $id);
        $pathStmt->execute();
        $pathResult = $pathStmt->get_result();
        $pathRow = $pathResult ? $pathResult->fetch_assoc() : null;
        $pathStmt->close();

        $imagePath = $pathRow['image_path'] ?? '';
        if ($imagePath && strpos($imagePath, 'public/assets/images/products/') === 0) {
            $fullPath = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $imagePath);
            if ($fullPath && is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    $stmt = $conn->prepare("UPDATE about_slider_images SET is_active = 0 WHERE id = ?");
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Slider image deleted']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Get all page content
if ($action === 'get-content') {
    $section = $_GET['section'] ?? '';
    
    if ($section) {
        $sql = "SELECT * FROM page_content WHERE section_name = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param('s', $section);
        $stmt->execute();
        $result = $stmt->get_result();
        $content = $result->fetch_assoc();
        $stmt->close();
        
        echo json_encode(['success' => true, 'data' => $content]);
    } else {
        $result = $conn->query("SELECT * FROM page_content");
        $content = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        
        echo json_encode(['success' => true, 'data' => $content]);
    }
    exit;
}

// Update page content
if ($action === 'update-content' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_name = $_POST['section_name'] ?? '';
    $section_title = $_POST['section_title'] ?? '';
    $section_description = $_POST['section_description'] ?? '';
    $hero_title = $_POST['hero_title'] ?? '';
    $hero_subtitle = $_POST['hero_subtitle'] ?? '';
    $about_text = $_POST['about_text'] ?? '';
    $custom_data = $_POST['custom_data'] ?? '';

    if ($custom_data === '') {
        $custom_data = null;
    } else {
        json_decode($custom_data, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['success' => false, 'message' => 'Invalid custom data JSON']);
            exit;
        }
    }
    
    if (!$section_name) {
        echo json_encode(['success' => false, 'message' => 'Section name is required']);
        exit;
    }
    
    // Check if section exists
    $check_sql = "SELECT id FROM page_content WHERE section_name = ?";
    $check_stmt = $conn->prepare($check_sql);
    if (!$check_stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $check_stmt->bind_param('s', $section_name);
    $check_stmt->execute();
    $exists = $check_stmt->get_result()->num_rows > 0;
    $check_stmt->close();
    
    if ($exists) {
        // Update existing
        $sql = "UPDATE page_content SET section_title = ?, section_description = ?, hero_title = ?, hero_subtitle = ?, about_text = ?, custom_data = ? WHERE section_name = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param('sssssss', $section_title, $section_description, $hero_title, $hero_subtitle, $about_text, $custom_data, $section_name);
    } else {
        // Insert new
        $sql = "INSERT INTO page_content (section_name, section_title, section_description, hero_title, hero_subtitle, about_text, custom_data) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param('sssssss', $section_name, $section_title, $section_description, $hero_title, $hero_subtitle, $about_text, $custom_data);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Content updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Get all products
if ($action === 'get-products') {
    $sql = "SELECT * FROM products WHERE is_active = 1 ORDER BY display_order ASC, created_at DESC";
    $result = $conn->query($sql);
    $products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    
    echo json_encode(['success' => true, 'data' => $products]);
    exit;
}

// Get all products (including inactive - for admin only)
if ($action === 'get-all-products') {
    $sql = "SELECT * FROM products ORDER BY display_order ASC, created_at DESC";
    $result = $conn->query($sql);
    $products = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    
    echo json_encode(['success' => true, 'data' => $products]);
    exit;
}

// Add new product
if ($action === 'add-product' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'] ?? '';
    $product_description = $_POST['product_description'] ?? '';
    $product_price = $_POST['product_price'] ?? 0;
    $product_category = $_POST['product_category'] ?? '';
    $product_image = $_POST['product_image'] ?? '';
    $display_order = $_POST['display_order'] ?? 0;
    
    if (!$product_name) {
        echo json_encode(['success' => false, 'message' => 'Product name is required']);
        exit;
    }
    
    $sql = "INSERT INTO products (product_name, product_description, product_price, product_category, product_image, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('ssdssi', $product_name, $product_description, $product_price, $product_category, $product_image, $display_order);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added successfully', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Get service items (optionally by tab)
if ($action === 'get-service-items') {
    $tabKey = $_GET['tab_key'] ?? '';

    if ($tabKey) {
        $sql = "SELECT * FROM service_items WHERE is_active = 1 AND tab_key = ? ORDER BY display_order ASC, created_at DESC";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
            exit;
        }
        $stmt->bind_param('s', $tabKey);
        $stmt->execute();
        $result = $stmt->get_result();
        $items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
    } else {
        $result = $conn->query("SELECT * FROM service_items WHERE is_active = 1 ORDER BY tab_key ASC, display_order ASC, created_at DESC");
        $items = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    echo json_encode(['success' => true, 'data' => $items]);
    exit;
}

// Add service item
if ($action === 'add-service-item' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $tabKey = $_POST['tab_key'] ?? '';
    $itemName = $_POST['item_name'] ?? '';
    $itemVariant = $_POST['item_variant'] ?? '';
    $itemDescription = $_POST['item_description'] ?? '';
    $itemFeatures = $_POST['item_features'] ?? '';
    $itemImage = $_POST['item_image'] ?? '';
    $itemImage2 = $_POST['item_image_2'] ?? '';
    $itemImage3 = $_POST['item_image_3'] ?? '';
    $displayOrder = $_POST['display_order'] ?? 0;

    if (!$tabKey || !$itemName) {
        echo json_encode(['success' => false, 'message' => 'Tab and item name are required']);
        exit;
    }

    $sql = "INSERT INTO service_items (tab_key, item_name, item_variant, item_description, item_features, item_image, item_image_2, item_image_3, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('ssssssssi', $tabKey, $itemName, $itemVariant, $itemDescription, $itemFeatures, $itemImage, $itemImage2, $itemImage3, $displayOrder);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Service item added successfully', 'id' => $conn->insert_id]);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Update service item
if ($action === 'update-service-item' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $tabKey = $_POST['tab_key'] ?? '';
    $itemName = $_POST['item_name'] ?? '';
    $itemVariant = $_POST['item_variant'] ?? '';
    $itemDescription = $_POST['item_description'] ?? '';
    $itemFeatures = $_POST['item_features'] ?? '';
    $itemImage = $_POST['item_image'] ?? '';
    $itemImage2 = $_POST['item_image_2'] ?? '';
    $itemImage3 = $_POST['item_image_3'] ?? '';
    $displayOrder = $_POST['display_order'] ?? 0;

    if (!$id || !$tabKey || !$itemName) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }

    $sql = "UPDATE service_items SET tab_key = ?, item_name = ?, item_variant = ?, item_description = ?, item_features = ?, item_image = ?, item_image_2 = ?, item_image_3 = ?, display_order = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('ssssssssii', $tabKey, $itemName, $itemVariant, $itemDescription, $itemFeatures, $itemImage, $itemImage2, $itemImage3, $displayOrder, $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Service item updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Delete service item
if ($action === 'delete-service-item' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Service item ID is required']);
        exit;
    }

    $sql = "UPDATE service_items SET is_active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('i', $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Service item deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Update product
if ($action === 'update-product' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $product_name = $_POST['product_name'] ?? '';
    $product_description = $_POST['product_description'] ?? '';
    $product_price = $_POST['product_price'] ?? 0;
    $product_category = $_POST['product_category'] ?? '';
    $product_image = $_POST['product_image'] ?? '';
    $display_order = $_POST['display_order'] ?? 0;
    
    if (!$id || !$product_name) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields']);
        exit;
    }
    
    $sql = "UPDATE products SET product_name = ?, product_description = ?, product_price = ?, product_category = ?, product_image = ?, display_order = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('ssdssii', $product_name, $product_description, $product_price, $product_category, $product_image, $display_order, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Delete product
if ($action === 'delete-product' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    
    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required']);
        exit;
    }
    
    $sql = "UPDATE products SET is_active = 0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
        exit;
    }
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $stmt->error]);
    }
    $stmt->close();
    exit;
}

// Handle image upload
if ($action === 'upload-image' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['image'])) {
        echo json_encode(['success' => false, 'message' => 'No image file provided']);
        exit;
    }
    
    $file = $_FILES['image'];
    $upload_dir = '../../public/assets/images/products/';
    
    // Create directory if not exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $file_name = time() . '_' . basename($file['name']);
    $file_path = $upload_dir . $file_name;
    $relative_path = 'public/assets/images/products/' . $file_name;
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPEG, PNG, GIF, and WebP are allowed']);
        exit;
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit']);
        exit;
    }
    
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        echo json_encode(['success' => true, 'message' => 'Image uploaded successfully', 'path' => $relative_path]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
    }
    exit;
}

// Handle video upload
if ($action === 'upload-video' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['video'])) {
        echo json_encode(['success' => false, 'message' => 'No video file provided']);
        exit;
    }

    $file = $_FILES['video'];

    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'Upload failed: file exceeds server upload_max_filesize limit.',
        UPLOAD_ERR_FORM_SIZE => 'Upload failed: file exceeds form MAX_FILE_SIZE limit.',
        UPLOAD_ERR_PARTIAL => 'Upload failed: file was only partially uploaded.',
        UPLOAD_ERR_NO_FILE => 'Upload failed: no file selected.',
        UPLOAD_ERR_NO_TMP_DIR => 'Upload failed: missing temporary folder on server.',
        UPLOAD_ERR_CANT_WRITE => 'Upload failed: server could not write the file.',
        UPLOAD_ERR_EXTENSION => 'Upload failed: a PHP extension stopped the upload.'
    ];

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $errCode = (int)$file['error'];
        $message = $uploadErrors[$errCode] ?? ('Upload failed with error code ' . $errCode . '.');
        echo json_encode(['success' => false, 'message' => $message]);
        exit;
    }

    $upload_dir = '../../public/assets/videos/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $originalName = basename($file['name'] ?? 'video-upload');
    $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
    if (!$safeName) {
        $safeName = 'video-upload.mp4';
    }
    $file_name = time() . '_' . $safeName;
    $file_path = $upload_dir . $file_name;
    $relative_path = 'public/assets/videos/' . $file_name;

    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $blocked_extensions = ['php', 'phtml', 'phar', 'exe', 'bat', 'cmd', 'ps1', 'sh', 'js', 'html', 'htm'];
    if (in_array($file_extension, $blocked_extensions)) {
        echo json_encode(['success' => false, 'message' => 'This file type is not allowed for security reasons.']);
        exit;
    }

    if ($file['size'] > 500 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File size exceeds 500MB limit']);
        exit;
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        echo json_encode(['success' => false, 'message' => 'Upload failed: temporary upload file was not found.']);
        exit;
    }

    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        $existingStmt = $conn->prepare("SELECT section_title, section_description, hero_title, hero_subtitle, about_text, custom_data FROM page_content WHERE section_name = 'video' LIMIT 1");
        $sectionTitle = 'Homepage Video';
        $sectionDescription = 'Homepage video reveal content';
        $heroTitle = '';
        $heroSubtitle = '';
        $aboutText = '';
        $existingCustomData = [];

        if ($existingStmt) {
            $existingStmt->execute();
            $existingResult = $existingStmt->get_result();
            $existingRow = $existingResult ? $existingResult->fetch_assoc() : null;
            $existingStmt->close();

            if ($existingRow) {
                $sectionTitle = $existingRow['section_title'] ?: $sectionTitle;
                $sectionDescription = $existingRow['section_description'] ?: $sectionDescription;
                $heroTitle = $existingRow['hero_title'] ?: $heroTitle;
                $heroSubtitle = $existingRow['hero_subtitle'] ?: $heroSubtitle;
                $aboutText = $existingRow['about_text'] ?: $aboutText;
                $decodedCustom = json_decode($existingRow['custom_data'] ?? '{}', true);
                if (is_array($decodedCustom)) {
                    $existingCustomData = $decodedCustom;
                }
            }
        }

        $videoCustomData = json_encode(array_merge($existingCustomData, [
            'video_src' => $relative_path,
            'video_poster' => $existingCustomData['video_poster'] ?? 'public/assets/images/synergy.png',
            'video_description' => $existingCustomData['video_description'] ?? 'Behind the scenes video of Synergy printing services'
        ]));

        $checkStmt = $conn->prepare("SELECT id FROM page_content WHERE section_name = 'video' LIMIT 1");
        if ($checkStmt) {
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            $exists = $checkResult && $checkResult->num_rows > 0;
            $checkStmt->close();

            if ($exists) {
                $updateStmt = $conn->prepare("UPDATE page_content SET section_title = ?, section_description = ?, hero_title = ?, hero_subtitle = ?, about_text = ?, custom_data = ? WHERE section_name = 'video'");
                if ($updateStmt) {
                    $updateStmt->bind_param('ssssss', $sectionTitle, $sectionDescription, $heroTitle, $heroSubtitle, $aboutText, $videoCustomData);
                    $updateStmt->execute();
                    $updateStmt->close();
                }
            } else {
                $sectionName = 'video';
                $insertStmt = $conn->prepare("INSERT INTO page_content (section_name, section_title, section_description, hero_title, hero_subtitle, about_text, custom_data) VALUES (?, ?, ?, ?, ?, ?, ?)");
                if ($insertStmt) {
                    $insertStmt->bind_param('sssssss', $sectionName, $sectionTitle, $sectionDescription, $heroTitle, $heroSubtitle, $aboutText, $videoCustomData);
                    $insertStmt->execute();
                    $insertStmt->close();
                }
            }
        }

        echo json_encode(['success' => true, 'message' => 'Video uploaded successfully', 'path' => $relative_path]);
    } else {
        $lastError = error_get_last();
        $debug = $lastError && isset($lastError['message']) ? (' Details: ' . $lastError['message']) : '';
        echo json_encode(['success' => false, 'message' => 'Failed to upload video.' . $debug]);
    }
    exit;
}

// Default response
echo json_encode(['success' => false, 'message' => 'Invalid action']);
$conn->close();
?>
