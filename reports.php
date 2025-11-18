<?php
require_once 'config/database.php';
require_once 'includes/functions.php';


requireLogin();


$current_year = date('Y');
$selected_year = isset($_GET['year']) ? intval($_GET['year']) : $current_year;


$monthly_data = getMonthlyReport($_SESSION['user_id'], $selected_year);


$start_date = "$selected_year-01-01";
$end_date = "$selected_year-12-31";
$transactions = getTransactions($_SESSION['user_id'], $start_date, $end_date);


$income_categories = [];
$expense_categories = [];

foreach ($transactions as $transaction) {
    $category_name = $transaction['category_name'];
    $type = $transaction['transaction_type'];
    $amount = $transaction['amount'];
    $color = $transaction['color'];
    
    if ($type == 'income') {
        if (!isset($income_categories[$category_name])) {
            $income_categories[$category_name] = [
                'total' => 0,
                'color' => $color
            ];
        }
        $income_categories[$category_name]['total'] += $amount;
    } else {
        if (!isset($expense_categories[$category_name])) {
            $expense_categories[$category_name] = [
                'total' => 0,
                'color' => $color
            ];
        }
        $expense_categories[$category_name]['total'] += $amount;
    }
}


uasort($income_categories, function($a, $b) {
    return $b['total'] <=> $a['total'];
});

uasort($expense_categories, function($a, $b) {
    return $b['total'] <=> $a['total'];
});

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-chart-bar me-2"></i>Financial Reports</h2>
    </div>
    <div class="col-md-4 text-md-end">
        <div class="btn-group">
            <?php for ($year = $current_year; $year >= $current_year - 2; $year--): ?>
                <a href="?year=<?php echo $year; ?>" class="btn btn-outline-primary <?php echo $selected_year == $year ? 'active' : ''; ?>">
                    <?php echo $year; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</div>


