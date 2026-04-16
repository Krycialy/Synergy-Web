<?php
include '../config.php';

// Fetch contacts
$contactsResult = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
$contacts = [];
if ($contactsResult) {
    while ($row = $contactsResult->fetch_assoc()) {
        $contacts[] = $row;
    }
}

// Fetch quote requests
$quotesResult = $conn->query("SELECT * FROM quote_requests ORDER BY created_at DESC");
$quotes = [];
if ($quotesResult) {
    while ($row = $quotesResult->fetch_assoc()) {
        $quotes[] = $row;
    }
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    $status = $_POST['status'] ?? '';
    
    if ($type === 'contact' && $id && $status) {
        $sql = "UPDATE contacts SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: admin-data.php");
        exit;
    } elseif ($type === 'quote' && $id && $status) {
        $sql = "UPDATE quote_requests SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('si', $status, $id);
        $stmt->execute();
        $stmt->close();
        header("Location: admin-data.php");
        exit;
    }
}

$contactCount = count($contacts);
$quoteCount = count($quotes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Synergy</title>
    <link rel="stylesheet" href="../../public/css/style.css">
    <link rel="icon" type="image/png" href="../../public/assets/images/logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-primary);
            background: #f8fafc;
        }

        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }

        .admin-header h1 {
            color: #1e293b;
            font-size: 2rem;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-left: 4px solid #1e40af;
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .stat-card .number {
            font-size: 2rem;
            font-weight: 700;
            color: #1e40af;
        }

        .section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 1.5rem;
            color: #1e293b;
            margin-bottom: 20px;
            padding-left: 10px;
            border-left: 4px solid #1e40af;
        }

        .table-wrapper {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f1f5f9;
            border-bottom: 2px solid #e2e8f0;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-new {
            background: #dbeafe;
            color: #0369a1;
        }

        .status-read {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-replied {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .status-pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-contacted {
            background: #dcfce7;
            color: #16a34a;
        }

        .status-completed {
            background: #f3e8ff;
            color: #7c3aed;
        }

        .status-declined {
            background: #fee2e2;
            color: #dc2626;
        }

        .message-cell {
            max-width: 400px;
            white-space: normal;
            word-wrap: break-word;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .status-btn {
            background: none;
            border: 1px solid #cbd5e1;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.3s;
            text-transform: capitalize;
        }

        .status-btn:hover {
            background: #1e40af;
            color: white;
            border-color: #1e40af;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .date-cell {
            font-size: 0.9rem;
            color: #94a3b8;
        }

        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 10px;
            }

            .message-cell {
                max-width: 200px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <div>
                <h1>📊 Admin Dashboard</h1>
                <p style="color: #94a3b8; margin-top: 5px;">Manage all submissions and inquiries</p>
            </div>
            <a href="../../index.html" class="logout-btn">← Back to Website</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>📧 Total Messages</h3>
                <div class="number"><?php echo $contactCount; ?></div>
            </div>
            <div class="stat-card">
                <h3>💼 Quote Requests</h3>
                <div class="number"><?php echo $quoteCount; ?></div>
            </div>
            <div class="stat-card">
                <h3>📝 Total Submissions</h3>
                <div class="number"><?php echo $contactCount + $quoteCount; ?></div>
            </div>
        </div>

        <!-- CONTACT MESSAGES SECTION -->
        <div class="section">
            <h2 class="section-title">📧 Contact Messages</h2>
            <?php if (count($contacts) > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                        <tr>
                            <td><strong>#<?php echo $contact['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($contact['name']); ?></td>
                            <td><a href="mailto:<?php echo $contact['email']; ?>" style="color: #1e40af;"><?php echo htmlspecialchars($contact['email']); ?></a></td>
                            <td><?php echo htmlspecialchars($contact['subject']); ?></td>
                            <td class="message-cell"><?php echo nl2br(htmlspecialchars($contact['message'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $contact['status']; ?>">
                                    <?php echo $contact['status']; ?>
                                </span>
                            </td>
                            <td class="date-cell"><?php echo date('M d, Y H:i', strtotime($contact['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($contact['status'] !== 'replied'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="type" value="contact">
                                        <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                                        <input type="hidden" name="status" value="replied">
                                        <button type="submit" class="status-btn">✓ Mark Replied</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="table-wrapper">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No contact messages yet</p>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- QUOTE REQUESTS SECTION -->
        <div class="section">
            <h2 class="section-title">💼 Quote Requests</h2>
            <?php if (count($quotes) > 0): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Company</th>
                            <th>Service Type</th>
                            <th>Phone</th>
                            <th>Details</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($quotes as $quote): ?>
                        <tr>
                            <td><strong>#<?php echo $quote['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($quote['full_name']); ?></td>
                            <td><a href="mailto:<?php echo $quote['email']; ?>" style="color: #1e40af;"><?php echo htmlspecialchars($quote['email']); ?></a></td>
                            <td><?php echo htmlspecialchars($quote['company'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($quote['service_type']); ?></td>
                            <td><?php echo htmlspecialchars($quote['phone'] ?? 'N/A'); ?></td>
                            <td class="message-cell"><?php echo nl2br(htmlspecialchars($quote['message'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $quote['status']; ?>">
                                    <?php echo $quote['status']; ?>
                                </span>
                            </td>
                            <td class="date-cell"><?php echo date('M d, Y H:i', strtotime($quote['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($quote['status'] !== 'completed'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="type" value="quote">
                                        <input type="hidden" name="id" value="<?php echo $quote['id']; ?>">
                                        <input type="hidden" name="status" value="contacted">
                                        <button type="submit" class="status-btn">📞 Contacted</button>
                                    </form>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="type" value="quote">
                                        <input type="hidden" name="id" value="<?php echo $quote['id']; ?>">
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="status-btn">✓ Completed</button>
                                    </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="table-wrapper">
                <div class="empty-state">
                    <i class="fas fa-clipboard-list"></i>
                    <p>No quote requests yet</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
