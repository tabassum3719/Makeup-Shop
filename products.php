<?php
session_start();

// initialize in session
if (!isset($_SESSION['products'])) {
  $_SESSION['products'] = [];
}

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action']==='create') {
  $id = time();
  $_SESSION['products'][] = [
    'id'=>$id,
    'name'=>trim($_POST['name']),
    'category'=>trim($_POST['category']),
    'price'=>(float)$_POST['price'],
    'stock'=>(int)$_POST['stock'],
    'description'=>trim($_POST['description'])
  ];
  $_SESSION['msg'] = "✅ Product added successfully!";
  header("Location: products.php"); exit;
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action']==='update') {
  foreach($_SESSION['products'] as &$p){
    if($p['id']==$_POST['id']){
      $p['name']=trim($_POST['name']);
      $p['category']=trim($_POST['category']);
      $p['price']=(float)$_POST['price'];
      $p['stock']=(int)$_POST['stock'];
      $p['description']=trim($_POST['description']);
    }
  }
  $_SESSION['msg'] = "✏️ Product updated successfully!";
  header("Location: products.php"); exit;
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action']==='delete') {
  $_SESSION['products'] = array_filter($_SESSION['products'], fn($p)=>$p['id']!=$_POST['id']);
  $_SESSION['msg'] = "🗑️ Product deleted.";
  header("Location: products.php"); exit;
}

// EDIT view
$editId = $_GET['edit'] ?? null;
$editRow = null;
if($editId){
  foreach($_SESSION['products'] as $p){
    if($p['id']==$editId) $editRow=$p;
  }
}
$products = $_SESSION['products'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Makeup Shop — Products</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Extra styles for better spacing and responsiveness */
    body {
      background: #fdf2f8;
      font-family: 'Segoe UI', sans-serif;
    }
    header.container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 24px;
      background: #fff;
      border-bottom: 2px solid #fbcfe8;
      margin-bottom: 20px;
    }
    header h1 {
      color: #db2777;
      font-size: 1.8rem;
    }
    main.container {
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: 24px;
      padding: 0 20px 40px;
    }
    @media(max-width: 900px) {
      main.container { grid-template-columns: 1fr; }
    }
    .card {
      background: #fff;
      padding: 24px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .card h2 {
      margin-bottom: 16px;
      font-size: 1.4rem;
      color: #be185d;
    }
    .alert.ok {
      background: #ecfdf5;
      color: #047857;
      padding: 10px 14px;
      margin-bottom: 16px;
      border-radius: 8px;
      font-size: 0.95rem;
    }
    .input {
      width: 100%;
      padding: 10px;
      margin-bottom: 14px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 1rem;
    }
    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 10px;
    }
    .controls {
      display: flex;
      gap: 12px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }
    .table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.95rem;
    }
    .table th, .table td {
      padding: 12px;
      border-bottom: 1px solid #f3f4f6;
      text-align: left;
    }
    .table th {
      background: #fce7f3;
      color: #9d174d;
    }
    .action-buttons {
      display: flex;
      gap: 8px;
    }
    .btn {
      padding: 8px 14px;
      border: none;
      border-radius: 8px;
      font-size: 0.9rem;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      transition: background 0.3s;
    }
    .btn:hover { opacity: 0.9; }
    .btn.secondary { background: #e5e7eb; color: #374151; }
    .btn.danger { background: #ef4444; color: #fff; }
    .btn { background: #db2777; color: #fff; }
  </style>
</head>
<body>
<header class="container">
  <h1>💄 Product Manager</h1>
  <a class="btn secondary" href="index.html">← Back</a>
</header>

<main class="container">
  <!-- FORM CARD -->
  <section class="card">
    <h2><?php echo $editRow?"Edit":"Add"; ?> Product</h2>
    <?php if(!empty($_SESSION['msg'])): ?>
      <div class="alert ok"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>

    <form method="post" action="products.php">
      <?php if($editRow): ?>
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?php echo $editRow['id']; ?>">
      <?php else: ?>
        <input type="hidden" name="action" value="create">
      <?php endif; ?>

      <label>Name</label>
      <input class="input" type="text" name="name" value="<?php echo $editRow['name']??''; ?>" required>

      <label>Category</label>
      <input class="input" type="text" name="category" value="<?php echo $editRow['category']??''; ?>">

      <label>Price</label>
      <input class="input" type="number" step="0.01" name="price" value="<?php echo $editRow['price']??''; ?>" required>

      <label>Stock</label>
      <input class="input" type="number" name="stock" value="<?php echo $editRow['stock']??''; ?>" required>

      <label>Description</label>
      <textarea class="input" name="description"><?php echo $editRow['description']??''; ?></textarea>

      <div class="form-actions">
        <?php if($editRow): ?>
          <a class="btn secondary" href="products.php">Cancel</a>
          <button class="btn" type="submit">Update</button>
        <?php else: ?>
          <button class="btn" type="submit">Add</button>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <!-- TABLE CARD -->
  <section class="card">
    <h2>Products</h2>
    <div class="controls">
      <input class="input" id="search" placeholder="Search by name">
      <select class="input" id="sortBy">
        <option value="name">Sort by Name</option>
        <option value="price">Sort by Price</option>
        <option value="stock">Sort by Stock</option>
      </select>
    </div>

    <div style="overflow-x:auto;">
      <table class="table" id="productsTable">
  <thead>
    <tr>
      <th>#</th><th>Name</th><th>Category</th><th>Price (BDT)</th>
      <th>Stock</th><th>Description</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($products as $p): ?>
    <tr data-name="<?php echo strtolower($p['name']); ?>"
        data-price="<?php echo $p['price']; ?>"
        data-stock="<?php echo $p['stock']; ?>">
      <td><?php echo $p['id']; ?></td>
      <td><?php echo htmlspecialchars($p['name']); ?></td>
      <td><?php echo htmlspecialchars($p['category']); ?></td>
      <td>৳<?php echo number_format($p['price'], 2); ?></td>
      <td><?php echo $p['stock']; ?></td>
      <td><?php echo htmlspecialchars($p['description']); ?></td>
      <td>
        <div class="action-buttons">
          <a class="btn secondary" href="products.php?edit=<?php echo $p['id']; ?>">Edit</a>
          <form method="post" action="products.php" onsubmit="return confirm('Delete this product?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
            <button class="btn danger" type="submit">Delete</button>
          </form>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

    </div>
  </section>
</main>
<script src="script.js"></script>
</body>
</html>
