@extends('layouts.app')
@section('content')
    <!-- HTML Content Add-->
    <div class="inner-banner">
        <img src="images/inner-banner.jpg" alt="">
        <h1> Sanctioned Research Projects</h1>
    </div>
    <style>
        .Sanctioned h3 {
            padding: 40px 0px 0px;
        }

        .Sanctioned-hor a {
            margin: 10px 10px 0px 0px;
        }

        .Sanctioned-ver {
            margin-top: 40px;
        }

        .Sanctioned-ver li {
            width: 30%;
        }

        .Sanctioned .heading {
            margin-bottom: 40px;
        }
    </style>
    <div class="cse-section reserach-section Sanctioned">
        <div class="container">
            <div class="heading"> Sanctioned Research Projects</div>
            <a href="https://mits.ac.in/assets/pdf/research/Sanctioned Research Projects.pdf" class="red-bg-btn"
                target="_blank">Sponsored Research Projects</a>
            <h3>Year Wise</h3>
            <div class="d-flex flex-wrap Sanctioned-hor">

                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2024-25.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2024-25</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2023-24.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2023-24</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2022-23.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2022-23</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2021-22.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2021-22</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2020-21.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2020-21</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2019-20.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2019-20</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2018-19.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2018-19</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2017-18.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2017-18</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2016-17.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2016-17</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2015-16.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2015-16</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2014-15.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2014-15</a>
                <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2013-14.pdf" target="_blank"
                    class="red-bg-btn">Academic Year 2013-14</a>


            </div>

            <!-- <h3> Department wise</h3>

    <div class="d-flex flex-wrap Sanctioned-hor">

    <a href="https://mits.ac.in/cseresearch-project" target="_blank" class="red-bg-btn" >CSE</a>
    <a href="https://mits.ac.in/eceresearch-project" target="_blank" class="red-bg-btn" >ECE</a>
    <a href="https://mits.ac.in/eeeresearch-project" target="_blank" class="red-bg-btn" >EEE</a>
    <a href="https://mits.ac.in/meresearch-project" target="_blank" class="red-bg-btn" >ME</a>
    <a href="https://mits.ac.in/eflresearch-project" target="_blank" class="red-bg-btn" >E &amp; FL</a>
    <a href="https://mits.ac.in/mathsresearch-project" target="_blank" class="red-bg-btn" >MATHS</a>
    <a href="https://mits.ac.in/physicsresearch-project" target="_blank" class="red-bg-btn" >PHY</a>
    <a href="https://mits.ac.in/chemistryresearch-project" target="_blank" class="red-bg-btn" >CHEM</a>
    <a href="https://mits.ac.in/computerapplicationsresearch-project" target="_blank" class="red-bg-btn" >CA</a>
    <a href="https://mits.ac.in/managementstudiesresearch-project" target="_blank" class="red-bg-btn" >MS</a>

    </div> -->

        </div>
    </div>


    <!-- <div class="cse-section tabs-content" id="tab66">
        <div class="container">
            <div class="heading">
    <div class="subheading">
    <p>&nbsp;</p>

    <div class="program-list">
    <div class="faculty-table">
    <h3><strong>Sponsored Research Projects</strong></h3>

    <ul>

        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2023-24.pdf" target="_blank" class="red-bg-btn" >Academic Year 2023-24</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2022-23.pdf" target="_blank" class="red-bg-btn" >Academic Year 2022-23</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2021-22.pdf" target="_blank" class="red-bg-btn" >Academic Year 2021-22</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2020-21.pdf" target="_blank" class="red-bg-btn" >Academic Year 2020-21</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2019-20.pdf" target="_blank" class="red-bg-btn" >Academic Year 2019-20</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2018-19.pdf" target="_blank" class="red-bg-btn" >Academic Year 2018-19</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2017-18.pdf" target="_blank" class="red-bg-btn" >Academic Year 2017-18</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2016-17.pdf" target="_blank" class="red-bg-btn" >Academic Year 2016-17</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2015-16.pdf" target="_blank" class="red-bg-btn" >Academic Year 2015-16</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2014-15.pdf" target="_blank" class="red-bg-btn" >Academic Year 2014-15</a>
        <a href="https://mits.ac.in/assets/pdf/research/Research Projects 2013-14.pdf" target="_blank" class="red-bg-btn" >Academic Year 2013-14</a>

    </ul>
    </div>
    </div>

    <p>&nbsp;</p>
    </div>
    </div>
        </div>
    </div> -->



    </main>


@endsection