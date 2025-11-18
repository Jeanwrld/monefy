<?php
require_once 'config/database.php';
require_once 'includes/functions.php';


requireLogin();


$transactions = [];
$categories = [];


$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-t');
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;
$type = isset($_GET['type']) ? $_GET['type'] : null;


$income_categories = getCategories($_SESSION['user_id'], 'income');
$expense_categories = getCategories($_SESSION['user_id'], 'expense');
$all_categories = getCategories($_SESSION['user_id']);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_transaction'])) {
    $transaction_id = isset($_POST['transaction_id']) ? $_POST['transaction_id'] : null;
    $category_id = $_POST['category_id'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    

    if (empty($category_id) || empty($amount) || empty($description) || empty($date)) {
        $_SESSION['message'] = "Please fill in all fields.";
        $_SESSION['message_type'] = "danger";
    } else {
        if ($transaction_id) {
           
            $success = updateTransaction($transaction_id, $_SESSION['user_id'], $category_id, $amount, $description, $date);
            $message = "Transaction updated successfully.";
        } else {
            
            $success = addTransaction($_SESSION['user_id'], $category_id, $amount, $description, $date);
            $message = "Transaction added successfully.";
        }
        
        if ($success) {
            $_SESSION['message'] = $message;
            $_SESSION['message_type'] = "success";
            header("Location: transactions.php");
            exit;
        } else {
            $_SESSION['message'] = "Error processing transaction.";
            $_SESSION['message_type'] = "danger";
        }
    }
}


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $transaction_id = $_GET['delete'];
    
    if (deleteTransaction($transaction_id, $_SESSION['user_id'])) {
        $_SESSION['message'] = "Transaction deleted successfully.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Error deleting transaction.";
        $_SESSION['message_type'] = "danger";
    }
    
    header("Location: transactions.php");
    exit;
}


$edit_transaction = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    
    $transactions = getTransactions($_SESSION['user_id'], null, null, null, null, $_GET['edit']);
    if (!empty($transactions)) {
        $edit_transaction = $transactions[0];
    }
}


$transactions = getTransactions($_SESSION['user_id'], $start_date, $end_date, $category_id, $type);


$total_income = 0;
$total_expense = 0;

foreach ($transactions as $transaction) {
    if ($transaction['transaction_type'] == 'income') {
        $total_income += $transaction['amount'];
    } else {
        $total_expense += $transaction['amount'];
    }
}

$balance = $total_income - $total_expense;

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-exchange-alt me-2"></i>Transactions</h2>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="transactions.php?add=1" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Transaction
        </a>
    </div>
</div>


<?php if (isset($_GET['add']) || isset($_GET['edit'])): ?>
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><?php echo isset($_GET['edit']) ? 'Edit' : 'Add New'; ?> Transaction</h5>
    </div>
    <div class="card-body">
        <form action="transactions.php" method="post">
            <?php if ($edit_transaction): ?>
                <input type="hidden" name="transaction_id" value="<?php echo $edit_transaction['transaction_id']; ?>">
            <?php endif; ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="transaction-type" class="form-label">Transaction Type</label>
                    <select id="transaction-type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="income" <?php echo $edit_transaction && $edit_transaction['transaction_type'] == 'income' ? 'selected' : ''; ?>>Income</option>
                        <option value="expense" <?php echo $edit_transaction && $edit_transaction['transaction_type'] == 'expense' ? 'selected' : ''; ?>>Expense</option>
                    </select>
                </div>
                
                <div class="col-md-6">
                    <label for="category-id" class="form-label">Category</label>
                    <select id="category-id" name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php foreach ($all_categories as $category): ?>
                            <option 
                                value="<?php echo $category['category_id']; ?>" 
                                data-type="<?php echo $category['type']; ?>"
                                <?php echo $edit_transaction && $edit_transaction['category_id'] == $category['category_id'] ? 'selected' : ''; ?>
                            >
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="amount" class="form-label">Amount</label>
                    <div class="input-group">
                        <span class="input-group-text">Ksh</span>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0.01" required value="<?php echo $edit_transaction ? $edit_transaction['amount'] : ''; ?>">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control date-picker" id="date" name="date" required value="<?php echo $edit_transaction ? $edit_transaction['transaction_date'] : date('Y-m-d'); ?>">
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <input type="text" class="form-control" id="description" name="description" required value="<?php echo $edit_transaction ? htmlspecialchars($edit_transaction['description']) : ''; ?>">
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="transactions.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" name="save_transaction" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Save Transaction
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>





<div class="row mb-4">
    <div class="col-md-4 mb-4 mb-md-0">
        <div class="card stat-card income-card">
            <div class="card-body d-flex align-items-center">
                <div class="stat-icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div>
                    <div class="stat-value">Ksh<?php echo number_format($total_income, 2); ?></div>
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
                    <div class="stat-value">Ksh<?php echo number_format($total_expense, 2); ?></div>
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
                    <div class="stat-value">Ksh<?php echo number_format($balance, 2); ?></div>
                    <div class="stat-title">Balance</div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Transaction List</h5>
    </div>
    <div class="card-body p-0">
        <?php if (count($transactions) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $transaction): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($transaction['transaction_date'])); ?></td>
                                <td><?php echo htmlspecialchars($transaction['description']); ?></td>
                                <td>
                                    <span class="badge rounded-pill" style="background-color: <?php echo $transaction['color']; ?>">
                                        <?php echo htmlspecialchars($transaction['category_name']); ?>
                                    </span>
                                </td>
                                <td class="<?php echo $transaction['transaction_type'] == 'income' ? 'income-amount' : 'expense-amount'; ?>">
                                    <?php echo $transaction['transaction_type'] == 'income' ? '+' : '-'; ?>
                                    Ksh<?php echo number_format($transaction['amount'], 2); ?>
                                </td>
                                <td>
                                    <a href="transactions.php?edit=<?php echo $transaction['transaction_id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="transactions.php?delete=<?php echo $transaction['transaction_id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('Are you sure you want to delete this transaction?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-exchange-alt fa-4x text-muted mb-3"></i>
                <p>No transactions found matching your filters.</p>
                <a href="transactions.php?add=1" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add New Transaction
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php 

if (!function_exists('updateTransaction')) {
    function updateTransaction($transaction_id, $user_id, $category_id, $amount, $description, $date) {
        global $pdo;
        
        try {
            $stmt = $pdo->prepare("UPDATE transactions SET category_id = ?, amount = ?, description = ?, transaction_date = ? WHERE transaction_id = ? AND user_id = ?");
            $stmt->execute([$category_id, $amount, $description, $date, $transaction_id, $user_id]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}

include 'includes/footer.php'; 
?>