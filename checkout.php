<?php
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header('Location: login.php');
    exit();
}

// Get product details if product_id is provided
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
$product = null;

if ($product_id > 0) {
    $query = "SELECT p.*, u.username as seller_name FROM products p 
              JOIN users u ON p.seller_id = u.id 
              WHERE p.id = $product_id AND p.stock > 0";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    }
}

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['place_order'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
    
    // Get product details
    $product_query = "SELECT * FROM products WHERE id = $product_id";
    $product_result = mysqli_query($conn, $product_query);
    $product_data = mysqli_fetch_assoc($product_result);
    
    if ($product_data && $product_data['stock'] >= $quantity) {
        $total_amount = $product_data['price'] * $quantity;
        $customer_id = $_SESSION['user_id'];
        
        // Create order
        $order_query = "INSERT INTO orders (customer_id, total_amount, payment_method, shipping_address, status) 
                        VALUES ($customer_id, $total_amount, '$payment_method', '$shipping_address', 'pending')";
        
        if (mysqli_query($conn, $order_query)) {
            $order_id = mysqli_insert_id($conn);
            
            // Add order item
            $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                          VALUES ($order_id, $product_id, $quantity, {$product_data['price']})";
            mysqli_query($conn, $item_query);
            
            // Update stock
            $new_stock = $product_data['stock'] - $quantity;
            $update_stock = "UPDATE products SET stock = $new_stock WHERE id = $product_id";
            mysqli_query($conn, $update_stock);
            
            $success = "Order placed successfully! Order ID: #$order_id";
        } else {
            $error = "Error placing order: " . mysqli_error($conn);
        }
    } else {
        $error = "Product out of stock or insufficient quantity";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - E-Shopping</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container {
            max-width: 800px;
            margin: 3rem auto;
            background: #0d1117;
            padding: 3rem;
            border-radius: 12px;
            border: 1px solid #30363d;
        }
        
        .checkout-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .checkout-header h2 {
            color: #c9d1d9;
            margin-bottom: 0.5rem;
        }
        
        .product-summary {
            background: #161b22;
            padding: 2rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid #30363d;
        }
        
        .product-summary h3 {
            color: #c9d1d9;
            margin-bottom: 1rem;
        }
        
        .product-info {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }
        
        .product-img-checkout {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-details {
            flex: 1;
        }
        
        .product-details h4 {
            color: #c9d1d9;
            margin-bottom: 0.5rem;
        }
        
        .product-details p {
            color: #8b949e;
            margin-bottom: 0.3rem;
        }
        
        .payment-methods {
            margin: 2rem 0;
        }
        
        .payment-methods h3 {
            color: #c9d1d9;
            margin-bottom: 1.5rem;
        }
        
        .payment-option {
            background: #161b22;
            border: 2px solid #30363d;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .payment-option:hover {
            border-color: #58a6ff;
        }
        
        .payment-option input[type="radio"] {
            width: 20px;
            height: 20px;
        }
        
        .payment-option.selected {
            border-color: #238636;
            background: rgba(35, 134, 54, 0.1);
        }
        
        .payment-form-details {
            display: none;
            margin-bottom: 1.5rem;
            animation: slideDown 0.3s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .payment-icon {
            font-size: 2rem;
        }
        
        .payment-info {
            flex: 1;
        }
        
        .payment-info strong {
            display: block;
            color: #c9d1d9;
            margin-bottom: 0.3rem;
        }
        
        .payment-info span {
            color: #8b949e;
            font-size: 0.9rem;
        }
        
        .order-total {
            background: #161b22;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
            border: 1px solid #30363d;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            color: #8b949e;
        }
        
        .total-row.final {
            font-size: 1.5rem;
            font-weight: bold;
            color: #3fb950;
            padding-top: 1rem;
            border-top: 1px solid #30363d;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1>E-Shopping</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="customer/dashboard.php">My Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="checkout-container">
        <div class="checkout-header">
            <h2>Checkout</h2>
            <p style="color: #8b949e;">Complete your purchase</p>
        </div>

        <?php if (isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="customer/dashboard.php" class="btn">View My Orders</a>
                <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
            </div>
        <?php elseif (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="products.php" class="btn">Back to Products</a>
            </div>
        <?php elseif ($product): ?>
            <form method="POST" action="">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <!-- Product Summary -->
                <div class="product-summary">
                    <h3>Order Summary</h3>
                    <div class="product-info">
                        <?php if ($product['image']): ?>
                            <img src="uploads/<?php echo $product['image']; ?>" alt="Product" class="product-img-checkout">
                        <?php else: ?>
                            <div class="product-img-checkout" style="background: #161b22; display: flex; align-items: center; justify-content: center;">📦</div>
                        <?php endif; ?>
                        <div class="product-details">
                            <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                            <p>Seller: <?php echo htmlspecialchars($product['seller_name']); ?></p>
                            <p>Price: $<?php echo number_format($product['price'], 2); ?></p>
                            <p>Available Stock: <?php echo $product['stock']; ?></p>
                        </div>
                    </div>
                </div>

                <!-- Quantity -->
                <div class="product-form">
                    <label>Quantity:</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required id="quantity">
                </div>

                <!-- Shipping Address -->
                <div class="product-form">
                    <label>Shipping Address:</label>
                    <textarea name="shipping_address" placeholder="Enter your full shipping address" required rows="3"></textarea>
                </div>

                <!-- Payment Methods -->
                <div class="payment-methods">
                    <h3>Select Payment Method</h3>
                    
                    <label class="payment-option" onclick="showPaymentForm('cod')">
                        <input type="radio" name="payment_method" value="Cash on Delivery" checked>
                        <div class="payment-icon">💵</div>
                        <div class="payment-info">
                            <strong>Cash on Delivery</strong>
                            <span>Pay when you receive your order</span>
                        </div>
                    </label>
                    <div id="cod-form" class="payment-form-details" style="display: block;">
                        <p style="color: #8b949e; padding: 1rem; background: #161b22; border-radius: 8px;">
                            ✓ No payment required now<br>
                            ✓ Pay cash to delivery person<br>
                            ✓ Inspect product before payment
                        </p>
                    </div>

                    <label class="payment-option" onclick="showPaymentForm('mobile')">
                        <input type="radio" name="payment_method" value="Mobile Money">
                        <div class="payment-icon">📱</div>
                        <div class="payment-info">
                            <strong>Mobile Money</strong>
                            <span>Pay via mobile money transfer</span>
                        </div>
                    </label>
                    <div id="mobile-form" class="payment-form-details">
                        <div style="padding: 1.5rem; background: #161b22; border-radius: 8px; border: 1px solid #30363d;">
                            <h4 style="color: #c9d1d9; margin-bottom: 1rem;">📱 Mobile Money Payment</h4>
                            
                            <div style="background: linear-gradient(135deg, #238636 0%, #2ea043 100%); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem; text-align: center;">
                                <p style="color: white; font-size: 0.9rem; margin-bottom: 0.5rem;">Send payment to:</p>
                                <h3 style="color: white; font-size: 2rem; margin: 0.5rem 0; letter-spacing: 2px;">0798662172</h3>
                                <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem; font-weight: bold;">Manishimwe Emmanuel</p>
                                <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem;">Mobile Money Account</p>
                            </div>
                            
                            <div style="background: #0d1117; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                                <h5 style="color: #58a6ff; margin-bottom: 0.8rem;">How to Pay:</h5>
                                <ol style="color: #8b949e; padding-left: 1.5rem; line-height: 1.8;">
                                    <li>Open your mobile money app</li>
                                    <li>Select "Send Money"</li>
                                    <li>Enter Number: <strong style="color: #3fb950;">0798662172</strong></li>
                                    <li>Recipient: <strong style="color: #3fb950;">Manishimwe Emmanuel</strong></li>
                                    <li>Enter the amount shown below</li>
                                    <li>Complete the transaction</li>
                                    <li>Save your transaction reference</li>
                                </ol>
                            </div>
                            
                            <div class="product-form">
                                <label>Your Phone Number (for confirmation):</label>
                                <input type="tel" id="mobile-number" placeholder="e.g., 0712345678" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <label>Transaction Reference (after payment):</label>
                                <input type="text" id="mobile-reference" placeholder="Enter transaction ID" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <p style="color: #8b949e; font-size: 0.9rem; margin-top: 1rem; padding: 0.8rem; background: rgba(88, 166, 255, 0.1); border-radius: 5px; border-left: 3px solid #58a6ff;">
                                    ⚠️ <strong style="color: #c9d1d9;">Important:</strong> Make payment before placing order<br>
                                    ✓ Your order will be confirmed once payment is verified
                                </p>
                            </div>
                        </div>
                    </div>

                    <label class="payment-option" onclick="showPaymentForm('momopay')">
                        <input type="radio" name="payment_method" value="MoMo Pay">
                        <div class="payment-icon">💳</div>
                        <div class="payment-info">
                            <strong>MoMo Pay</strong>
                            <span>Pay via MoMo Pay account</span>
                        </div>
                    </label>
                    <div id="momopay-form" class="payment-form-details">
                        <div style="padding: 1.5rem; background: #161b22; border-radius: 8px; border: 1px solid #30363d;">
                            <h4 style="color: #c9d1d9; margin-bottom: 1rem;">💳 MoMo Pay Payment</h4>
                            
                            <div style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%); padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem; text-align: center;">
                                <p style="color: white; font-size: 0.9rem; margin-bottom: 0.5rem;">Send payment to:</p>
                                <h3 style="color: white; font-size: 2rem; margin: 0.5rem 0; letter-spacing: 2px;">1236765</h3>
                                <p style="color: rgba(255,255,255,0.9); font-size: 1.1rem; font-weight: bold;">Emmanuel</p>
                                <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem;">MoMo Pay Code</p>
                            </div>
                            
                            <div style="background: #0d1117; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                                <h5 style="color: #58a6ff; margin-bottom: 0.8rem;">How to Pay:</h5>
                                <ol style="color: #8b949e; padding-left: 1.5rem; line-height: 1.8;">
                                    <li>Open your MoMo Pay app</li>
                                    <li>Select "Send Money"</li>
                                    <li>Enter Code: <strong style="color: #a78bfa;">1236765</strong></li>
                                    <li>Recipient: <strong style="color: #a78bfa;">Emmanuel</strong></li>
                                    <li>Enter the amount shown below</li>
                                    <li>Complete the transaction</li>
                                    <li>Save your transaction reference</li>
                                </ol>
                            </div>
                            
                            <div class="product-form">
                                <label>Your Phone Number (for confirmation):</label>
                                <input type="tel" id="momopay-number" placeholder="e.g., 0712345678" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <label>Transaction Reference (after payment):</label>
                                <input type="text" id="momopay-reference" placeholder="Enter transaction ID" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <p style="color: #8b949e; font-size: 0.9rem; margin-top: 1rem; padding: 0.8rem; background: rgba(139, 92, 246, 0.1); border-radius: 5px; border-left: 3px solid #8b5cf6;">
                                    ⚠️ <strong style="color: #c9d1d9;">Important:</strong> Make payment before placing order<br>
                                    ✓ Your order will be confirmed once payment is verified
                                </p>
                            </div>
                        </div>
                    </div>

                    <label class="payment-option" onclick="showPaymentForm('bank')">
                        <input type="radio" name="payment_method" value="Bank Transfer">
                        <div class="payment-icon">🏦</div>
                        <div class="payment-info">
                            <strong>Bank Transfer</strong>
                            <span>Direct bank account transfer</span>
                        </div>
                    </label>
                    <div id="bank-form" class="payment-form-details">
                        <div style="padding: 1.5rem; background: #161b22; border-radius: 8px; border: 1px solid #30363d;">
                            <h4 style="color: #c9d1d9; margin-bottom: 1rem;">Bank Transfer Instructions</h4>
                            <div style="background: #0d1117; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                                <p style="color: #8b949e; margin-bottom: 0.5rem;"><strong style="color: #c9d1d9;">Bank Name:</strong> E-Shopping Bank</p>
                                <p style="color: #8b949e; margin-bottom: 0.5rem;"><strong style="color: #c9d1d9;">Account Name:</strong> Manishimwe Emmanuel</p>
                                <p style="color: #8b949e; margin-bottom: 0.5rem;"><strong style="color: #c9d1d9;">Account Number:</strong> 4025101286538</p>
                                <p style="color: #8b949e;"><strong style="color: #c9d1d9;">Swift Code:</strong> ESHOPXXX</p>
                            </div>
                            <div class="product-form">
                                <label>Transaction Reference Number:</label>
                                <input type="text" id="bank-reference" placeholder="Enter your transaction reference" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <p style="color: #8b949e; font-size: 0.9rem; margin-top: 1rem;">
                                    ⚠️ Please transfer the exact amount shown above<br>
                                    📧 Upload proof of payment after placing order
                                </p>
                            </div>
                        </div>
                    </div>

                    <label class="payment-option" onclick="showPaymentForm('card')">
                        <input type="radio" name="payment_method" value="Credit Card">
                        <div class="payment-icon">💳</div>
                        <div class="payment-info">
                            <strong>Credit/Debit Card</strong>
                            <span>Visa, Mastercard, American Express</span>
                        </div>
                    </label>
                    <div id="card-form" class="payment-form-details">
                        <div style="padding: 1.5rem; background: #161b22; border-radius: 8px; border: 1px solid #30363d;">
                            <h4 style="color: #c9d1d9; margin-bottom: 1rem;">Card Details</h4>
                            <div class="product-form">
                                <label>Card Number:</label>
                                <input type="text" id="card-number" placeholder="1234 5678 9012 3456" maxlength="19" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <label>Cardholder Name:</label>
                                <input type="text" id="card-name" placeholder="Name on card" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                                    <div>
                                        <label>Expiry Date:</label>
                                        <input type="text" id="card-expiry" placeholder="MM/YY" maxlength="5" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                    </div>
                                    <div>
                                        <label>CVV:</label>
                                        <input type="text" id="card-cvv" placeholder="123" maxlength="3" style="width: 100%; padding: 0.8rem; background: #0d1117; color: #c9d1d9; border: 1px solid #30363d; border-radius: 5px;">
                                    </div>
                                </div>
                                
                                <p style="color: #8b949e; font-size: 0.9rem; margin-top: 1rem;">
                                    🔒 Your card details are encrypted and secure<br>
                                    ✓ Accepted: Visa, Mastercard, Amex
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Total -->
                <div class="order-total">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">$<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Shipping:</span>
                        <span>Free</span>
                    </div>
                    <div class="total-row final">
                        <span>Total:</span>
                        <span id="total">$<?php echo number_format($product['price'], 2); ?></span>
                    </div>
                </div>

                <button type="submit" name="place_order" class="btn" style="width: 100%; padding: 1.2rem; font-size: 1.1rem;">Place Order</button>
            </form>

            <script>
                // Update total when quantity changes
                const quantityInput = document.getElementById('quantity');
                const pricePerUnit = <?php echo $product['price']; ?>;
                
                quantityInput.addEventListener('input', function() {
                    const quantity = parseInt(this.value) || 1;
                    const subtotal = pricePerUnit * quantity;
                    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
                    document.getElementById('total').textContent = '$' + subtotal.toFixed(2);
                });

                // Show/hide payment forms
                function showPaymentForm(type) {
                    // Hide all forms
                    document.querySelectorAll('.payment-form-details').forEach(form => {
                        form.style.display = 'none';
                    });
                    
                    // Show selected form
                    document.getElementById(type + '-form').style.display = 'block';
                    
                    // Update selected style
                    document.querySelectorAll('.payment-option').forEach(opt => opt.classList.remove('selected'));
                    event.currentTarget.classList.add('selected');
                }

                // Highlight selected payment method
                const paymentOptions = document.querySelectorAll('.payment-option');
                paymentOptions.forEach(option => {
                    option.addEventListener('click', function() {
                        paymentOptions.forEach(opt => opt.classList.remove('selected'));
                        this.classList.add('selected');
                    });
                });

                // Format card number
                const cardNumber = document.getElementById('card-number');
                if (cardNumber) {
                    cardNumber.addEventListener('input', function(e) {
                        let value = e.target.value.replace(/\s/g, '');
                        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                        e.target.value = formattedValue;
                    });
                }

                // Format expiry date
                const cardExpiry = document.getElementById('card-expiry');
                if (cardExpiry) {
                    cardExpiry.addEventListener('input', function(e) {
                        let value = e.target.value.replace(/\D/g, '');
                        if (value.length >= 2) {
                            value = value.slice(0, 2) + '/' + value.slice(2, 4);
                        }
                        e.target.value = value;
                    });
                }
            </script>
        <?php else: ?>
            <div class="error">Product not found or out of stock</div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="products.php" class="btn">Back to Products</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
