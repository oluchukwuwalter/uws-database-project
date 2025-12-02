<?php
// customers_list.php
// Edit these DB settings for your environment:
$dbHost = '127.0.0.1';
$dbName = 'car_dealership_db';
$dbUser = 'root';
$dbPass = '';
$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ));
} catch (PDOException $e) {
    // In production don't reveal details; this is for dev/debug only
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

// Fetch first 10 customers
$sql = "SELECT customerID, firstName, lastName, houseNo, street, city, postcode, phone, email
        FROM customer
        ORDER BY customerID ASC
        LIMIT 10";
$stmt = $pdo->query($sql);
$customers = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Customers — First 10</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4">Customers — First 10</h1>
    <a href="#" class="btn btn-success btn-sm">Add new customer</a>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <?php if (count($customers) === 0): ?>
        <div class="p-3">No customers found.</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Address</th>
                <th scope="col">City</th>
                <th scope="col">Postcode</th>
                <th scope="col">Phone</th>
                <th scope="col">Email</th>
                <th scope="col" class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($customers as $row):
                // safe output
                $id = htmlspecialchars($row['customerID']);
                $first = htmlspecialchars($row['firstName']);
                $last = htmlspecialchars($row['lastName']);
                $houseNo = htmlspecialchars($row['houseNo']);
                $street = htmlspecialchars($row['street']);
                $city = htmlspecialchars($row['city']);
                $postcode = htmlspecialchars($row['postcode']);
                $phone = htmlspecialchars($row['phone']);
                $email = htmlspecialchars($row['email']);

                // Build URL-encoded query strings for the actions
                $displayName = rawurlencode($row['firstName'] . ' ' . $row['lastName']);
                $viewUrl = "view.php?customerID=" . rawurlencode($row['customerID']) . "&name={$displayName}";
                $editUrl = "edit.php?customerID=" . rawurlencode($row['customerID']) . "&name={$displayName}";
              ?>
              <tr>
                <th scope="row"><?php echo $id; ?></th>
                <td><?php echo $first . ' ' . $last; ?></td>
                <td><?php echo $houseNo . ', ' . $street; ?></td>
                <td><?php echo $city; ?></td>
                <td><?php echo $postcode; ?></td>
                <td><?php echo $phone; ?></td>
                <td><a href="mailto:<?php echo rawurlencode($email); ?>"><?php echo $email; ?></a></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-primary me-1" href="<?php echo $viewUrl; ?>">View</a>
                  <a class="btn btn-sm btn-outline-secondary" href="<?php echo $editUrl; ?>">Edit</a>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="mt-3 text-muted small">
    Showing up to 10 customers. Adjust the LIMIT in the SQL if you need more.
  </div>
</div>

<!-- Bootstrap JS (optional for some components) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
