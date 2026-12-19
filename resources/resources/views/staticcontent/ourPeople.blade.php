@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Our People</h1>
</div>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Research Members</title>
    <style>
        .dep-iteam {
            display: none;
        }
    </style>
</head>

<body>
    <div class="dep-member-main">
        <div class="container">
            <div class="dep-search-section">
                <div class="dep-heading">
                    <h3>Search By Research Areas</h3>
                </div>
                <div class="dep-search">
                    <select id="research-topics" name="field_research_topics_tid" class="form-select"
                        onchange="filterMembers()">
                        <option value="All">- Any -</option>
                        <option value="Theory and Computation">Theory and Computation</option>
                        <option value="Synthesis">Synthesis</option>
                        <option value="Inorganic Chemistry">Inorganic Chemistry</option>
                        <option value="Catalysis">Catalysis</option>
                        <option value="Materials">Materials</option>
                        <option value="Organic Chemistry">Organic Chemistry</option>
                        <option value="Spectroscopy">Spectroscopy</option>
                        <option value="Physical Chemistry">Physical Chemistry</option>
                        <option value="Biological Chemistry">Biological Chemistry</option>
                    </select>
                </div>
            </div>
            <div class="dep-section mb-4">
                <div id="members-list" class="d-flex flex-wrap dep-member justify-content-center">
                    <div class="col-lg-3 col-md-6 dep-iteam" data-area="Synthesis">
                        <a href="#">
                            <div class="dep-img">
                                <img src="images/dep-member-img.jpg" alt="">
                            </div>
                            <div class="dep-desc">
                                <h3>Ruchi Anand</h3>
                                <p>Synthesis</p>
                            </div>
                        </a>

                    </div>
                    <div class="col-lg-3 col-md-6 dep-iteam" data-area="Synthesis">
                        <a href="#">
                            <div class="dep-img">
                                <img src="images/dep-member-img.jpg" alt="">
                            </div>
                            <div class="dep-desc">
                                <h3>Ruchi </h3>
                                <p>Synthesis</p>
                            </div>
                        </a>

                    </div>
                    <div class="col-lg-3 col-md-6 dep-iteam" data-area="Synthesis">
                        <a href="#">
                            <div class="dep-img">
                                <img src="images/dep-member-img.jpg" alt="">
                            </div>
                            <div class="dep-desc">
                                <h3>Anand </h3>
                                <p>Synthesis</p>
                            </div>
                        </a>

                    </div>
                    <div class="col-lg-3 col-md-6 dep-iteam" data-area="Organic Chemistry">
                        <a href="#">
                            <div class="dep-img">
                                <img src="images/dep-member-img.jpg" alt="">
                            </div>
                            <div class="dep-desc">
                                <h3>John Doe</h3>
                                <p>Organic Chemistry</p>
                            </div>
                        </a>
                    </div>
                    <!-- Add more members as needed -->
                </div>
            </div>
        </div>
    </div>
    <script>
        function filterMembers() {
            var select = document.getElementById("research-topics");
            var selectedArea = select.value;
            var members = document.getElementById("members-list").getElementsByClassName("dep-iteam");

            for (var i = 0; i < members.length; i++) {
                if (selectedArea === "All" || members[i].getAttribute("data-area") === selectedArea) {
                    members[i].style.display = "block";
                } else {
                    members[i].style.display = "none";
                }
            }
        }

        // Run filterMembers on page load to show initial selection
        document.addEventListener("DOMContentLoaded", filterMembers);
    </script>
</body>

</html>
<div class="become-insturctor">
    <div class="container flex">
        <div class="cont-left">
            <h3>Like to become an instructor?</h3>
            <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit,</p>
        </div>
        <div class="cont-right">
            <a href="#">GET STRATED NOW</a>
        </div>
    </div>
</div>
</div>


@endsection