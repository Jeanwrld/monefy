<?php
require_once 'config/database.php';
require_once 'includes/functions.php';


requireLogin();

$period = isset($_GET['period']) ? $_GET['period'] : 'month';


$summary = getDashboardSummary($_SESSION['user_id'], $period);


$transactions = getRecentTransactions($_SESSION['user_id'], 5);

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
    </div>
    <div class="col-md-4 text-md-end">
        <div class="btn-group">
            <a href="?period=week" class="btn btn-outline-primary <?php echo $period == 'week' ? 'active' : ''; ?>">This Week</a>
            <a href="?period=month" class="btn btn-outline-primary <?php echo $period == 'month' ? 'active' : ''; ?>">This Month</a>
            <a href="?period=year" class="btn btn-outline-primary <?php echo $period == 'year' ? 'active' : ''; ?>">This Year</a>
            <a href="?period=all" class="btn btn-outline-primary <?php echo $period == 'all' ? 'active' : ''; ?>">All Time</a>
        </div>
    </div>
</div>


<div class="row mb-4">
    <div class="col-md-4 mb-4 mb-md-0">
        <div class="card stat-card income-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <div class="stat-value">Ksh<?php echo number_format($summary['income'], 2); ?></div>
                    <div class="stat-title">Total Income</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4 mb-md-0">
        <div class="card stat-card expense-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <div>
                    <div class="stat-value">Ksh<?php echo number_format($summary['expense'], 2); ?></div>
                    <div class="stat-title">Total Expenses</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card stat-card balance-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <div class="stat-value">Ksh<?php echo number_format($summary['balance'], 2); ?></div>
                    <div class="stat-title">Balance</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
   
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Expense Breakdown</h5>
                <a href="transactions.php?type=expense" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                <?php if (count($summary['category_breakdown']) > 0): ?>
                    <div style="height: 300px;">
                        <canvas 
                            id="expense-breakdown-chart"
                            data-labels='<?php echo json_encode(array_column($summary['category_breakdown'], 'name')); ?>'
                            data-values='<?php echo json_encode(array_column($summary['category_breakdown'], 'total')); ?>'
                            data-colors='<?php echo json_encode(array_column($summary['category_breakdown'], 'color')); ?>'
                        ></canvas>
                    </div>
                    <div class="mt-3">
                        <?php foreach ($summary['category_breakdown'] as $category): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <span class="category-pill" style="background-color: <?php echo $category['color']; ?>">
                                        <?php echo $category['name']; ?>
                                    </span>
                                </div>
                                <div><strong>Ksh<?php echo number_format($category['total'], 2); ?></strong></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
                        <p>No expense data to display for this period.</p>
                        <a href="transactions.php?add=1" class="btn btn-primary">Add Transaction</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
 
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Transactions</h5>
                <a href="transactions.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (count($transactions) > 0): ?>
                    <div class="list-group list-group-flush transaction-list">
                        <?php foreach ($transactions as $transaction): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($transaction['description']); ?></div>
                                        <div class="transaction-date">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?php echo date('M d, Y', strtotime($transaction['transaction_date'])); ?>
                                        </div>
                                        <span class="transaction-category" style="background-color: <?php echo $transaction['color']; ?>">
                                            <?php echo htmlspecialchars($transaction['category_name']); ?>
                                        </span>
                                    </div>
                                    <div class="transaction-amount <?php echo $transaction['transaction_type'] == 'income' ? 'income-amount' : 'expense-amount'; ?>">
                                        <?php echo $transaction['transaction_type'] == 'income' ? '+' : '-'; ?>
                                        Ksh<?php echo number_format($transaction['amount'], 2); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-exchange-alt fa-4x text-muted mb-3"></i>
                        <p>No transactions to display.</p>
                        <a href="transactions.php?add=1" class="btn btn-primary">Add Transaction</a>
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-footer text-center">
                <a href="transactions.php?add=1" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add New Transaction
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>