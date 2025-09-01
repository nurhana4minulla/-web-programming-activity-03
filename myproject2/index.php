<?php 

    $product_name = $category = $price = $stock_quantity = $expiration_date = $status = ""; 
    $product_name_error = $category_error = $price_error = $stock_error = $expiry_error = $status_error="";


    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $product_name = trim(htmlspecialchars($_POST["product_name"]));
        $category = trim(htmlspecialchars($_POST["category"]));
        $price = trim(htmlspecialchars($_POST["price"]));
        $stock_quantity = trim(htmlspecialchars($_POST["stock_quantity"]));
        $expiration_date = trim(htmlspecialchars($_POST["expiration_date"]));
        $status = trim(htmlspecialchars($_POST["status"]));

        //for product name
        if(empty($product_name)){
            $product_name_error = "Product name is required";
        }

        //for category
        if(empty($category)){
            $category_error = "Category is required";
        }
        
        //for price
        if(empty($price)){
            $price_error = "Price is required";
        }elseif(!is_numeric($price) || $price < 1){
            $price_error = "Price must be a valid number and should be greater to zero";
        }
        
        //for stock
        if(empty($stock_quantity)){
            $stock_error = "Stock quantity is required";
        }elseif(!is_numeric($stock_quantity) || $stock_quantity <= 0){
            $stock_error = "Stock quantity must be a valid number and should be greater to zero";
        }
        
        //for expiry
        if(empty($expiration_date)){
            $expiry_error = "Expiry date is required";
        }elseif(strtotime($expiration_date) < strtotime(date("Y-m-d"))){
            $expiry_error = "Expiry date must be greater than current date";
        }
        
        //for status
        if(empty($status)){
            $status_error = "Status is required";
        }

        if(empty($product_name_error) && empty($category_error) && empty($price_error) && empty($stock_error) && empty($expiration_error) && empty($status_error))
        {
                header ("Location: redirect.php");
                exit;
       }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grocery Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

 <div class="container">
    <h2>Store Product Management</h2>

       <!-- 1.4 When the GET method is used, the data entered in the input fields is displayed in the URL’s query string.
        On the other hand, when the POST method is used, the input data is not visible in the URL after submitting the form. -->

    <form action="" method="post">

        <div class="form-grp">
            <label for="">Product Name: </label><br>
            <input type="text" name="product_name" id="product_name" value="<?php echo $product_name; ?>" >
            <p class="error"> <?php echo $product_name_error; ?></p>
        </div>

        <div class="form-grp">
            <label >Category: </label><br>
            <select name="category" id="" >
                <option value="">Select Category</option>
                <option value="Category A" <?php if($category == "Category A") echo "selected"; ?>>Category A</option>
                <option value="Category B" <?php if($category == "Category B") echo "selected"; ?>>Category B</option>
                <option value="Category C" <?php if($category == "Category C") echo "selected"; ?>>Category C</option>
                <option value="Category D" <?php if($category == "Category D") echo "selected"; ?>>Category D</option>
            </select>
            <p class="error"><?php echo $category_error ?></p>
        </div>

        <div class="form-grp">
            <label>Price (&#8369;):</label><br>
            <input type="number" name="price" step="0.01" value="<?php echo $price; ?>" >
            <p class="error"> <?php echo $price_error; ?> </p>
        </div>

        <div class="form-grp">
            <label>Stock Quantity:</label><br>
            <input type="number" name="stock_quantity" min="0" value="<?php echo $stock_quantity; ?>" >
            <p class="error"><?php echo $stock_error; ?></p>
        </div>

        <div class="form-grp">
            <label>Expiry Date:</label><br>
            <input type="date" name="expiration_date" value="<?php echo $expiration_date; ?>">
            <p class="error"><?php echo $expiry_error; ?></p>
        </div>

        <div class="form-grp">
            <label>Status: </label>
            <input  type="radio" name="status" value="active" <?php if($status == "active") echo "checked"; ?>>Active<br>
            <input  type="radio" name="status" value="inactive" <?php if($status == "inactive") echo "checked"; ?>>Inactive<br>
            <p class="error"> <?php echo $status_error; ?> </p>
            
        </div>
        <div class="btn">
             <input type="submit" value="Save Product"> 
        </div>
       
    </form>
 </div>

</body>
</html>
