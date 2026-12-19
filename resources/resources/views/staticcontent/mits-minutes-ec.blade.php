@extends('layouts.app1')
@section('content')

        <style>
                .ac-title {
                        font-size: 1.5rem;
                        /* like h3 */
                        font-weight: 600;
                }

                .ac-link {
                        font-size: 1.2rem;
                        /* like h4 */
                        font-weight: 500;
                }
        </style>

        <!-- HTML Content Add-->

        <div class="inner-banner">

                <img src="images/inner-banner.jpg" alt="">

                <h1>Executive Council </h1>

        </div>



        <section class="cse-section pb-5">

                <div class="container">

                        <div class="publication-list">
                                <ul>
                                        <li style="text-align:justify">
                                                <a href="https://mits.ac.in/assets/pdf/admin/EC Constitution -12.06.2026.pdf"
                                                        target="_blank">
                                                        <span class="ac-title">Constitution of Executive Council -</span>
                                                        <span class="ac-link">Click to View Committee</span>
                                                </a>
                                        </li>
                                </ul>
                        </div>


                        <div class="">

                                <!-- <div class="heading mb-3">Minutes of Governing Council Meetings</div> -->

                                <div class="faculty-table">

                                        <table>

                                                <thead>

                                                        <tr>

                                                                <th>S.No</th>

                                                                <th>Minutes of Academic Council Meetings</th>

                                                                <th>View</th>

                                                        </tr>

                                                </thead>

                                                <tbody>

                                                        <!-- <tr>
                                <td></td>
                                <td><a href="https://mits.ac.in/assets/pdf/admin/Academic%20Council%20Constitution%20DTBU.pdf"
                                target="_blank">Constituion of Academic
                                Council</a></td>
                                <td><a href="https://mits.ac.in/assets/pdf/admin/Academic%20Council%20Constitution%20DTBU.pdf"
                                target="_blank">View</a></td>
                                </tr> -->

                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes 4th EC Meeting.pdf"
                                                                                target="_blank">Minutes of 4th Executive Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes 4th EC Meeting.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>
                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/MoM -Scan-3rd EC- 11.03.2026-MITS DTBU.pdf"
                                                                                target="_blank">Minutes of 3rd Executive Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/MoM -Scan-3rd EC- 11.03.2026-MITS DTBU.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>

                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/EC-Minutes-2nd-Meeting-25.8.2025.pdf"
                                                                                target="_blank">Minutes of 2nd Executive Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/EC-Minutes-2nd-Meeting-25.8.2025.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>
                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/EC-Minutes-1st Meeting-5.08.2025.pdf"
                                                                                target="_blank">Minutes of 1st Executive Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/EC-Minutes-1st Meeting-5.08.2025.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>

                                                </tbody>

                                        </table>
                                        <script>
                                                document.addEventListener('DOMContentLoaded', function () {
                                                        const rows = document.querySelectorAll('.faculty-table tbody tr');

                                                        rows.forEach((row, index) => {
                                                                const serialCell = row.querySelector('td:first-child');
                                                                if (serialCell) {
                                                                        serialCell.textContent = index + 1;
                                                                }
                                                        });
                                                });
                                        </script>
                                </div>

                        </div>

                </div>

        </section>







@endsection