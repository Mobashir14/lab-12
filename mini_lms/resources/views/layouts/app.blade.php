<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini LMS</title>

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    <style>
        .sidebar {
            width: 250px;
            background: #1e293b;
            height: 100vh;
            padding: 20px;
            position: fixed;
            color: white;
        }
        .sidebar a {
            display: block;
            margin-bottom: 14px;
            color: #cbd5e1;
            font-size: 16px;
        }
        .sidebar a:hover {
            color: white;
            font-weight: bold;
        }
        .content {
            margin-left: 270px;
            padding: 20px;
        }
        .card {
            transition: 0.2s;
        }
        .card:hover {
            transform: scale(1.02);
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2 class="text-xl font-bold mb-6">Mini LMS</h2>

        <a href="/dashboard">🏠 Dashboard</a>
        <a href="/teachers">👨‍🏫 Teachers</a>
        <a href="/students">🎓 Students</a>
