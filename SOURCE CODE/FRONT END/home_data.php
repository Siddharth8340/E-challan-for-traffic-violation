<?php
$lookup = null;
$lookupError = '';
$rules = null;
$submitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$number = is_string($_POST['challan'] ?? null) ? trim($_POST['challan']) : '';
if ($submitted) {
    header('Cache-Control: no-store');
    if (!preg_match('/^[0-9]{1,10}$/D', $number) || (int)$number < 1 || (int)$number > 2147483647) {
        $lookupError = 'Enter a valid numeric challan number.';
    }
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    require __DIR__ . '/dbconnect.php';
    $conn->set_charset('utf8mb4');
    if ($submitted && !$lookupError) {
        $statement = $conn->prepare(
            "SELECT c.NO, c.TOTAL_AMT, c.DATE, RIGHT(c.RC, 2) AS rc_end,
                    (SELECT GROUP_CONCAT(COALESCE(r.NAME, v.RULE) ORDER BY v.RULE SEPARATOR ', ')
                     FROM violation v LEFT JOIN rules r ON r.RULE_NO = v.RULE
                     WHERE v.CHALLAN = c.NO) AS violations
             FROM challan c WHERE c.NO = ?"
        );
        $id = (int)$number;
        $statement->bind_param('i', $id);
        $statement->execute();
        $lookup = $statement->get_result()->fetch_assoc();
        if (!$lookup) {
            $lookupError = 'No current challan found. Check the number and try again.';
        }
    }
} catch (mysqli_sql_exception $e) {
    error_log('Challan lookup unavailable: ' . $e->getCode());
    if ($submitted && !$lookupError) {
        $lookupError = 'Challan lookup is temporarily unavailable.';
    }
}
if (isset($conn)) {
    try {
        $rules = $conn->query('SELECT RULE_NO, NAME, PENALTY FROM rules ORDER BY RULE_NO')->fetch_all(MYSQLI_ASSOC);
    } catch (mysqli_sql_exception $e) {
        error_log('Violation schedule unavailable: ' . $e->getCode());
    }
}