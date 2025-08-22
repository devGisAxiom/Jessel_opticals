<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Low Stock Alert - Jessal Opticals</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(310deg, #2152ff, #21d4fd);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .alert-box {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }
        .alert-box h2 {
            color: #856404;
            margin: 0 0 10px 0;
            font-size: 18px;
        }
        .alert-box p {
            color: #856404;
            margin: 0;
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .products-table th {
            background: linear-gradient(310deg, #2152ff, #21d4fd);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .products-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        .products-table tr:hover {
            background-color: #f8f9fa;
        }
        .stock-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .stock-low {
            background-color: #ffc107;
            color: #856404;
        }
        .stock-critical {
            background-color: #dc3545;
            color: white;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
        }
        .action-button {
            display: inline-block;
            background: linear-gradient(310deg, #2152ff, #21d4fd);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            margin-top: 20px;
        }
        .action-button:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚨 Low Stock Alert</h1>
            <p>Jessal Opticals Inventory Management</p>
        </div>
        
        <div class="content">
            <div class="alert-box">
                <h2>⚠️ Attention Required</h2>
                <p>We have identified <strong>{{ count($lowStockProducts) }} product(s)</strong> with stock levels below the threshold of <strong>{{ $threshold }} items</strong>. Please review and take necessary action to restock these items.</p>
            </div>

            @if(count($lowStockProducts) > 0)
                <h3 style="color: #2152ff; margin-bottom: 15px;">📋 Low Stock Products</h3>
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Current Stock</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->sku)
                                    <br><small style="color: #6c757d;">SKU: {{ $product->sku }}</small>
                                @endif
                            </td>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            <td>
                                <strong>{{ $product->current_stock }}</strong> items
                            </td>
                            <td>
                                @if($product->current_stock == 0)
                                    <span class="stock-badge stock-critical">Out of Stock</span>
                                @else
                                    <span class="stock-badge stock-low">Low Stock</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ url('/products') }}" class="action-button">
                    📦 View All Products
                </a>
            </div>

            <div style="margin-top: 25px; padding: 20px; background-color: #e3f2fd; border-radius: 8px; border-left: 4px solid #2196f3;">
                <h4 style="color: #1976d2; margin: 0 0 10px 0;">💡 Recommended Actions:</h4>
                <ul style="color: #1976d2; margin: 0; padding-left: 20px;">
                    <li>Review current stock levels and sales trends</li>
                    <li>Place orders for products with critical stock levels</li>
                    <li>Update inventory management system</li>
                    <li>Consider adjusting reorder points if needed</li>
                </ul>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Jessal Opticals</strong></p>
            <p>This is an automated notification from your inventory management system.</p>
            <p>Generated on: {{ now()->format('F j, Y \a\t g:i A') }}</p>
        </div>
    </div>
</body>
</html>

