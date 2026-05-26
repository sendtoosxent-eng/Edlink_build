<!DOCTYPE html>
<html>
<head>
    <title>Admission Form</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .admission-card {
            border: 1px solid #ccc;
            padding: 20px;
            width: 600px;
            margin: auto;
        }
        .admission-card h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .admission-card p {
            margin: 8px 0;
        }
        .print-btn {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="admission-card">
        <h2>Admission Details</h2>
        <p><strong>Name:</strong> <?= $student['name']; ?></p>
        <p><strong>Roll No:</strong> <?= $student['roll']; ?></p>
        <p><strong>Admission No:</strong> <?= $student['admission_no']; ?></p>
        <p><strong>Admission Date:</strong> <?= $student['admission_date']; ?></p>
        <p><strong>House:</strong> <?= $student['house']; ?></p>
        <p><strong>Class:</strong> <?= $student['class']; ?></p>
        <button class="print-btn" onclick="window.print()">Print</button>
    </div>
</body>
</html>