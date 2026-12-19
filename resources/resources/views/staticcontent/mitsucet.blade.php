@extends('layouts.app1')
@section('content')
    <!-- HTML Content Add-->
    <style>
        .career-sec {
            padding: 60px 20px;
            background: #f0f5f9;
        }

        .career-sec .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .results-card-alt {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border: 1px solid #e5e7eb;
            padding: 32px;
        }

        .results-title {
            margin: 0 0 8px;
            font-size: 26px;
            font-weight: 700;
            color: #1e293b;
        }

        .results-desc {
            margin: 0 0 24px;
            font-size: 15px;
            color: #475569;
        }

        .table-wrap-alt {
            overflow-x: auto;
        }

        .results-table-alt {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
        }

        .results-table-alt thead th {
            background: #990000;
            color: #ffffff;
            font-weight: 600;
            text-align: left;
            padding: 14px 16px;
            letter-spacing: 0.2px;
        }

        .results-table-alt tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.2s ease;
        }

        .results-table-alt tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .results-table-alt tbody tr:hover {
            background: #eff6ff;
        }

        .results-table-alt tbody td {
            padding: 14px 16px;
            color: #1f2937;
        }

        .results-table-alt a {
            color: #0b0f4b;
            text-decoration: none;
            font-weight: 600;
        }

        .results-table-alt a:hover {
            color: #047857;
            text-decoration: underline;
        }

        /* “View” button style */
        .view-btn-alt {
            display: inline-block;
            padding: 8px 16px;
            background: #0e7490;
            color: #ffffff !important;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none !important;
            border: 1px solid #0e7490;
            transition: all 0.2s ease;
        }

        .view-btn-alt:hover {
            background: #0c4a6e;
            transform: translateY(-1px);
        }

        /* Mobile */
        @media (max-width: 768px) {
            .career-sec {
                padding: 40px 15px;
            }

            .results-card-alt {
                padding: 24px;
            }

            .results-title {
                font-size: 22px;
            }

            .results-table-alt thead th,
            .results-table-alt tbody td {
                padding: 12px 10px;
                font-size: 14px;
            }

            .view-btn-alt {
                padding: 6px 12px;
                font-size: 13px;
            }
        }
    </style>


    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1>MITSUCET Results</h1>
    </div>

    <section class="career-sec">
        <div class="container">
            <div class="results-card-alt">
                <!-- <h2 class="results-title">MITSUCET Results 2026</h2> -->


                <div class="table-wrap-alt">
                    <table class="results-table-alt">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>MITSUCET Results </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>
                                    <a href="http://117.250.201.144/results/index.html" target="_blank"
                                        rel="noopener noreferrer">
                                        MITSUCET Results 2026
                                    </a>
                                </td>
                                <td>
                                    <a href="http://117.250.201.144/results/index.html" target="_blank"
                                        rel="noopener noreferrer" class="view-btn-alt">
                                        View
                                    </a>
                                </td>
                            </tr>
                            <!-- <tr>
                                                <td>2</td>
                                                <td>
                                                    <a href="http://74.235.98.35/results/index.html" target="_blank"
                                                        rel="noopener noreferrer">
                                                        MITSUCET Results 2026 - Link 2
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="http://74.235.98.35/results/index.html" target="_blank"
                                                        rel="noopener noreferrer" class="view-btn-alt">
                                                        View
                                                    </a>
                                                </td>
                                            </tr> -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- <div class="career-sec">
                                                                    <div class="container">
                                                                        <div class="faculty-table">
                                                                            <table>
                                                                                <tr>
                                                                                    <th>S.No</th>
                                                                                    <th>MITSUCET Results</th>
                                                                                    <th>View </th>
                                                                                </tr>

                                                                                <tr>
                                                                                    <td>1</td>
                                                                                    <td><a href="http://117.250.201.144/results/index.html" target="_blank">MITSUCET Results 2026 - Link
                                                                                            1
                                                                                    </td>
                                                                                    <td><a href="http://117.250.201.144/results/index.html" target="_blank">View
                                                                                        </a>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>2</td>
                                                                                    <td><a href="http://74.235.98.35/results/index.html" target="_blank">MITSUCET Results 2026 - Link
                                                                                            2
                                                                                    </td>
                                                                                    <td><a href="http://74.235.98.35/results/index.html" target="_blank">View
                                                                                        </a>
                                                                                    </td>
                                                                                </tr>





                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                                </div> -->

@endsection