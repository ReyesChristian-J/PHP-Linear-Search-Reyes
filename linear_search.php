<?php
/**
 * Linear Search Algorithm Implementation
 * 
 * This program demonstrates the Linear Search algorithm, which searches
 * for a target value by checking each element in the array sequentially
 * from the beginning until the target is found or the end is reached.
 * 
 * Time Complexity: O(n) - where n is the number of elements
 * Space Complexity: O(1) - no extra space needed
 */

/**
 * Performs a linear search on an array
 * 
 * Algorithm steps:
 * 1. Start from the first element (index 0)
 * 2. Compare each element with the target value
 * 3. If match is found, return the index
 * 4. If no match after checking all elements, return -1
 * 
 * @param array $array - The array to search through
 * @param mixed $target - The value to search for
 * @return int - The index where target was found, or -1 if not found
 */
function linearSearch($array, $target) {
    // Get the total number of elements in the array
    $length = count($array);
    
    // Loop through each element in the array
    for ($i = 0; $i < $length; $i++) {
        // Compare current element with target value
        // Using == for loose comparison (works for both numbers and strings)
        if ($array[$i] == $target) {
            // Target found! Return the current index
            return $i;
        }
    }
    
    // If we've checked all elements and didn't find the target, return -1
    return -1;
}

// Predefined array with at least 10 elements (mix of numbers)
$dataArray = [15, 42, 8, 25, 67, 91, 33, 12, 56, 78, 19, 88];

// Initialize variables
$searchValue = "";
$searchResult = null;
$searchPerformed = false;

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchValue = $_POST['search_value'];
    $searchPerformed = true;
    
    // Convert input to integer for numeric comparison
    $target = is_numeric($searchValue) ? (int)$searchValue : $searchValue;
    
    // Perform linear search
    $searchResult = linearSearch($dataArray, $target);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linear Search Algorithm</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background: #0f172a;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.15), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(99, 102, 241, 0.15), transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(139, 92, 246, 0.1), transparent 50%);
            z-index: 0;
        }
        
        .container {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(148, 163, 184, 0.1);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            max-width: 800px;
            margin: 50px auto;
            position: relative;
            z-index: 1;
        }
        
        h1 {
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            margin-bottom: 8px;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .subtitle {
            text-align: center;
            color: #94a3b8;
            margin-bottom: 35px;
            font-size: 15px;
            letter-spacing: 0.3px;
        }
        
        .array-display {
            background: rgba(15, 23, 42, 0.6);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(99, 102, 241, 0.2);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        
        .array-display h3 {
            color: #e2e8f0;
            margin-bottom: 15px;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .array-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(70px, 1fr));
            gap: 12px;
        }
        
        .array-item {
            background: linear-gradient(145deg, #1e293b, #0f172a);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid rgba(148, 163, 184, 0.15);
            font-weight: bold;
            color: #cbd5e1;
            font-family: 'Courier New', monospace;
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        
        .array-item:hover {
            transform: translateY(-3px);
            border-color: rgba(129, 140, 248, 0.5);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
        
        .array-item.found {
            background: linear-gradient(145deg, #059669, #047857);
            color: white;
            border-color: #10b981;
            transform: scale(1.1);
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.6);
            animation: pulse 1.5s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 25px rgba(16, 185, 129, 0.6); }
            50% { box-shadow: 0 0 35px rgba(16, 185, 129, 0.8); }
        }
        
        .index-label {
            font-size: 10px;
            color: #64748b;
            display: block;
            margin-top: 5px;
            font-weight: normal;
        }
        
        .search-form {
            background: rgba(15, 23, 42, 0.6);
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(99, 102, 241, 0.2);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #e2e8f0;
            font-size: 14px;
            letter-spacing: 0.3px;
        }
        
        input[type="text"] {
            width: 100%;
            padding: 14px 16px;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 8px;
            font-size: 16px;
            color: #e2e8f0;
            transition: all 0.3s ease;
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(129, 140, 248, 0.1);
            background: rgba(15, 23, 42, 1);
        }
        
        input[type="text"]::placeholder {
            color: #475569;
        }
        
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            letter-spacing: 0.3px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.6);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .result-box {
            padding: 20px 25px;
            border-radius: 10px;
            margin-top: 25px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            border: 1px solid;
            animation: slideIn 0.4s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .result-found {
            background: rgba(5, 150, 105, 0.15);
            color: #34d399;
            border-color: rgba(16, 185, 129, 0.4);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
        }
        
        .result-not-found {
            background: rgba(220, 38, 38, 0.15);
            color: #f87171;
            border-color: rgba(239, 68, 68, 0.4);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.2);
        }
        
        .algorithm-info {
            background: rgba(99, 102, 241, 0.1);
            padding: 20px;
            border-radius: 10px;
            border: 1px solid rgba(129, 140, 248, 0.3);
            margin-top: 30px;
            font-size: 14px;
            color: #cbd5e1;
            line-height: 1.6;
        }
        
        .algorithm-info strong {
            display: block;
            margin-bottom: 8px;
            color: #818cf8;
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Linear Search Algorithm</h1>
        <p class="subtitle">Search for a value in the array using Linear Search</p>
        
        <!-- Display the array -->
        <div class="array-display">
            <h3>📊 Array Contents:</h3>
            <div class="array-items">
                <?php foreach ($dataArray as $index => $value): ?>
                    <div class="array-item <?php echo ($searchPerformed && $searchResult === $index) ? 'found' : ''; ?>">
                        <?php echo $value; ?>
                        <span class="index-label">index: <?php echo $index; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Search form -->
        <div class="search-form">
            <form method="POST">
                <label for="search_value">Enter value to search:</label>
                <input 
                    type="text" 
                    id="search_value" 
                    name="search_value" 
                    placeholder="e.g., 25"
                    value="<?php echo htmlspecialchars($searchValue); ?>"
                    required
                    autofocus
                >
                <button type="submit">🔎 Search</button>
            </form>
        </div>
        
        <!-- Display search results -->
        <?php if ($searchPerformed): ?>
            <?php if ($searchResult !== -1): ?>
                <div class="result-box result-found">
                    ✅ <?php echo htmlspecialchars($searchValue); ?> found at index <?php echo $searchResult; ?>.
                </div>
            <?php else: ?>
                <div class="result-box result-not-found">
                    ❌ <?php echo htmlspecialchars($searchValue); ?> not found in the array.
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- Algorithm information -->
        <div class="algorithm-info">
            <strong>ℹ️ How Linear Search Works:</strong>
            Linear Search checks each element in the array sequentially from start to end until it finds the target value or reaches the end of the array. It has a time complexity of O(n), making it simple but not the most efficient for large datasets.
        </div>
    </div>
</body>
</html>