<div class="row mb-4">
    <div class="col-12">
        <div class="card chart-container">
            <div class="card-header bg-light">
                <h5 class="mb-0">Monthly Income vs Expenses (<?php echo $selected_year; ?>)</h5>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="card chart-container">
            <div class="card-header bg-light">
                <h5 class="mb-0">Income Breakdown</h5>
            </div>
            <div class="card-body">
                <?php if (count($income_categories) > 0): ?>
                    <div style="height: 250px;">
                        <canvas id="incomeChart"></canvas>
                    </div>
                    <div class="mt-4">
                        <h6>Income Sources</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_income = array_sum(array_column($income_categories, 'total'));
                                    foreach ($income_categories as $name => $data): 
                                        $percentage = $total_income > 0 ? ($data['total'] / $total_income) * 100 : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="category-color-dot" style="background-color: <?php echo $data['color']; ?>"></span>
                                            <?php echo htmlspecialchars($name); ?>
                                        </td>
                                        <td class="text-end">Ksh<?php echo number_format($data['total'], 2); ?></td>
                                        <td class="text-end"><?php echo number_format($percentage, 1); ?>%</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td>Total</td>
                                        <td class="text-end">Ksh<?php echo number_format($total_income, 2); ?></td>
                                        <td class="text-end">100%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
                        <p>No income data available for <?php echo $selected_year; ?>.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
 
    <div class="col-md-6">
        <div class="card chart-container">
            <div class="card-header bg-light">
                <h5 class="mb-0">Expense Breakdown</h5>
            </div>
            <div class="card-body">
                <?php if (count($expense_categories) > 0): ?>
                    <div style="height: 250px;">
                        <canvas id="expenseChart"></canvas>
                    </div>
                    <div class="mt-4">
                        <h6>Expense Categories</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-end">Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_expense = array_sum(array_column($expense_categories, 'total'));
                                    foreach ($expense_categories as $name => $data): 
                                        $percentage = $total_expense > 0 ? ($data['total'] / $total_expense) * 100 : 0;
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="category-color-dot" style="background-color: <?php echo $data['color']; ?>"></span>
                                            <?php echo htmlspecialchars($name); ?>
                                        </td>
                                        <td class="text-end">Ksh<?php echo number_format($data['total'], 2); ?></td>
                                        <td class="text-end"><?php echo number_format($percentage, 1); ?>%</td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td>Total</td>
                                        <td class="text-end">Ksh<?php echo number_format($total_expense, 2); ?></td>
                                        <td class="text-end">100%</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-chart-pie fa-4x text-muted mb-3"></i>
                        <p>No expense data available for <?php echo $selected_year; ?>.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Financial Summary (<?php echo $selected_year; ?>)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Income</th>
                                <th class="text-end">Expenses</th>
                                <th class="text-end">Savings</th>
                                <th class="text-end">Savings Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $yearly_income = 0;
                            $yearly_expense = 0;
                            foreach ($monthly_data as $month): 
                                $income = $month['income'];
                                $expense = $month['expense'];
                                $savings = $income - $expense;
                                $savings_rate = $income > 0 ? ($savings / $income) * 100 : 0;
                                
                                $yearly_income += $income;
                                $yearly_expense += $expense;
                            ?>
                            <tr>
                                <td><?php echo $month['month']; ?></td>
                                <td class="text-end">Ksh<?php echo number_format($income, 2); ?></td>
                                <td class="text-end">Ksh<?php echo number_format($expense, 2); ?></td>
                                <td class="text-end <?php echo $savings >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    Ksh<?php echo number_format($savings, 2); ?>
                                </td>
                                <td class="text-end <?php echo $savings_rate >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo number_format($savings_rate, 1); ?>%
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td>Total</td>
                                <td class="text-end">Ksh<?php echo number_format($yearly_income, 2); ?></td>
                                <td class="text-end">Ksh<?php echo number_format($yearly_expense, 2); ?></td>
                                <td class="text-end <?php echo $yearly_income - $yearly_expense >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    $<?php echo number_format($yearly_income - $yearly_expense, 2); ?>
                                </td>
                                <td class="text-end <?php echo $yearly_income - $yearly_expense >= 0 ? 'text-success' : 'text-danger'; ?>">
                                    <?php echo $yearly_income > 0 ? number_format((($yearly_income - $yearly_expense) / $yearly_income) * 100, 1) : 0; ?>%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .category-color-dot {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 5px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($monthly_data, 'month')); ?>,
                datasets: [
                    {
                        label: 'Income',
                        data: <?php echo json_encode(array_column($monthly_data, 'income')); ?>,
                        backgroundColor: 'rgba(39, 174, 96, 0.7)',
                        borderColor: 'rgba(39, 174, 96, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: <?php echo json_encode(array_column($monthly_data, 'expense')); ?>,
                        backgroundColor: 'rgba(231, 76, 60, 0.7)',
                        borderColor: 'rgba(231, 76, 60, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Savings',
                        data: <?php echo json_encode(array_column($monthly_data, 'savings')); ?>,
                        backgroundColor: 'rgba(52, 152, 219, 0.7)',
                        borderColor: 'rgba(52, 152, 219, 1)',
                        borderWidth: 1,
                        type: 'line',
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Ksh' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
        
        <?php if (count($income_categories) > 0): ?>
       
        const incomeCtx = document.getElementById('incomeChart').getContext('2d');
        const incomeChart = new Chart(incomeCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_keys($income_categories)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($income_categories, 'total')); ?>,
                    backgroundColor: <?php echo json_encode(array_column($income_categories, 'color')); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw;
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = Math.round((value / total) * 100);
                                return `${label}: $${value.toLocaleString()} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        <?php if (count($expense_categories) > 0): ?>
        
        const expenseCtx = document.getElementById('expenseChart').getContext('2d');
        const expenseChart = new Chart(expenseCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_keys($expense_categories)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_column($expense_categories, 'total')); ?>,
                    backgroundColor: <?php echo json_encode(array_column($expense_categories, 'color')); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                let value = context.raw;
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = Math.round((value / total) * 100);
                                return `${label}: Ksh${value.toLocaleString()} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        <?php endif; ?>
    });
</script>

<?php include 'includes/footer.php'; ?>