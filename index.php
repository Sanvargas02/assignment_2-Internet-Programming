<?php
/**
 * IST105 Assignment 2 - PHP Web Interface
 * This script provides a web interface for the Python calculator
 * and displays the calculation results
 */

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Get input values from GET parameters or use defaults
$a = isset($_GET['a']) ? floatval($_GET['a']) : 2.0;
$b = isset($_GET['b']) ? floatval($_GET['b']) : 5.0;
$c = isset($_GET['c']) ? floatval($_GET['c']) : 3.0;

// Validate inputs
$errors = [];
if ($a == 0) {
    $errors[] = "Parameter 'a' cannot be zero (division by zero).";
}
if (!is_numeric($_GET['a'] ?? '') && isset($_GET['a'])) {
    $errors[] = "Parameter 'a' must be a valid number.";
}
if (!is_numeric($_GET['b'] ?? '') && isset($_GET['b'])) {
    $errors[] = "Parameter 'b' must be a valid number.";
}
if (!is_numeric($_GET['c'] ?? '') && isset($_GET['c'])) {
    $errors[] = "Parameter 'c' must be a valid number.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IST105 Assignment 2 - Python Calculator Interface</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f2f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #007acc, #0099ff);
            color: white;
            border-radius: 8px;
        }
        .form-section {
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 30px;
            border: 2px solid #e0e0e0;
        }
        .input-group {
            display: inline-block;
            margin: 10px 15px;
        }
        .input-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .input-group input {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            width: 100px;
            font-size: 16px;
        }
        .input-group input:focus {
            border-color: #007acc;
            outline: none;
        }
        .calculate-btn {
            background: linear-gradient(135deg, #28a745, #34ce57);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin: 10px 15px;
            transition: all 0.3s ease;
        }
        .calculate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .error {
            color: #dc3545;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .formula {
            text-align: center;
            font-size: 18px;
            margin: 20px 0;
            padding: 15px;
            background-color: #e8f4fd;
            border-left: 4px solid #007acc;
        }
        .result-section {
            margin-top: 20px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        .loading {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>IST105 Assignment 2</h1>
            <h2>Python Calculator Web Interface</h2>
            <p>Enter values for a, b, and c to calculate the result</p>
        </div>

        <div class="formula">
            <strong>Formula:</strong> Result = (√(c³) ÷ a) × 10 + b
        </div>

        <div class="form-section">
            <h3>Enter Parameters:</h3>
            <form method="GET" action="">
                <div class="input-group">
                    <label for="a">Value of a:</label>
                    <input type="number" step="any" id="a" name="a" value="<?php echo htmlspecialchars($a); ?>" required>
                </div>
                
                <div class="input-group">
                    <label for="b">Value of b:</label>
                    <input type="number" step="any" id="b" name="b" value="<?php echo htmlspecialchars($b); ?>" required>
                </div>
                
                <div class="input-group">
                    <label for="c">Value of c:</label>
                    <input type="number" step="any" id="c" name="c" value="<?php echo htmlspecialchars($c); ?>" required>
                </div>
                
                <button type="submit" class="calculate-btn">Calculate Result</button>
            </form>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error">
                <h4>Input Errors:</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="result-section">
                <h3>Calculation Results:</h3>
                <p><strong>Current inputs:</strong> a = <?php echo $a; ?>, b = <?php echo $b; ?>, c = <?php echo $c; ?></p>
                
                <?php
                // Execute the Python script and capture output
                $python_script_path = '/var/www/html/calculate.py';
                
                // Check if Python script exists
                if (!file_exists($python_script_path)) {
                    echo '<div class="error">Error: calculate.py script not found at ' . $python_script_path . '</div>';
                } else {
                    // Execute Python script with parameters
                    $command = escapeshellcmd("python3 $python_script_path " . escapeshellarg($a) . " " . escapeshellarg($b) . " " . escapeshellarg($c));
                    $output = shell_exec($command . " 2>&1");
                    
                    if ($output === null || empty(trim($output))) {
                        echo '<div class="error">Error: No output received from Python script. Check script permissions and Python installation.</div>';
                        
                        // Provide debugging information
                        echo '<div class="error">';
                        echo '<h4>Debugging Information:</h4>';
                        echo '<p><strong>Command executed:</strong> ' . htmlspecialchars($command) . '</p>';
                        echo '<p><strong>Script path:</strong> ' . $python_script_path . '</p>';
                        echo '<p><strong>File permissions:</strong> ';
                        if (is_readable($python_script_path)) {
                            echo 'Readable ';
                        }
                        if (is_executable($python_script_path)) {
                            echo 'Executable';
                        } else {
                            echo 'NOT Executable - Run: sudo chmod +x ' . $python_script_path;
                        }
                        echo '</p>';
                        echo '</div>';
                    } else {
                        // Display the Python script output
                        echo $output;
                    }
                }
                ?>
            </div>
        <?php endif; ?>

        <div style="margin-top: 30px; padding: 20px; background-color: #f8f9fa; border-radius: 8px;">
            <h4>Usage Instructions:</h4>
            <p>You can also call this calculator directly with URL parameters:</p>
            <code>
                http://<?php echo $_SERVER['SERVER_NAME'] . $_SERVER['PHP_SELF']; ?>?a=2&b=5&c=3
            </code>
            <br><br>
            <p><strong>Note:</strong> Make sure the calculate.py file has execute permissions:</p>
            <code>sudo chmod +x /var/www/html/calculate.py</code>
        </div>
    </div>
</body>
</html>