<!DOCTYPE html>
<html>
<head>
    <title>Quản lý sinh viên</title>

    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
        }

        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
            margin-top: 30px;
            border-radius: 10px;
        }

        .menu {
            margin-bottom: 20px;
        }

        .menu a {
            text-decoration: none;
            padding: 8px 15px;
            background: #3498db;
            color: white;
            border-radius: 5px;
            margin-right: 10px;
        }

        .menu a:hover {
            background: #2980b9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th {
            background: #ddd;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        h2 {
            text-align: center;
        }

        button {
            padding: 8px 15px;
            background: green;
            color: white;
            border: none;
            border-radius: 5px;
        }

        input, select {
            padding: 5px;
            width: 200px;
        }
    </style>

</head>
<body>

<div class="container">

    <!-- MENU -->
    <div class="menu">
        <a href="/diem">📊 Quản lý điểm</a>
        <a href="/sinhvien">👨‍🎓 Sinh viên</a>
    </div>

    <hr>

    <!-- NỘI DUNG -->
    @yield('content')

</div>

</body>
</html>