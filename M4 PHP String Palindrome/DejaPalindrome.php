<!-- DeJanae Faison CSD440-->
<!-- M4: Palindrom Checker DUE 11.9.25 -->

<?php

    //Normalize String Function
    function normalizeString(string $word): string {
        // Remove non-alphanumeric characters and convert to lowercase
        $word = strtolower(preg_replace("/[^A-Za-z0-9]/", '', $word));
        return $word;
    }

    //Reverse String Function
    function reverseString(string $reversedWord): string {
        // Normalize the string before reversing
        $reversedWord = normalizeString($reversedWord);
        // Reverse the normalized string
        return strrev($reversedWord);
    }

    //Palindrome Checker Function
    function palindromeChecker(string $word): string {
        $normalizedWord = normalizeString($word);
        $reversedWord = reverseString($word);
        // Compare normalized and reversed strings
        if ($normalizedWord === $reversedWord) {
            return "is a Palindrome!";
        } else {
            return "is NOT a Palindrome.";
        }
    }

    function palindromeTag( string $word): int{
        palindromeChecker($word);
        if (palindromeChecker($word) === "is a Palindrome!"){
            // If the word is a palindrome, return 1
            return 1;
        } else {
            // If the word is not a palindrome, return 0
            return 0;
        }
    }

    //Array of Words to Check
    $wordArray = ["madam","palindrome","nurses run","Hello World!","race car","A man, a plan, a canal, Panama",
        "Backwards","CSD440","bob"];

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>=| Palindrome Checker |=</title>
    </head>
    <body>
        <h1>Palindrome Checker</h1>
        <table>
            <tr>
                <th> Original Word </th>
                <th> Normalized </th>
                <th> Reversed </th>
                <th> Result </th>
            </tr>
            <!-- For Each Word in Array place in table row-->
            <?php foreach ($wordArray as $word): 
                // Get palindrome tag for styling
                $tag = palindromeTag($word);
                // Determine class name based on palindrome status
                if($tag === 1){
                    $className = "isPalindrome";
                } else {
                    $className = "notPalindrome";
                }
            ?>
            <!-- Assign class name for styling -->
            <tr class="<?php echo $className;?>">
            <!--For each word in the array call the functions-->
                <td> <?php echo $word ?> </td>
                <td> <?php echo normalizeString($word) ?> </td>
                <td> <?php echo reverseString($word) ?> </td>
                <td> <?php echo palindromeChecker($word) ?> </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </body>

    <!--CSS Styling-->
    <style>
        body{
            background: #adbbc7ff;
        }
        h1{
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
        }
        table{
            width: 100%;
            border: 2px solid black;
            border-collapse: collapse;
            font-family: Arial, Helvetica, sans-serif;
            
        }
        th, td{
            border: 1px solid black;
            padding: 10px;
            text-align: center;
            
        }
        th{
            background-color: #410047ff;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            font-weight: bolder;
        }

        .notPalindrome{
            background-color: #ff4c4cff;
        }
        .isPalindrome{
            background-color: #4cff4c;
        }

    </style>
</html>