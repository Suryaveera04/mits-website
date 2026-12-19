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

                <h1>Academic Council </h1>

        </div>



        <section class="cse-section pb-5">

                <div class="container">

                        <div class="publication-list">
                                <ul>
                                        <li style="text-align:justify">
                                                <a href="https://mits.ac.in/assets/pdf/admin/Constitution of AC Council-3rd Aug 2026.pdf"
                                                        target="_blank">
                                                        <span class="ac-title">Constitution of Academic Council -</span>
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
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes of 5th Academic Council Meeting.pdf"
                                                                                target="_blank">Minutes of 5th Academic Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes of 5th Academic Council Meeting.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>
                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/MoM-4th Academic Council Meeting_30.09.2026.pdf"
                                                                                target="_blank">Minutes of 4th Academic Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/MoM-4th Academic Council Meeting_30.09.2026.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>
                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/MoM- 3rd AC meeting DTBU Jun 2026.pdf"
                                                                                target="_blank">Minutes of 3rd Academic Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/MoM- 3rd AC meeting DTBU Jun 2026.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>
                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes-2nd AC meeting.pdf"
                                                                                target="_blank">Minutes of 2nd Academic Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes-2nd AC meeting.pdf"
                                                                                target="_blank">View</a></td>
                                                        </tr>
                                                        <tr>
                                                                <td></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes-1st_AC COUNCIL-Meeting.pdf"
                                                                                target="_blank">Minutes of 1st Academic Council
                                                                                Meeting</a></td>
                                                                <td><a href="https://mits.ac.in/public/uploads/static-pdf/Minutes-1st_AC COUNCIL-Meeting.pdf"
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