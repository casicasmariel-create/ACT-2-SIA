<!DOCTYPE html>
<html>
<head>
    <title>Youth Activity Tracker</title>

    <style>
        body {
            background-color: #ffe4ec;
            font-family: Arial, sans-serif;
            margin: 0;

            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main-title {
            text-align: center;
            padding: 20px;
            background-color: #ff4d88;
            color: white;
            margin: 0;
        }
        main{
            flex: 1; /*para mas ubos ang footer*/
        }

        footer {
            text-align: center;
            padding: 10px;
            background-color: #ff4d88;
            color: white;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <h1 class="main-title">Youth Ministry Activity Tracker</h1>

<main>
    @yield('content')
</main>

    <footer>
        © 2026 Youth System
    </footer>

</body>
</html>