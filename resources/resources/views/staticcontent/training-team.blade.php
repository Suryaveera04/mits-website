@extends('layouts.app1')
@section('content')
        <!-- HTML Content Add-->

        <div class="inner-banner">

                <img src="https://mits.ac.in/public/uploads/ugc/inner-banner.jpg" alt="">

                <h1> Training-Team</h1>

        </div>
        <div class="container">
                <div class="faculty-table">
                        <table>
                                <thead>
                                        <tr>
                                                <th style="text-align:justify">S.No</th>
                                                <th style="text-align:justify">Name of Faculty</th>
                                                <th style="text-align:justify">Qualification & University</th>
                                                <th style="text-align:justify">Designation</th>
                                                <th style="text-align:justify">Department</th>
                                                <th style="text-align:justify">View Profile</th>
                                        </tr>
                                </thead>
                                <tbody>
                                        <!-- <tr>
                                                                                                                                                                                                                                <td>1</td>
                                                                                                                                                                                                                                <td>Dr. Bremananth Ramachandran</td>
                                                                                                                                                                                                                                <td>Ph.D. (Sri Venkateswara University)</td>
                                                                                                                                                                                                                                <td>Professor & Dean Training & Skill Development </td>
                                                                                                                                                                                                                                <td>MCA</td>
                                                                                                                                                                                                                                <td><a href="https://mits.ac.in/facultyprofile/740" target="_blank">View
                                                                                                                                                                                                                                                Profile</a></td>
                                                                                                                                                                                                                        </tr>

                                                                                                                                                                                                                        <tr>
                                                                                                                                                                                                                                <td>1</td>
                                                                                                                                                                                                                                <td>Dr. V. Jayarprakasan</td>
                                                                                                                                                                                                                                <td>Ph.D. (JNTUA, Ananthapuramu)</td>
                                                                                                                                                                                                                                <td>Associate Professor & Associate Dean-Training & Skill Development </td>
                                                                                                                                                                                                                                <td>ECE</td>
                                                                                                                                                                                                                                <td><a href="https://mits.ac.in/facultyprofile/751" target="_blank">View
                                                                                                                                                                                                                                                Profile</a></td>
                                                                                                                                                                                                                        </tr> -->
                                        <!-- <tr>
                                                                                                                        <td>1</td>
                                                                                                                        <td>Dr. V. Jayarprakasan</td>
                                                                                                                        <td>Ph.D. (JNTUA, Ananthapuramu)</td>
                                                                                                                        <td>Associate Professor & Associate Dean-Training & Skill Development </td>
                                                                                                                        <td>ECE</td>
                                                                                                                        <td><a href="https://mits.ac.in/facultyprofile/751" target="_blank">View
                                                                                                                                        Profile</a></td>
                                                                                                                </tr> -->
                                        <tr>
                                                <td>1</td>
                                                <td>Dr. V. Chandra Sekhar</td>
                                                <td>Ph.D. (IIIT, SriCity)</td>
                                                <td>Professor of Practice & Technical Training - Head </td>
                                                <td>CSE - AI and ML</td>
                                                <td><a href="https://mits.ac.in/facultyprofile/1130" target="_blank">View
                                                                Profile</a></td>
                                        </tr>
                                        <tr>
                                                <td>2</td>
                                                <td>Dr. K. Dasthagiri Basha</td>
                                                <td>Ph.D. (Sri Venkateswara University)</td>
                                                <td>Quatitative / Reasoning Aptitude Trainer</td>
                                                <td>MBA</td>
                                                <td><a href="https://mits.ac.in/facultyprofile/284" target="_blank">View
                                                                Profile</a></td>
                                        </tr>

                                        <!-- <tr>
                                                                                                        <td>2</td>
                                                                                                        <td>Dr. S. V. Rasajna</td>
                                                                                                        <td>Ph.D. (Andhra University)</td>
                                                                                                        <td>Soft Skills Trainer</td>
                                                                                                        <td>E & FL</td>
                                                                                                        <td><a href="https://mits.ac.in/facultyprofile/598" target="_blank">View
                                                                                                                        Profile</a></td>
                                                                                                </tr> -->
                                        <!-- <tr>
                                                                                                        <td>3</td>
                                                                                                        <td>Dr. Anusha Bharath</td>
                                                                                                        <td>Ph.D. (University of Mysore)</td>
                                                                                                        <td>Soft Skills & Verbal Trainer</td>
                                                                                                        <td>E & FL</td>
                                                                                                        <td><a href="https://mits.ac.in/facultyprofile/717" target="_blank">View
                                                                                                                        Profile</a></td>
                                                                                                </tr> -->

                                        <tr>
                                                <td>3</td>
                                                <td>Dr. Rajesh Thulasidass</td>
                                                <td>Ph.D. (Annamalai University)</td>
                                                <td>Verbal Trainer</td>
                                                <td>E & FL</td>
                                                <td><a href="https://mits.ac.in/facultyprofile/699" target="_blank">View
                                                                Profile</a></td>
                                        </tr>
                                        <tr>
                                                <td>4</td>
                                                <td>Mr. Anandakumar. V</td>
                                                <td>M.A., M.Phil. (Bharathidasan University)</td>
                                                <td>Verbal & Soft Skills Trainer</td>
                                                <td>E & FL</td>
                                                <td><a href="https://mits.ac.in/348.html" target="_blank">View
                                                                Profile</a></td>
                                        </tr>
                                        <tr>
                                                <td>5</td>
                                                <td>Mr. T. Rama Mohan</td>
                                                <td> M.A., M.Phil. (Madurai Kamaraj University)</td>
                                                <td>Verbal & Soft Skills Trainer</td>
                                                <td>E & FL</td>
                                                <td><a href="https://mits.ac.in/423.html" target="_blank">View
                                                                Profile</a></td>
                                        </tr>
                                        <tr>
                                                <td>6</td>
                                                <td>Mr. Darshan. B. V</td>
                                                <td>M.Tech. (University BDT College of Engineering)</td>
                                                <td>Quatitative / Reasoning Aptitude Trainer</td>
                                                <td>ME</td>
                                                <td><a href="https://mits.ac.in/facultyprofile/492" target="_blank">View
                                                                Profile</a></td>
                                        </tr>

                                        <tr>
                                                <td>7</td>
                                                <td>Mr. A. Naveen Chandra</td>
                                                <td>M.Sc., M.Tech. (Nagarjuna University)</td>
                                                <td>Aptitude & Reasoning Trainer</td>
                                                <td>MCA</td>
                                                <td><a href="https://mits.ac.in/facultyprofile/487" target="_blank">View
                                                                Profile</a></td>
                                        </tr>
                                        <!-- <tr>
                                                                                                                                                                        <td>8</td>
                                                                                                                                                                        <td>Mr. Divjyot Singh Puri</td>
                                                                                                                                                                        <td>M.E. (NITTTR, Punjab University)</td>
                                                                                                                                                                        <td>Aptitude Trainer</td>
                                                                                                                                                                        <td>CSE</td>
                                                                                                                                                                        <td><a href="https://mits.ac.in/facultyprofile/549" target="_blank">View
                                                                                                                                                                                        Profile</a></td>
                                                                                                                                                                </tr> -->
                                        <tr>
                                                <td>8</td>
                                                <td>Mr. Chollangi Venkata Ramu</td>
                                                <td>M.Tech. (JNTU Kakinada)</td>
                                                <td>Aptitude Trainer</td>
                                                <td>EEE</td>
                                                <td><a href="https://mits.ac.in/641.html" target="_blank">View
                                                                Profile</a></td>
                                        </tr>
                                        <tr>
                                                <td>9</td>
                                                <td>Mr. Shaik Tipu Rahaman</td>
                                                <td>M.Tech., M.Sc. (SVIST Kadapa)</td>
                                                <td>Aptitude Trainer</td>
                                                <td>ECE</td>
                                                <td><a href="https://mits.ac.in/facultyprofile/797" target="_blank">View
                                                                Profile</a></td>
                                        </tr>


                                        <tr>
                                                <td>10</td>
                                                <td>Mrs. V. Srilatha</td>
                                                <td>M.B.A. (JNTU Anantapur) </td>
                                                <td>AAO</td>
                                                <td>Training</td>
                                                <td><a href="#" target="_blank">View
                                                                Profile</a></td>
                                        </tr>

                                </tbody>
                        </table>
                </div>

                <br><br><br><br><br><br>

@endsection