<?php
// Include the database connection
require_once __DIR__ . '/includes/db.php';

// Check if form is submitted to generate PDF
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Load the mPDF library

    require_once __DIR__ . '/vendor/autoload.php';

    // Create a new mPDF instance
    $mpdf = new \Mpdf\Mpdf();

    // Fetch products from inventory_db using PDO
    $stmt = $pdo->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare HTML content for the PDF
    $html = '<h4>Product List</h4>';
    $html .= '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse;">';
    $html .= '<thead>';
    $html .= '<tr>';
    $html .= '<th>#</th>';
    $html .= '<th>Product Name</th>';
    $html .= '<th>Category</th>';
    $html .= '<th>Price</th>';
    $html .= '<th>Stock</th>';
    $html .= '</tr>';
    $html .= '</thead>';
    $html .= '<tbody>';

    $count = 1;
    foreach ($products as $product) {
        // Fixing the undefined 'stocks' column error
        $stocks = isset($product['stocks']) ? htmlspecialchars($product['stocks']) : 'N/A';

        $html .= '<tr>';
        $html .= '<td>' . $count++ . '</td>';
        $html .= '<td>' . htmlspecialchars($product['product_name']) . '</td>';
        $html .= '<td>' . htmlspecialchars($product['category']) . '</td>';
        $html .= '<td>' . htmlspecialchars($product['price']) . '</td>';
        $html .= '<td>' . $stocks . '</td>';
        $html .= '</tr>';
    }

    $html .= '</tbody>';
    $html .= '</table>';

    // Write HTML to the PDF
    $mpdf->WriteHTML($html);

    // Output the PDF to the browser
    $mpdf->Output('products_list.pdf', 'I');  // 'I' sends the PDF to the browser
    exit;
}
?>

<!-- HTML Form to trigger PDF generation -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate PDF</title>
    <link rel="stylesheet" href="styles/style.css">
</head>
<body>
    <!-- Button to trigger PDF generation -->
    <form method="POST" action="">
        <button type="submit" class="btn btn-primary">Generate PDF</button>
    </form>
</body>
</html>