@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->

<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>AICTE Essentials</h1>
</div>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet"
integrity="sha384giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous"> -->
<style>
    .containercounter {
        background-color: #990000;
    }

    p {
        text-align: center;
    }
</style>

<body onload="load()">
    <!-- <p>
    <div class="d-flex justify-content-center fs-1 fw-bold ">Welcome To Tutorials Point</div>
    <div class="d-flex justify-content-center fs-1 fw-bold " style="color: #016064;">Animation Counter</div>
    </p> -->
    <p>
    <div class="containercounter">
        <div class="row">
            <div class="placement-aminity">
                <ul class="d-flex justify-content-center">

                    <div class="col-sm">
                        <div class="place-icon">
                            <img src="images/placement-icon.jpg" alt="">
                        </div>
                        <p id='0101' class="fs-2 text-light">0</p>
                        <p class="text-light">Recruiters hired MITS students</p>
                    </div>
                    <div class="col-sm">
                        <div class="place-icon">
                            <img src="images/placement-icon.jpg" alt="">
                        </div>
                        <p id='0102' class="fs-2 text-light">876</p>
                        <p class="text-light">Members signed</p>
                    </div>
                    <div class="col-sm">
                        <div class="place-icon">
                            <img src="images/placement-icon.jpg" alt="">
                        </div>
                        <p id='0103' class="fs-2 text-light">0</p>
                        <p class="text-light">Recruiters hired MITS students</p>
                    </div>
                    <div class="col-sm">
                        <div class="place-icon">
                            <img src="images/placement-icon.jpg" alt="">
                        </div>
                        <p id='0104' class="fs-2 text-light">876</p>
                        <p class="text-light">Members signed</p>
                    </div>
                    <!-- <div class="col-sm">
                        <div class="place-icon">
                            <img src="images/placement-icon.jpg" alt="">
                        </div>
                        <p class="fs-2 text-light"><span id='0103'>12</span>%</p>
                        <p class="text-light align-content-center">Average complain rate</p>
                    </div>
                    <div class="col-sm">
                        <div class="place-icon">
                            <img src="images/placement-icon.jpg" alt="">
                        </div>
                        <p id='0104' class="fs-2 text-light">876</p>
                        <p class="text-light">Members signed</p>
                    </div> -->

            </div>
        </div>
        </ul>
    </div>

    <script>
        function animate(obj, initVal, lastVal, duration) {
            let startTime = null;

            //get the current timestamp and assign it to the currentTime variable
            let currentTime = Date.now();

            //pass the current timestamp to the step function
            const step = (currentTime) => {

                //if the start time is null, assign the current time to startTime
                if (!startTime) {
                    startTime = currentTime;
                }

                //calculate the value to be used in calculating the number to be displayed
                const progress = Math.min((currentTime - startTime) / duration, 1);

                //calculate what to be displayed using the value gotten above
                obj.innerHTML = Math.floor(progress * (lastVal - initVal) + initVal);

                //checking to make sure the counter does not exceed the last value (lastVal)
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                } else {
                    window.cancelAnimationFrame(window.requestAnimationFrame(step));
                }
            };
            //start animating
            window.requestAnimationFrame(step);
        }
        let text1 = document.getElementById('0101');
        let text2 = document.getElementById('0102');
        let text3 = document.getElementById('0103');
        let text4 = document.getElementById('0104');
        const load = () => {
            animate(text1, 0, 500, 7000);
            animate(text2, 0, 300, 7000);
            animate(text3, 0, 200, 7000);
            animate(text4, 0, 100, 7000);
            imate(text3, 100, 55, 7000);
            imate(text4, 0, 22, 7000);
        }
    </script>
</body>

<section class="cse-section pb-5">

    <!-- <div class="container">

        <div class="placement-aminity">
            <ul class="d-flex justify-content-center">
                <li>
                    <div class="place-icon">
                        <img src="images/placement-icon.jpg" alt="">
                    </div>
                    <h3>5000+</h3>
                    <p>Recruiters hired MITS students</p>
                </li>
                <li>
                    <div class="place-icon">
                        <img src="images/placement-icon.jpg" alt="">
                    </div>
                    <h3>R 20 Lac</h3>
                    <p>Highest Salary package availed</p>
                </li>
                <li>
                    <div class="place-icon">
                        <img src="images/placement-icon.jpg" alt="">
                    </div>
                    <h3>50+</h3>
                    <p>Companies offering Packages</p>
                </li>
                <li>
                    <div class="place-icon">
                        <img src="images/placement-icon.jpg" alt="">
                    </div>
                    <h3>10000+</h3>
                    <p>Student Placed higer Package</p>
                </li>
                <li>
                    <div class="place-icon">
                        <img src="images/placement-icon.jpg" alt="">
                    </div>
                    <h3>10000+</h3>
                    <p>Student Placed higer Package</p>
                </li>
                <li>
                    <div class="place-icon">
                        <img src="images/placement-icon.jpg" alt="">
                    </div>
                    <h3>10000+</h3>
                    <p>Student Placed higer Package</p>
                </li>
            </ul>
        </div>
    </div> -->

    <div class="">
        <div class="container">
            <div class="faculty-table">

                <table>

                    <thead>
                    <tbody>

                        <tr>
                            <th style="text-align: center;" colspan="2" width="100%"><strong>All INDIA COUNCIL FOR
                                    TECHNICAL EDUCATION</strong></th>
                        </tr>

                        <tr>
                            <th style="text-align: center;" colspan="2" width="100%"><strong>Norms for Essential and
                                    Desirable Requirements of the Technical Institutions</strong></th>
                        </tr>

                        <tr>
                            <th style="text-align: center;" colspan="2" width="100%"><strong>Essential Requirement for
                                    Technical Institutions</strong></th>
                        </tr>

                        </thead>
                        <tr>
                            <td>1</td>
                            <td><a href="#" target="_blank" rel="noopener">Establishment of Online Grievance Rederssal
                                    Mechanism</a></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td><a href="#" target="_blank" rel="noopener">Establishment of Anti Ragging Committee</a>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>
    </div>

</section>

@endsection