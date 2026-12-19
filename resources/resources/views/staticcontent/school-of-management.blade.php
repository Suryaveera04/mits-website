@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        /* ===== Section Styling ===== */
        .programmes-offered {
            max-width: 1100px;
            margin: 50px auto;
            padding: 0 20px;
            font-family: "Segoe UI", sans-serif;
        }

        .programmes-offered h2 {
            text-align: left;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 40px;
            color: #222;
        }

        .programmes-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* ===== Programme Item ===== */
        .programme-item {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .programme-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .programme-icon {
            flex-shrink: 0;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #990000;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            color: #fff;
            font-size: 28px;
        }

        .programme-info {
            flex: 1;
        }

        .programme-info h3 {
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 8px;
            color: #222;
        }

        .programme-info p {
            font-size: 14px;
            color: #666;
            margin: 0;
        }

        .programme-info a {
            margin-top: 10px;
            display: inline-block;
            font-size: 14px;
            font-weight: 600;
            color: #990000;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .programme-info a:hover {
            color: #a52a2a;
        }
    </style>

    <div class="programmes-offered">
        <h2>School of Management</h2>

        <div class="programmes-list">

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-user-tie"></i></div>
                <div class="programme-info">
                    <h3>Bachelor of Business Administration</h3>
                    <p>Develop strong management and leadership skills with an emphasis on modern business practices and
                        strategies.</p>
                    <a href="https://mits.ac.in/department/5">View Details →</a>
                </div>
            </div>


        </div>

        <div class="programmes-list">

            <div class="programme-item">
                <div class="programme-icon"><i class="fa-solid fa-briefcase"></i></div>
                <div class="programme-info">
                    <h3>Master of Business Administration</h3>
                    <p>Master management and leadership skills with a focus on modern business strategies.</p>
                    <a href="https://mits.ac.in/department/5">View Details →</a>
                </div>
            </div>


        </div>
    </div>

@endsection