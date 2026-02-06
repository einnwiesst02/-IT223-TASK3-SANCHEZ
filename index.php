<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Functions Demo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: white;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        code {
            background-color: #f1f1f1;
            padding: 2px 4px;
            border-radius: 3px;
            font-family: 'Courier New', monospace;
        }
        a {
            color: #2196F3;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .function-name {
            font-weight: bold;
            color: #2E7D32;
        }
        .description {
            max-width: 300px;
        }
        .example-code {
            font-family: 'Courier New', monospace;
            background-color: #e8f5e8;
            padding: 4px;
            border-radius: 3px;
        }
        @media screen and (max-width: 768px) {
            table {
                font-size: 14px;
            }
            th, td {
                padding: 8px;
            }
            .description {
                max-width: 200px;
            }
        }
    </style>
</head>
<body>
    <h1>SQL Functions Demonstration</h1>
    <p>This page demonstrates various MySQL SQL functions using the <code>demonstrate_functions</code> table. Click "View Output" to see the actual results.</p>
    <table>
        <thead>
            <tr>
                <th>SQL Function</th>
                <th>Description</th>
                <th>Example Code</th>
                <th>Example Output</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="4" style="background-color: #ddd; font-weight: bold; text-align: center;">MySQL String Functions</td></tr>
            <tr><td class="function-name"><code>ASCII</code></td><td class="description">Returns the ASCII value of a character</td><td class="example-code">SELECT ASCII(LEFT(first_name, 1)) FROM demonstrate_functions LIMIT 5</td><td><a href="ascii.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CHAR</code></td><td class="description">Converts an integer to a string</td><td class="example-code">SELECT CHAR(65)</td><td><a href="char.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CHAR_LENGTH</code></td><td class="description">Returns the length of a string (in characters)</td><td class="example-code">SELECT CHAR_LENGTH(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="char_length.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CHARACTER_LENGTH</code></td><td class="description">Synonym for CHAR_LENGTH()</td><td class="example-code">SELECT CHARACTER_LENGTH(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="character_length.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CONCAT</code></td><td class="description">Concatenates two or more strings</td><td class="example-code">SELECT CONCAT(first_name, ' ', last_name) FROM demonstrate_functions LIMIT 5</td><td><a href="concat.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CONCAT_WS</code></td><td class="description">Concatenates two or more strings with a separator</td><td class="example-code">SELECT CONCAT_WS(' ', first_name, last_name) FROM demonstrate_functions LIMIT 5</td><td><a href="concat_ws.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ELT</code></td><td class="description">Returns the Nth element of a string list</td><td class="example-code">SELECT ELT(2, 'a', 'b', 'c')</td><td><a href="elt.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>EXPORT_SET</code></td><td class="description">Returns a string where each bit in bits is set</td><td class="example-code">SELECT EXPORT_SET(5, 'Y', 'N', ',', 4)</td><td><a href="export_set.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>FIELD</code></td><td class="description">Returns the index position of a value in a list</td><td class="example-code">SELECT FIELD('b', 'a', 'b', 'c')</td><td><a href="field.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>FIND_IN_SET</code></td><td class="description">Returns the position of a string within a list of strings</td><td class="example-code">SELECT FIND_IN_SET('b', 'a,b,c')</td><td><a href="find_in_set.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>FORMAT</code></td><td class="description">Formats a number with thousand separators</td><td class="example-code">SELECT FORMAT(Id, 2) FROM demonstrate_functions LIMIT 5</td><td><a href="format.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>HEX</code></td><td class="description">Returns the hexadecimal representation of a number</td><td class="example-code">SELECT HEX(Id) FROM demonstrate_functions LIMIT 5</td><td><a href="hex.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>INSERT</code></td><td class="description">Inserts a string within a string at the specified position</td><td class="example-code">SELECT INSERT(first_name, 2, 0, 'X') FROM demonstrate_functions LIMIT 5</td><td><a href="insert.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>INSTR</code></td><td class="description">Returns the position of the first occurrence of a string in a string</td><td class="example-code">SELECT INSTR(first_name, 'a') FROM demonstrate_functions LIMIT 5</td><td><a href="instr.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LCASE</code></td><td class="description">Converts a string to lower-case</td><td class="example-code">SELECT LCASE(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="lcase.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LEFT</code></td><td class="description">Extracts a number of characters from a string (starting from left)</td><td class="example-code">SELECT LEFT(first_name, 3) FROM demonstrate_functions LIMIT 5</td><td><a href="left.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LENGTH</code></td><td class="description">Returns the length of a string (in bytes)</td><td class="example-code">SELECT LENGTH(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="length.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOCATE</code></td><td class="description">Finds the position of a substring in a string</td><td class="example-code">SELECT LOCATE('a', first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="locate.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOWER</code></td><td class="description">Converts a string to lower-case</td><td class="example-code">SELECT LOWER(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="lower.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LPAD</code></td><td class="description">Left-pads a string with another string</td><td class="example-code">SELECT LPAD(first_name, 10, '*') FROM demonstrate_functions LIMIT 5</td><td><a href="lpad.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LTRIM</code></td><td class="description">Removes leading spaces from a string</td><td class="example-code">SELECT LTRIM(CONCAT('  ', first_name)) FROM demonstrate_functions LIMIT 5</td><td><a href="ltrim.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MAKE_SET</code></td><td class="description">Returns a set of bitstrings</td><td class="example-code">SELECT MAKE_SET(1 | 4, 'a', 'b', 'c', 'd')</td><td><a href="make_set.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MID</code></td><td class="description">Extracts a substring from a string (starting at any position)</td><td class="example-code">SELECT MID(first_name, 2, 3) FROM demonstrate_functions LIMIT 5</td><td><a href="mid.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ORD</code></td><td class="description">Returns the Unicode of the leftmost character of a string</td><td class="example-code">SELECT ORD(LEFT(first_name, 1)) FROM demonstrate_functions LIMIT 5</td><td><a href="ord.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>QUOTE</code></td><td class="description">Quotes a string to produce a result that can be used as a properly escaped data value</td><td class="example-code">SELECT QUOTE(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="quote.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>REPEAT</code></td><td class="description">Repeats a string a specified number of times</td><td class="example-code">SELECT REPEAT(first_name, 2) FROM demonstrate_functions LIMIT 5</td><td><a href="repeat.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>REPLACE</code></td><td class="description">Replaces all occurrences of a substring within a string</td><td class="example-code">SELECT REPLACE(first_name, 'a', 'X') FROM demonstrate_functions LIMIT 5</td><td><a href="replace.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>REVERSE</code></td><td class="description">Reverses a string</td><td class="example-code">SELECT REVERSE(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="reverse.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>RIGHT</code></td><td class="description">Extracts a number of characters from a string (starting from right)</td><td class="example-code">SELECT RIGHT(first_name, 3) FROM demonstrate_functions LIMIT 5</td><td><a href="right.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>RPAD</code></td><td class="description">Right-pads a string with another string</td><td class="example-code">SELECT RPAD(first_name, 10, '*') FROM demonstrate_functions LIMIT 5</td><td><a href="rpad.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>RTRIM</code></td><td class="description">Removes trailing spaces from a string</td><td class="example-code">SELECT RTRIM(CONCAT(first_name, '  ')) FROM demonstrate_functions LIMIT 5</td><td><a href="rtrim.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SOUNDEX</code></td><td class="description">Returns a soundex string from a string</td><td class="example-code">SELECT SOUNDEX(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="soundex.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SPACE</code></td><td class="description">Returns a string of spaces</td><td class="example-code">SELECT SPACE(5)</td><td><a href="space.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SUBSTR</code></td><td class="description">Extracts a substring from a string (starting at any position)</td><td class="example-code">SELECT SUBSTR(first_name, 2, 3) FROM demonstrate_functions LIMIT 5</td><td><a href="substr.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SUBSTRING</code></td><td class="description">Synonym for SUBSTR()</td><td class="example-code">SELECT SUBSTRING(first_name, 2, 3) FROM demonstrate_functions LIMIT 5</td><td><a href="substring.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SUBSTRING_INDEX</code></td><td class="description">Returns the substring from a string before or after a specified character count</td><td class="example-code">SELECT SUBSTRING_INDEX(first_name, ' ', 1) FROM demonstrate_functions LIMIT 5</td><td><a href="substring_index.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TRIM</code></td><td class="description">Removes leading and trailing spaces from a string</td><td class="example-code">SELECT TRIM(CONCAT('  ', first_name, '  ')) FROM demonstrate_functions LIMIT 5</td><td><a href="trim.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UCASE</code></td><td class="description">Converts a string to upper-case</td><td class="example-code">SELECT UCASE(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="ucase.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UNHEX</code></td><td class="description">Performs an inverse operation to HEX()</td><td class="example-code">SELECT UNHEX('41')</td><td><a href="unhex.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UPPER</code></td><td class="description">Converts a string to upper-case</td><td class="example-code">SELECT UPPER(first_name) FROM demonstrate_functions LIMIT 5</td><td><a href="upper.php">View Output</a></td></tr>
            <tr><td colspan="4" style="background-color: #ddd; font-weight: bold; text-align: center;">MySQL Numeric Functions</td></tr>
            <tr><td class="function-name"><code>ABS</code></td><td class="description">Returns the absolute value of a number</td><td class="example-code">SELECT ABS(Id - 3) FROM demonstrate_functions LIMIT 5</td><td><a href="abs.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ACOS</code></td><td class="description">Returns the arc cosine of a number</td><td class="example-code">SELECT ACOS(0.5)</td><td><a href="acos.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ASIN</code></td><td class="description">Returns the arc sine of a number</td><td class="example-code">SELECT ASIN(0.5)</td><td><a href="asin.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ATAN</code></td><td class="description">Returns the arc tangent of a number</td><td class="example-code">SELECT ATAN(1)</td><td><a href="atan.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ATN2</code></td><td class="description">Returns the arc tangent of two numbers</td><td class="example-code">SELECT ATAN2(1, 1)</td><td><a href="atn2.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>AVG</code></td><td class="description">Returns the average value of an expression</td><td class="example-code">SELECT AVG(Id) FROM demonstrate_functions</td><td><a href="avg.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CEILING</code></td><td class="description">Returns the smallest integer value that is >= a number</td><td class="example-code">SELECT CEILING(Id) FROM demonstrate_functions LIMIT 5</td><td><a href="ceiling.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>COUNT</code></td><td class="description">Returns the number of records returned by a select query</td><td class="example-code">SELECT COUNT(*) FROM demonstrate_functions</td><td><a href="count.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>COS</code></td><td class="description">Returns the cosine of a number</td><td class="example-code">SELECT COS(0)</td><td><a href="cos.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>COT</code></td><td class="description">Returns the cotangent of a number</td><td class="example-code">SELECT COT(1)</td><td><a href="cot.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DEGREES</code></td><td class="description">Converts a value in radians to degrees</td><td class="example-code">SELECT DEGREES(PI())</td><td><a href="degrees.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>EXP</code></td><td class="description">Returns e raised to the power of a specified number</td><td class="example-code">SELECT EXP(1)</td><td><a href="exp.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>FLOOR</code></td><td class="description">Returns the largest integer value that is <= to a number</td><td class="example-code">SELECT FLOOR(Id) FROM demonstrate_functions LIMIT 5</td><td><a href="floor.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOG</code></td><td class="description">Returns the natural logarithm of a number, or the logarithm of a number to a specified base</td><td class="example-code">SELECT LOG(10, 100)</td><td><a href="log.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOG10</code></td><td class="description">Returns the natural logarithm of a number to base 10</td><td class="example-code">SELECT LOG10(100)</td><td><a href="log10.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MAX</code></td><td class="description">Returns the maximum value in a set of values</td><td class="example-code">SELECT MAX(Id) FROM demonstrate_functions</td><td><a href="max.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MIN</code></td><td class="description">Returns the minimum value in a set of values</td><td class="example-code">SELECT MIN(Id) FROM demonstrate_functions</td><td><a href="min.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>PI</code></td><td class="description">Returns the value of PI</td><td class="example-code">SELECT PI()</td><td><a href="pi.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>POWER</code></td><td class="description">Returns the value of a number raised to the power of another number</td><td class="example-code">SELECT POWER(2, 3)</td><td><a href="power.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>RADIANS</code></td><td class="description">Converts a degree value into radians</td><td class="example-code">SELECT RADIANS(180)</td><td><a href="radians.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>RAND</code></td><td class="description">Returns a random number</td><td class="example-code">SELECT RAND()</td><td><a href="rand.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ROUND</code></td><td class="description">Rounds a number to a specified number of decimal places</td><td class="example-code">SELECT ROUND(Id, 1) FROM demonstrate_functions LIMIT 5</td><td><a href="round.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SIGN</code></td><td class="description">Returns the sign of a number</td><td class="example-code">SELECT SIGN(Id - 3) FROM demonstrate_functions LIMIT 5</td><td><a href="sign.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SIN</code></td><td class="description">Returns the sine of a number</td><td class="example-code">SELECT SIN(0)</td><td><a href="sin.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SQRT</code></td><td class="description">Returns the square root of a number</td><td class="example-code">SELECT SQRT(16)</td><td><a href="sqrt.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SQUARE</code></td><td class="description">Returns the square of a number</td><td class="example-code">SELECT POW(Id, 2) FROM demonstrate_functions LIMIT 5</td><td><a href="square.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SUM</code></td><td class="description">Calculates the sum of a set of values</td><td class="example-code">SELECT SUM(Id) FROM demonstrate_functions</td><td><a href="sum.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TAN</code></td><td class="description">Returns the tangent of a number</td><td class="example-code">SELECT TAN(0)</td><td><a href="tan.php">View Output</a></td></tr>
            <tr><td colspan="4" style="background-color: #ddd; font-weight: bold; text-align: center;">MySQL Date Functions</td></tr>
            <tr><td class="function-name"><code>CURDATE</code></td><td class="description">Returns the current date</td><td class="example-code">SELECT CURDATE()</td><td><a href="curdate.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CURRENT_DATE</code></td><td class="description">Synonym for CURDATE()</td><td class="example-code">SELECT CURRENT_DATE()</td><td><a href="current_date.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CURRENT_TIME</code></td><td class="description">Returns the current time</td><td class="example-code">SELECT CURRENT_TIME()</td><td><a href="current_time.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CURRENT_TIMESTAMP</code></td><td class="description">Returns the current date and time</td><td class="example-code">SELECT CURRENT_TIMESTAMP()</td><td><a href="current_timestamp.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CURTIME</code></td><td class="description">Returns the current time</td><td class="example-code">SELECT CURTIME()</td><td><a href="curtime.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DATE</code></td><td class="description">Extracts the date part of a date or datetime expression</td><td class="example-code">SELECT DATE(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="date.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DATE_ADD</code></td><td class="description">Adds two or more elements to a date</td><td class="example-code">SELECT DATE_ADD(birthdate, INTERVAL 1 DAY) FROM demonstrate_functions LIMIT 5</td><td><a href="date_add.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DATE_FORMAT</code></td><td class="description">Formats a date in various ways</td><td class="example-code">SELECT DATE_FORMAT(birthdate, '%Y-%m-%d') FROM demonstrate_functions LIMIT 5</td><td><a href="date_format.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DATE_SUB</code></td><td class="description">Subtracts a specified time interval from a date</td><td class="example-code">SELECT DATE_SUB(birthdate, INTERVAL 1 DAY) FROM demonstrate_functions LIMIT 5</td><td><a href="date_sub.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DAY</code></td><td class="description">Returns the day of the month (1-31) for a specified date</td><td class="example-code">SELECT DAY(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="day.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DAYNAME</code></td><td class="description">Returns the name of the weekday</td><td class="example-code">SELECT DAYNAME(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="dayname.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DAYOFMONTH</code></td><td class="description">Synonym for DAY()</td><td class="example-code">SELECT DAYOFMONTH(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="dayofmonth.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DAYOFWEEK</code></td><td class="description">Returns the weekday index (1=Sunday, 2=Monday, etc.)</td><td class="example-code">SELECT DAYOFWEEK(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="dayofweek.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DAYOFYEAR</code></td><td class="description">Returns the day of the year (1-366)</td><td class="example-code">SELECT DAYOFYEAR(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="dayofyear.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>EXTRACT</code></td><td class="description">Extracts a part of a date</td><td class="example-code">SELECT EXTRACT(YEAR FROM birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="extract.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>FROM_DAYS</code></td><td class="description">Returns a date from days since YEAR 0</td><td class="example-code">SELECT FROM_DAYS(739000)</td><td><a href="from_days.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>HOUR</code></td><td class="description">Returns the hour part of a time or datetime</td><td class="example-code">SELECT HOUR(NOW())</td><td><a href="hour.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LAST_DAY</code></td><td class="description">Returns the last day of the month</td><td class="example-code">SELECT LAST_DAY(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="last_day.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOCALTIME</code></td><td class="description">Synonym for NOW()</td><td class="example-code">SELECT LOCALTIME()</td><td><a href="localtime.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOCALTIMESTAMP</code></td><td class="description">Synonym for NOW()</td><td class="example-code">SELECT LOCALTIMESTAMP()</td><td><a href="localtimestamp.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MICROSECOND</code></td><td class="description">Returns the microsecond part of a time or datetime</td><td class="example-code">SELECT MICROSECOND(NOW())</td><td><a href="microsecond.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MINUTE</code></td><td class="description">Returns the minute part of a time or datetime</td><td class="example-code">SELECT MINUTE(NOW())</td><td><a href="minute.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MONTH</code></td><td class="description">Returns the month part of a date</td><td class="example-code">SELECT MONTH(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="month.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>MONTHNAME</code></td><td class="description">Returns the full name of a month</td><td class="example-code">SELECT MONTHNAME(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="monthname.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>NOW</code></td><td class="description">Returns the current date and time</td><td class="example-code">SELECT NOW()</td><td><a href="now.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>PERIOD_ADD</code></td><td class="description">Adds a time period to a period</td><td class="example-code">SELECT PERIOD_ADD(202301, 1)</td><td><a href="period_add.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>PERIOD_DIFF</code></td><td class="description">Returns the difference between two periods</td><td class="example-code">SELECT PERIOD_DIFF(202302, 202301)</td><td><a href="period_diff.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>QUARTER</code></td><td class="description">Returns the quarter of a year (1-4) for a date</td><td class="example-code">SELECT QUARTER(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="quarter.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SECOND</code></td><td class="description">Returns the second part of a time or datetime</td><td class="example-code">SELECT SECOND(NOW())</td><td><a href="second.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>STR_TO_DATE</code></td><td class="description">Parses a string and returns a date</td><td class="example-code">SELECT STR_TO_DATE('2023-01-01', '%Y-%m-%d')</td><td><a href="str_to_date.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SUBDATE</code></td><td class="description">Synonym for DATE_SUB()</td><td class="example-code">SELECT SUBDATE(birthdate, 1) FROM demonstrate_functions LIMIT 5</td><td><a href="subdate.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SUBTIME</code></td><td class="description">Subtracts times</td><td class="example-code">SELECT SUBTIME(NOW(), '01:00:00')</td><td><a href="subtime.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>SYSDATE</code></td><td class="description">Returns the current date and time</td><td class="example-code">SELECT SYSDATE()</td><td><a href="sysdate.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIME</code></td><td class="description">Extracts the time part of a time or datetime expression</td><td class="example-code">SELECT TIME(NOW())</td><td><a href="time.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIMEDIFF</code></td><td class="description">Returns the difference between two time/datetime expressions</td><td class="example-code">SELECT TIMEDIFF(NOW(), '2023-01-01 00:00:00')</td><td><a href="timediff.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIMESTAMP</code></td><td class="description">Adds a time stamp</td><td class="example-code">SELECT TIMESTAMP(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="timestamp.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIMESTAMPADD</code></td><td class="description">Adds specified time interval to date</td><td class="example-code">SELECT TIMESTAMPADD(DAY, 1, birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="timestampadd.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIMESTAMPDIFF</code></td><td class="description">Returns the difference between two date values</td><td class="example-code">SELECT TIMESTAMPDIFF(DAY, birthdate, NOW()) FROM demonstrate_functions LIMIT 5</td><td><a href="timestampdiff.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIME_FORMAT</code></td><td class="description">Formats a time in various ways</td><td class="example-code">SELECT TIME_FORMAT(NOW(), '%H:%i:%s')</td><td><a href="time_format.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TIME_TO_SEC</code></td><td class="description">Returns the time as number of seconds since start of day</td><td class="example-code">SELECT TIME_TO_SEC('01:00:00')</td><td><a href="time_to_sec.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>TO_DAYS</code></td><td class="description">Returns the number of days since YEAR 0</td><td class="example-code">SELECT TO_DAYS(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="to_days.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UTC_DATE</code></td><td class="description">Returns the current UTC date</td><td class="example-code">SELECT UTC_DATE()</td><td><a href="utc_date.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UTC_TIME</code></td><td class="description">Returns the current UTC time</td><td class="example-code">SELECT UTC_TIME()</td><td><a href="utc_time.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UTC_TIMESTAMP</code></td><td class="description">Returns the current UTC datetime</td><td class="example-code">SELECT UTC_TIMESTAMP()</td><td><a href="utc_timestamp.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>WEEK</code></td><td class="description">Returns the week number</td><td class="example-code">SELECT WEEK(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="week.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>WEEKDAY</code></td><td class="description">Returns the weekday index (0=monday, 1=tuesday, etc.)</td><td class="example-code">SELECT WEEKDAY(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="weekday.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>YEAR</code></td><td class="description">Returns the year part of a date</td><td class="example-code">SELECT YEAR(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="year.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>YEARWEEK</code></td><td class="description">Returns year and week for a date</td><td class="example-code">SELECT YEARWEEK(birthdate) FROM demonstrate_functions LIMIT 5</td><td><a href="yearweek.php">View Output</a></td></tr>
            <tr><td colspan="4" style="background-color: #ddd; font-weight: bold; text-align: center;">MySQL Advanced Functions</td></tr>
            <tr><td class="function-name"><code>BIN</code></td><td class="description">Returns the binary representation in string format</td><td class="example-code">SELECT BIN(Id) FROM demonstrate_functions LIMIT 5</td><td><a href="bin.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>BIN_TO_UUID</code></td><td class="description">Convert a binary UUID to a character string</td><td class="example-code">SELECT BIN_TO_UUID(UNHEX('6ba7b8109dad11d180b400c04fd430c8'))</td><td><a href="bin_to_uuid.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CAST</code></td><td class="description">Converts a value to another data type</td><td class="example-code">SELECT CAST(Id AS CHAR) FROM demonstrate_functions LIMIT 5</td><td><a href="cast.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CONVERT</code></td><td class="description">Converts data between different character sets</td><td class="example-code">SELECT CONVERT(first_name USING utf8) FROM demonstrate_functions LIMIT 5</td><td><a href="convert.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>CONVERT_TZ</code></td><td class="description">Returns a resulting value after converting from one time zone to another</td><td class="example-code">SELECT CONVERT_TZ(NOW(), '+00:00', '+05:30')</td><td><a href="convert_tz.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DATABASE</code></td><td class="description">Returns the name of the current database</td><td class="example-code">SELECT DATABASE()</td><td><a href="database.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>DB</code></td><td class="description">Synonym for DATABASE()</td><td class="example-code">SELECT DB()</td><td><a href="db.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>GENERATE</code></td><td class="description">Generates a random string</td><td class="example-code">SELECT GENERATE(10)</td><td><a href="generate.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>GROUP_CONCAT</code></td><td class="description">Returns a string result with the concatenated non-NULL values from a group</td><td class="example-code">SELECT GROUP_CONCAT(first_name) FROM demonstrate_functions</td><td><a href="group_concat.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>IF</code></td><td class="description">Returns a value if a condition is TRUE, or another value if a condition is FALSE</td><td class="example-code">SELECT IF(Id > 3, 'High', 'Low') FROM demonstrate_functions LIMIT 5</td><td><a href="if.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>IFNULL</code></td><td class="description">Return a specified value if the expression is NULL, otherwise return the expression</td><td class="example-code">SELECT IFNULL(email, 'No email') FROM demonstrate_functions LIMIT 5</td><td><a href="ifnull.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>ISNULL</code></td><td class="description">Returns 1 or 0 depending on whether an expression is NULL</td><td class="example-code">SELECT ISNULL(email) FROM demonstrate_functions LIMIT 5</td><td><a href="isnull.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>LOAD_FILE</code></td><td class="description">Returns the contents of a file as a string</td><td class="example-code">SELECT LOAD_FILE('path/to/file.txt')</td><td><a href="load_file.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UUID</code></td><td class="description">Returns a Universal Unique Identifier (UUID)</td><td class="example-code">SELECT UUID()</td><td><a href="uuid.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>UUID_SHORT</code></td><td class="description">Returns a unique identifier</td><td class="example-code">SELECT UUID_SHORT()</td><td><a href="uuid_short.php">View Output</a></td></tr>
            <tr><td class="function-name"><code>VERSION</code></td><td class="description">Returns the current version of the MySQL database</td><td class="example-code">SELECT VERSION()</td><td><a href="version.php">View Output</a></td></tr>
        </tbody>
    </table>
    <footer>
        <p>SQL Functions Demo - Built with PHP and MySQL</p>
    </footer>
</body>
</html>
