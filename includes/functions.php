<?php
require_once 'config/database.php';


function registerUser($username, $email, $password) {
    global $pdo;
    
   
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $hashed_password]);
        
       
        $user_id = $pdo->lastInsertId();
        
        
        $categories = [
            ['Salary', 'income', '#27ae60'],
            ['Business', 'income', '#2ecc71'],
            ['Gifts', 'income', '#1abc9c'],
            ['Food', 'expense', '#e74c3c'],
            ['Housing', 'expense', '#3498db'],
            ['Transportation', 'expense', '#9b59b6'],
            ['Entertainment', 'expense', '#f1c40f'],
            ['Shopping', 'expense', '#e67e22'],
            ['Utilities', 'expense', '#16a085'],
            ['Healthcare', 'expense', '#c0392b'],
            ['Education', 'expense', '#8e44ad']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO categories (user_id, name, type, color) VALUES (?, ?, ?, ?)");
        
        foreach ($categories as $category) {
            $stmt->execute([$user_id, $category[0], $category[1], $category[2]]);
        }
        
        return true;
    } catch (PDOException $e) {
        return false;
    }
}


function loginUser($username, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
           
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            return true;
        }
        return false;
    } catch (PDOException $e) {
        return false;
    }
}


function getCategories($user_id, $type = null) {
    global $pdo;
    
    $sql = "SELECT * FROM categories WHERE user_id = ?";
    $params = [$user_id];
    
    if ($type) {
        $sql .= " AND type = ?";
        $params[] = $type;
    }
    
    $sql .= " ORDER BY name ASC";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}


function addTransaction($user_id, $category_id, $amount, $description, $date) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, category_id, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $category_id, $amount, $description, $date]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}


function getRecentTransactions($user_id, $limit = 10) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT t.*, c.name as category_name, c.type as transaction_type, c.color 
            FROM transactions t 
            JOIN categories c ON t.category_id = c.category_id 
            WHERE t.user_id = ? 
            ORDER BY t.transaction_date DESC, t.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$user_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}


function getTransactions($user_id, $start_date = null, $end_date = null, $category_id = null, $type = null) {
    global $pdo;
    
    $sql = "
        SELECT t.*, c.name as category_name, c.type as transaction_type, c.color 
        FROM transactions t 
        JOIN categories c ON t.category_id = c.category_id 
        WHERE t.user_id = ?
    ";
    $params = [$user_id];
    
    if ($start_date) {
        $sql .= " AND t.transaction_date >= ?";
        $params[] = $start_date;
    }
    
    if ($end_date) {
        $sql .= " AND t.transaction_date <= ?";
        $params[] = $end_date;
    }
    
    if ($category_id) {
        $sql .= " AND t.category_id = ?";
        $params[] = $category_id;
    }
    
    if ($type) {
        $sql .= " AND c.type = ?";
        $params[] = $type;
    }
    
    $sql .= " ORDER BY t.transaction_date DESC, t.created_at DESC";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}


function deleteTransaction($transaction_id, $user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM transactions WHERE transaction_id = ? AND user_id = ?");
        $stmt->execute([$transaction_id, $user_id]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}


function getDashboardSummary($user_id, $period = 'month') {
    global $pdo;
    
    $current_month = date('Y-m-01');
    $next_month = date('Y-m-01', strtotime('+1 month'));
    $last_month = date('Y-m-01', strtotime('-1 month'));
    
    $start_date = $current_month;
    $end_date = $next_month;
    
    if ($period == 'year') {
        $start_date = date('Y-01-01');
        $end_date = date('Y-12-31');
    } elseif ($period == 'week') {
        $start_date = date('Y-m-d', strtotime('monday this week'));
        $end_date = date('Y-m-d', strtotime('sunday this week'));
    } elseif ($period == 'all') {
        $start_date = null;
        $end_date = null;
    }
    
    try {
       
        $stmt = $pdo->prepare("
            SELECT SUM(t.amount) as total 
            FROM transactions t 
            JOIN categories c ON t.category_id = c.category_id 
            WHERE t.user_id = ? AND c.type = 'income'
            " . ($start_date ? " AND t.transaction_date >= ?" : "") . 
            ($end_date ? " AND t.transaction_date < ?" : "")
        );
        
        $params = [$user_id];
        if ($start_date) $params[] = $start_date;
        if ($end_date) $params[] = $end_date;
        
        $stmt->execute($params);
        $income = $stmt->fetch()['total'] ?: 0;
        
      
        $stmt = $pdo->prepare("
            SELECT SUM(t.amount) as total 
            FROM transactions t 
            JOIN categories c ON t.category_id = c.category_id 
            WHERE t.user_id = ? AND c.type = 'expense'
            " . ($start_date ? " AND t.transaction_date >= ?" : "") . 
            ($end_date ? " AND t.transaction_date < ?" : "")
        );
        
        $params = [$user_id];
        if ($start_date) $params[] = $start_date;
        if ($end_date) $params[] = $end_date;
        
        $stmt->execute($params);
        $expense = $stmt->fetch()['total'] ?: 0;
        
     
        $stmt = $pdo->prepare("
            SELECT c.name, c.color, SUM(t.amount) as total 
            FROM transactions t 
            JOIN categories c ON t.category_id = c.category_id 
            WHERE t.user_id = ? AND c.type = 'expense'
            " . ($start_date ? " AND t.transaction_date >= ?" : "") . 
            ($end_date ? " AND t.transaction_date < ?" : "") . "
            GROUP BY c.name, c.color
            ORDER BY total DESC
        ");
        
        $params = [$user_id];
        if ($start_date) $params[] = $start_date;
        if ($end_date) $params[] = $end_date;
        
        $stmt->execute($params);
        $category_breakdown = $stmt->fetchAll();
        
        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
            'category_breakdown' => $category_breakdown
        ];
    } catch (PDOException $e) {
        return [
            'income' => 0,
            'expense' => 0,
            'balance' => 0,
            'category_breakdown' => []
        ];
    }
}


function addCategory($user_id, $name, $type, $color) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO categories (user_id, name, type, color) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $type, $color]);
        return true;
    } catch (PDOException $e) {
        return false;
    }
}


function updateCategory($category_id, $user_id, $name, $color) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, color = ? WHERE category_id = ? AND user_id = ?");
        $stmt->execute([$name, $color, $category_id, $user_id]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}


function deleteCategory($category_id, $user_id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ? AND user_id = ?");
        $stmt->execute([$category_id, $user_id]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        return false;
    }
}


function getMonthlyReport($user_id, $year) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                MONTH(t.transaction_date) as month,
                c.type,
                SUM(t.amount) as total
            FROM 
                transactions t
            JOIN 
                categories c ON t.category_id = c.category_id
            WHERE 
                t.user_id = ? AND 
                YEAR(t.transaction_date) = ?
            GROUP BY 
                MONTH(t.transaction_date), c.type
            ORDER BY 
                month
        ");
        $stmt->execute([$user_id, $year]);
        
        $results = $stmt->fetchAll();
        $report = [];
        
       
        for ($i = 1; $i <= 12; $i++) {
            $report[$i] = [
                'month' => date('F', mktime(0, 0, 0, $i, 10)),
                'income' => 0,
                'expense' => 0,
                'savings' => 0
            ];
        }
        

        foreach ($results as $row) {
            $month = $row['month'];
            $type = $row['type'];
            $total = $row['total'];
            
            $report[$month][$type] = $total;
            
         
            $report[$month]['savings'] = $report[$month]['income'] - $report[$month]['expense'];
        }
        
        return array_values($report);
    } catch (PDOException $e) {
        return [];
    }
}
?>