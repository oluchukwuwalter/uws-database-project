<?php
// insert.php
header('Content-Type: application/json; charset=utf-8');
require_once 'db.php'; // provide $pdo

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Read raw POST (form-data or application/x-www-form-urlencoded)
$table = isset($_POST['table']) ? trim($_POST['table']) : '';

// simple helper
function bad($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg]);
    exit;
}

if (!$table) bad('No table specified');

// Normalise table names (allow only known tables)
$allowed = ['car','customer','sales','salesTransation','services','staff'];
if (!in_array($table, $allowed, true)) bad('Invalid table');

// We'll build SQL & params depending on table
$sql = '';
$params = [];

try {
    switch ($table) {
        case 'car':
            // required fields: carID, VIN, carMake, carModel (adjust as needed)
            $carID = isset($_POST['carID']) ? intval($_POST['carID']) : null;
            $VIN = isset($_POST['VIN']) ? trim($_POST['VIN']) : null;
            $carMake = isset($_POST['carMake']) ? trim($_POST['carMake']) : null;
            $carModel = isset($_POST['carModel']) ? trim($_POST['carModel']) : null;
            $colour = isset($_POST['colour']) ? trim($_POST['colour']) : null;
            $mileage = isset($_POST['mileage']) ? trim($_POST['mileage']) : null;
            $fuelType = isset($_POST['fuelType']) ? trim($_POST['fuelType']) : null;
            $transmission = isset($_POST['transmission']) ? trim($_POST['transmission']) : null;
            $price = isset($_POST['price']) && $_POST['price'] !== '' ? floatval($_POST['price']) : null;
            $quantityInstock = isset($_POST['quantityInstock']) ? intval($_POST['quantityInstock']) : null;
            $purchaseDate = isset($_POST['purchaseDate']) && $_POST['purchaseDate'] !== '' ? $_POST['purchaseDate'] : null; // expect YYYY-MM-DD
            $bodyType = isset($_POST['bodyType']) ? trim($_POST['bodyType']) : null;
            $engineCode = isset($_POST['engineCode']) ? trim($_POST['engineCode']) : null;

            if (!$carID || !$VIN) bad('carID and VIN are required for car');

            $sql = "INSERT INTO car (carID, VIN, carMake, carModel, colour, mileage, fuelType, transmission, price, quantityInstock, purchaseDate, bodyType, engineCode)
                    VALUES (:carID, :VIN, :carMake, :carModel, :colour, :mileage, :fuelType, :transmission, :price, :quantityInstock, :purchaseDate, :bodyType, :engineCode)";
            $params = [
                ':carID'=>$carID, ':VIN'=>$VIN, ':carMake'=>$carMake, ':carModel'=>$carModel,
                ':colour'=>$colour, ':mileage'=>$mileage, ':fuelType'=>$fuelType, ':transmission'=>$transmission,
                ':price'=>$price, ':quantityInstock'=>$quantityInstock, ':purchaseDate'=>$purchaseDate,
                ':bodyType'=>$bodyType, ':engineCode'=>$engineCode
            ];
            break;

        case 'customer':
            $customerID = isset($_POST['customerID']) ? intval($_POST['customerID']) : null;
            $firstName = isset($_POST['firstName']) ? trim($_POST['firstName']) : null;
            $lastName = isset($_POST['lastName']) ? trim($_POST['lastName']) : null;
            $houseNo = isset($_POST['houseNo']) ? (is_numeric($_POST['houseNo'])? intval($_POST['houseNo']) : null) : null;
            $street = isset($_POST['street']) ? trim($_POST['street']) : null;
            $city = isset($_POST['city']) ? trim($_POST['city']) : null;
            $postcode = isset($_POST['postcode']) ? trim($_POST['postcode']) : null;
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
            $email = isset($_POST['email']) ? trim($_POST['email']) : null;

            if (!$customerID || !$email) bad('customerID and email are required for customer');

            // basic email validation
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) bad('Invalid email');

            $sql = "INSERT INTO customer (customerID, firstName, lastName, houseNo, street, city, postcode, phone, email)
                    VALUES (:customerID, :firstName, :lastName, :houseNo, :street, :city, :postcode, :phone, :email)";
            $params = [
                ':customerID'=>$customerID, ':firstName'=>$firstName, ':lastName'=>$lastName, ':houseNo'=>$houseNo,
                ':street'=>$street, ':city'=>$city, ':postcode'=>$postcode, ':phone'=>$phone, ':email'=>$email
            ];
            break;

        case 'staff':
            $staffID = isset($_POST['staffID']) ? intval($_POST['staffID']) : null;
            $firstName = isset($_POST['firstName']) ? trim($_POST['firstName']) : null;
            $lastName = isset($_POST['lastName']) ? trim($_POST['lastName']) : null;
            $jobTitle = isset($_POST['jobTitle']) ? trim($_POST['jobTitle']) : null;
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : null;
            $email = isset($_POST['email']) ? trim($_POST['email']) : null;

            if (!$staffID || !$firstName) bad('staffID and firstName are required for staff');

            if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) bad('Invalid email');

            $sql = "INSERT INTO staff (staffID, firstName, lastName, jobTitle, phone, email)
                    VALUES (:staffID, :firstName, :lastName, :jobTitle, :phone, :email)";
            $params = [
                ':staffID'=>$staffID, ':firstName'=>$firstName, ':lastName'=>$lastName, ':jobTitle'=>$jobTitle,
                ':phone'=>$phone, ':email'=>$email
            ];
            break;

        case 'sales':
            $salesID = isset($_POST['salesID']) ? intval($_POST['salesID']) : null;
            $paymentMethod = isset($_POST['paymentMethod']) ? trim($_POST['paymentMethod']) : null;
            $salePrice = isset($_POST['salePrice']) && $_POST['salePrice'] !== '' ? floatval($_POST['salePrice']) : null;
            $saleDate = isset($_POST['saleDate']) && $_POST['saleDate'] !== '' ? $_POST['saleDate'] : null;
            $carID = isset($_POST['carID']) ? intval($_POST['carID']) : null;
            $customerID = isset($_POST['customerID']) ? intval($_POST['customerID']) : null;
            $staffID = isset($_POST['staffID']) ? intval($_POST['staffID']) : null;

            if (!$salesID) bad('salesID is required for sales');

            $sql = "INSERT INTO sales (salesID, paymentMethod, salePrice, saleDate, carID, customerID, staffID)
                    VALUES (:salesID, :paymentMethod, :salePrice, :saleDate, :carID, :customerID, :staffID)";
            $params = [
                ':salesID'=>$salesID, ':paymentMethod'=>$paymentMethod, ':salePrice'=>$salePrice, ':saleDate'=>$saleDate,
                ':carID'=>$carID, ':customerID'=>$customerID, ':staffID'=>$staffID
            ];
            break;

        case 'salesTransation':
            $transactionID = isset($_POST['transactionID']) ? intval($_POST['transactionID']) : null;
            $transactionDate = isset($_POST['transactionDate']) && $_POST['transactionDate'] !== '' ? $_POST['transactionDate'] : date('Y-m-d H:i:s');
            $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : null;
            $unitPrice = isset($_POST['unitPrice']) && $_POST['unitPrice'] !== '' ? floatval($_POST['unitPrice']) : null;
            $staffID = isset($_POST['staffID']) ? intval($_POST['staffID']) : null;
            $carID = isset($_POST['carID']) ? intval($_POST['carID']) : null;
            $customerID = isset($_POST['customerID']) ? intval($_POST['customerID']) : null;

            if (!$transactionID || $quantity === null || $unitPrice === null) bad('transactionID, quantity and unitPrice are required');

            $sql = "INSERT INTO salesTransation (transactionID, transactionDate, quantity, unitPrice, staffID, carID, customerID)
                    VALUES (:transactionID, :transactionDate, :quantity, :unitPrice, :staffID, :carID, :customerID)";
            $params = [
                ':transactionID'=>$transactionID, ':transactionDate'=>$transactionDate, ':quantity'=>$quantity,
                ':unitPrice'=>$unitPrice, ':staffID'=>$staffID, ':carID'=>$carID, ':customerID'=>$customerID
            ];
            break;

        case 'services':
            $serviceID = isset($_POST['serviceID']) ? intval($_POST['serviceID']) : null;
            $serviceDate = isset($_POST['serviceDate']) && $_POST['serviceDate'] !== '' ? $_POST['serviceDate'] : date('Y-m-d H:i:s');
            $servicingCost = isset($_POST['servicingCost']) && $_POST['servicingCost'] !== '' ? floatval($_POST['servicingCost']) : null;
            $servicingType = isset($_POST['servicingType']) ? trim($_POST['servicingType']) : null;
            $staffID = isset($_POST['staffID']) ? intval($_POST['staffID']) : null;
            $customerID = isset($_POST['customerID']) ? intval($_POST['customerID']) : null;

            if (!$serviceID) bad('serviceID is required');

            $sql = "INSERT INTO services (serviceID, serviceDate, servicingCost, servicingType, staffID, customerID)
                    VALUES (:serviceID, :serviceDate, :servicingCost, :servicingType, :staffID, :customerID)";
            $params = [
                ':serviceID'=>$serviceID, ':serviceDate'=>$serviceDate, ':servicingCost'=>$servicingCost,
                ':servicingType'=>$servicingType, ':staffID'=>$staffID, ':customerID'=>$customerID
            ];
            break;

        default:
            bad('Not implemented');
    }

    // Prepare and execute
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode(['success' => true, 'message' => ucfirst($table) . ' record inserted successfully']);
} catch (PDOException $e) {
    // Duplicate key or foreign key errors produce exceptions: send back message but avoid leaking sensitive info in production
    $msg = $e->getMessage();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'DB error: ' . $msg]);
    exit;
}
