<?php 
require_once 'includes/init.php';

// Get dashboard statistics
$stats = getConsultationStats($conn);

// Get recent consultations
$consultations = getConsultations($conn, 10);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $consultation_id = $_POST['consultation_id'];
    $new_status = $_POST['status'];
    
    $sql = "UPDATE consultations SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$new_status, $consultation_id]);
    
    $success_message = "Consultation status updated successfully!";
    
    // Refresh consultations data
    $consultations = getConsultations($conn, 10);
}

$page_title = 'Consultation Dashboard - Technical Textiles Support';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="dashboard-container">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title">Consultation Dashboard</h1>
                <p class="page-subtitle">Professional consultation management and client analytics</p>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <!-- Dashboard Statistics -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_consultations']; ?></h3>
                        <p>Total Consultations</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['face_analyses']; ?></h3>
                        <p>Face Analyses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🎨</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['design_consultations']; ?></h3>
                        <p>Design Consultations</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-content">
                        <h3><?php echo number_format($stats['satisfaction_score'], 1); ?></h3>
                        <p>Client Satisfaction</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-content">
                <!-- Recent Consultations -->
                <div class="recent-consultations">
                    <div class="section-header">
                        <h3>Recent Consultations</h3>
                        <button class="btn btn-primary" onclick="addNewConsultation()">Add Consultation</button>
                    </div>
                    
                    <?php if (empty($consultations)): ?>
                        <div class="no-consultations">
                            <p>No consultations found. Start by adding your first consultation.</p>
                        </div>
                    <?php else: ?>
                        <div class="consultation-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Client</th>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($consultations as $consultation): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($consultation['client_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo $consultation['consultation_date'] ? date('M j, Y', strtotime($consultation['consultation_date'])) : date('M j, Y', strtotime($consultation['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($consultation['consultation_type']); ?></td>
                                        <td>
                                            <span class="status status-<?php echo strtolower(str_replace(' ', '-', $consultation['status'])); ?>">
                                                <?php echo htmlspecialchars($consultation['status']); ?>
                                            </span>
                                        </td>
                                        <td class="actions-cell">
                                            <button class="btn btn-sm btn-outline" onclick="viewConsultation(<?php echo $consultation['id']; ?>)">View</button>
                                            <button class="btn btn-sm btn-primary" onclick="editConsultation(<?php echo $consultation['id']; ?>)">Edit</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h3>Quick Actions</h3>
                    <div class="actions-grid">
                        <div class="action-card">
                            <div class="action-icon">📷</div>
                            <h4>Start Face Analysis</h4>
                            <p>Begin a new client face analysis session</p>
                            <a href="face-analysis.php" class="btn btn-outline">Start Analysis</a>
                        </div>
                        <div class="action-card">
                            <div class="action-icon">🎨</div>
                            <h4>Color Consultation</h4>
                            <p>Provide color palette recommendations</p>
                            <a href="color-recommendations.php" class="btn btn-outline">View Colors</a>
                        </div>
                        <div class="action-card">
                            <div class="action-icon">👗</div>
                            <h4>Design Review</h4>
                            <p>Browse and suggest design patterns</p>
                            <a href="design-suggestions.php" class="btn btn-outline">Browse Designs</a>
                        </div>
                        <div class="action-card">
                            <div class="action-icon">📚</div>
                            <h4>Textile Reference</h4>
                            <p>Access comprehensive textile library</p>
                            <a href="textile-library.php" class="btn btn-outline">View Library</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Consultation Modal -->
    <div class="consultation-modal" id="consultation-modal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modal-title">Consultation Details</h3>
                <button class="modal-close" onclick="closeConsultationModal()">&times;</button>
            </div>
            <div class="modal-body" id="modal-body">
                <!-- Consultation details will be loaded here -->
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/dashboard.js"></script>
</body>
</html>