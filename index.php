<!DOCTYPE html>
<html>
<head>
    <title>Activity 3 - Grade Evaluator</title>

    <style>
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

<h2>Grade Evaluator</h2>

<form method="post">

    <label>STS:</label>
    <input type="number" name="mananquil_sts" min="0" max="100" step="1" required><br><br>

    <label>RLW:</label>
    <input type="number" name="mananquil_rlw" min="0" max="100" step="1" required><br><br>

    <label>MAD:</label>
    <input type="number" name="mananquil_mad" min="0" max="100" step="1" required><br><br>

    <label>PE:</label>
    <input type="number" name="mananquil_pe" min="0" max="100" step="1" required><br><br>

    <label>IS-DCN:</label>
    <input type="number" name="mananquil_is_dcn" min="0" max="100" step="1" required><br><br>

    <label>CT-WA:</label>
    <input type="number" name="mananquil_ct_wa" min="0" max="100" step="1" required><br><br>

    <label>DSA:</label>
    <input type="number" name="mananquil_dsa" min="0" max="100" step="1" required><br><br>

    <label>CC-IM:</label>
    <input type="number" name="mananquil_cc_im" min="0" max="100" step="1" required><br><br>

    <button type="submit">Calculate Average</button>

</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mananquil_sts = $_POST["mananquil_sts"];
    $mananquil_rlw = $_POST["mananquil_rlw"];
    $mananquil_mad = $_POST["mananquil_mad"];
    $mananquil_pe = $_POST["mananquil_pe"];
    $mananquil_is_dcn = $_POST["mananquil_is_dcn"];
    $mananquil_ct_wa = $_POST["mananquil_ct_wa"];
    $mananquil_dsa = $_POST["mananquil_dsa"];
    $mananquil_cc_im = $_POST["mananquil_cc_im"];

    $mananquil_average = (
        $mananquil_sts +
        $mananquil_rlw +
        $mananquil_mad +
        $mananquil_pe +
        $mananquil_is_dcn +
        $mananquil_ct_wa +
        $mananquil_dsa +
        $mananquil_cc_im
    ) / 8;

    if ($mananquil_average >= 74.5) {
        $mananquil_remarks = "Passed";
    } else {
        $mananquil_remarks = "Failed";
    }

    if ($mananquil_average >= 90) {
        $mananquil_grade = "A";
    } elseif ($mananquil_average >= 80) {
        $mananquil_grade = "B";
    } elseif ($mananquil_average >= 70) {
        $mananquil_grade = "C";
    } elseif ($mananquil_average >= 60) {
        $mananquil_grade = "D";
    } else {
        $mananquil_grade = "F";
    }

    echo "<h2>Result</h2>";
    echo "Average Grade: " . number_format($mananquil_average, 2) . "<br>";
    echo "Remarks: " . $mananquil_remarks . "<br>";
    echo "Letter Grade: " . $mananquil_grade;
}

?>

</body>
</html>