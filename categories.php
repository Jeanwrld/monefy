<?php
require_once 'config/database.php';
require_once 'includes/functions.php';


requireLogin();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['add_category'])) {
        $name = trim($_POST['name']);
        $type = $_POST['type'];
        $color = $_POST['color'];
        
        if (empty($name)) {
            $_SESSION['message'] = "Category name is required.";
            $_SESSION['message_type'] = "danger";
        } else {
            if (addCategory($_SESSION['user_id'], $name, $type, $color)) {
                $_SESSION['message'] = "Category added successfully.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Failed to add category.";
                $_SESSION['message_type'] = "danger";
            }
        }
    }
    
    
    if (isset($_POST['update_category'])) {
        $category_id = $_POST['category_id'];
        $name = trim($_POST['name']);
        $color = $_POST['color'];
        
        if (empty($name)) {
            $_SESSION['message'] = "Category name is required.";
            $_SESSION['message_type'] = "danger";
        } else {
            if (updateCategory($category_id, $_SESSION['user_id'], $name, $color)) {
                $_SESSION['message'] = "Category updated successfully.";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Failed to update category.";
                $_SESSION['message_type'] = "danger";
            }
        }
    }
    
    if (isset($_POST['delete_category'])) {
        $category_id = $_POST['category_id'];
        
        if (deleteCategory($category_id, $_SESSION['user_id'])) {
            $_SESSION['message'] = "Category deleted successfully.";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to delete category. Make sure there are no transactions using this category.";
            $_SESSION['message_type'] = "danger";
        }
    }
    
    
    header("Location: categories.php");
    exit;
}


$income_categories = getCategories($_SESSION['user_id'], 'income');
$expense_categories = getCategories($_SESSION['user_id'], 'expense');

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-tags me-2"></i>Categories</h2>
    </div>
    <div class="col-md-4 text-md-end">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="fas fa-plus me-1"></i> Add Category
        </button>
    </div>
</div>

<div class="row">
  
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-arrow-down text-success me-2"></i>Income Categories</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($income_categories) > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($income_categories as $category): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="category-color-circle me-2" style="background-color: <?php echo $category['color']; ?>"></div>
                                        <span><?php echo htmlspecialchars($category['name']); ?></span>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary edit-category" 
                                                data-id="<?php echo $category['category_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                data-color="<?php echo $category['color']; ?>"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-category"
                                                data-id="<?php echo $category['category_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No income categories found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-arrow-up text-danger me-2"></i>Expense Categories</h5>
            </div>
            <div class="card-body p-0">
                <?php if (count($expense_categories) > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($expense_categories as $category): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="category-color-circle me-2" style="background-color: <?php echo $category['color']; ?>"></div>
                                        <span><?php echo htmlspecialchars($category['name']); ?></span>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary edit-category" 
                                                data-id="<?php echo $category['category_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                data-color="<?php echo $category['color']; ?>"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-category"
                                                data-id="<?php echo $category['category_id']; ?>"
                                                data-name="<?php echo htmlspecialchars($category['name']); ?>"
                                                data-bs-toggle="modal" data-bs-target="#deleteCategoryModal">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <p class="text-muted">No expense categories found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="categories.php" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category Type</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="income" value="income" checked>
                            <label class="form-check-label" for="income">Income</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="expense" value="expense">
                            <label class="form-check-label" for="expense">Expense</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="color" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="color" name="color" value="#3498db">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="categories.php" method="post">
                <div class="modal-body">
                    <input type="hidden" id="edit_category_id" name="category_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_color" class="form-label">Color</label>
                        <input type="color" class="form-control form-control-color" id="edit_color" name="color">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_category" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="delete_category_name"></strong>?</p>
                <p class="text-danger">This will affect all transactions using this category.</p>
            </div>
            <div class="modal-footer">
                <form action="categories.php" method="post">
                    <input type="hidden" id="delete_category_id" name="category_id">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_category" class="btn btn-danger">Delete Category</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    
    document.querySelectorAll('.edit-category').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_category_id').value = this.dataset.id;
            document.getElementById('edit_name').value = this.dataset.name;
            document.getElementById('edit_color').value = this.dataset.color;
        });
    });
    
  
    document.querySelectorAll('.delete-category').forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('delete_category_id').value = this.dataset.id;
            document.getElementById('delete_category_name').textContent = this.dataset.name;
        });
    });
</script>

<style>
    .category-color-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: inline-block;
    }
</style>

<?php include 'includes/footer.php'; ?>