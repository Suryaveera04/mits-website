@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>IBM</h1>
</div>
<div class="dcm">
    <div class="container">
        <div class="submenu border-bottom pb-3">
            <ul class="d-flex flex-start" id="library-tabs">
                <li>
                    <a href="#tab-1" data-tab="tab-1" class="active">IBM</a>
                </li>
                <li>
                    <a href="#tab-2" data-tab="tab-2">IBM-DB2</a>
                </li>
                <li>
                    <a href="#tab-3" data-tab="tab-3">IBM-RAD</a>
                </li>
                <li>
                    <a href="#tab-4" data-tab="tab-4">IBM-LOTUS</a>
                </li>
                <li>
                    <a href="#tab-5" data-tab="tab-5">IBM-RFT</a>
                </li>
                <li>
                    <a href="#tab-6" data-tab="tab-6">IBM-TDS</a>
                </li>
                <li>
                    <a href="#tab-7" data-tab="tab-7">IBM-WID</a>
                </li>

            </ul>
        </div>
    </div>
</div>
<div class="cse-section">
    <div class="container">
        <div class="dce-flex">
            <div class="left">
                <!--Home Content-->
                <div class="tabs-content active" id="tab-1">
                    <div class="owl-carousel owl-theme ncc-slide">
                        <div class="item">
                            <div class="slied-details">
                                <img width="100%" src="https://mits.ac.in/assets/images/DSC_9960-min.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="heading">
                        <div class="subheading">
                            <div class="program-list">
                                <div class="faculty-table">
                                    <div class="heading mb-3">About Us</div>
                                    <p>The IBM Software Center of Excellence would provide the following benefits</p>
                                    <div class="program-list">
                                        <ul>
                                            <li>Increasing the skill sets of the faculty and students</li>
                                            <li>Improving the quality of technical education</li>
                                            <li>Increasing the employability of students</li>
                                            <li>Placing the college in a leadership position</li>
                                        </ul>
                                    </div>
                                    <h3 style="text-align:justify"><span
                                            style="color:#09086f"><strong>Events</strong></span></h3>

                                    <ul>
                                        <li style="text-align:justify">The IBM Digital Developer Conference was held on
                                            09th November 2019.</br>
                                            <a href="https://mits.ac.in/assets/pdf/ibm/IBM Digital Conference.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </li>
                                        <li style="text-align:justify">IBM TGMC Workshop was Organized by Department of
                                            Computer Science &amp; Engg on 20 January 2016.</br>
                                            <a href="https://mits.ac.in/assets/pdf/ibm/IBM TGMC Workshop Jan 2016.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </li>
                                        <li style="text-align:justify">IBM awards Madanapalle Institute of Technology
                                            &amp; Science as one of the top 50 colleges of the country.</br>
                                            <a href="https://mits.ac.in/assets/pdf/ibm/IBM awards MITS.pdf"
                                                target="_blank">Click here for Report on Event</a><br />
                                            <!-- <a href="https://www.facebook.com/media/set/?set=a.552476441519361.1073741984.335168289916845&amp;type=1" target="_blank">Click here for Event Gallery</a></li> -->
                                        <li style="text-align:justify">One day workshop on IBM-Worklight held on Jan 30,
                                            2014.</br>
                                            <a href="https://mits.ac.in/assets/pdf/ibm/ONE DAY WORKSHOP ON WORKLIGHT.pdf"
                                                target="_blank">Click here for Report on Event</a>
                                        </li>
                                    </ul>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Ends Here-->

                <!--Scholarship Content-->
                <div class="tabs-content" id="tab-2">
                    <div class="heading mb-3">Objectives of the TLC are:Data Base 2 (DB2)</div>
                    <p>DB2 is a family of relational database management system (RDBMS) products from IBM that serve a
                        number of different operating system platforms. According to IBM, DB2 leads in terms of database
                        market share and performance. Although DB2 products are offered for UNIX-based systems and
                        personal computer operating systems, DB2 trails Oracle's database products in UNIX-based systems
                        and Microsoft's Access in Windows systems.</p>
                    <p>OS/390 and VM operating systems and its mid-range AS/400 systems, IBM offers DB2 products for a
                        cross-platform spectrum that includes UNIX-based Linux, HP-UX, Sun Solaris, and SCO UnixWare;
                        and for its personal computer OS/2 operating system as well as for Microsoft's Windows 2000 and
                        earlier systems. DB2 databases can be accessed from any application program by using Microsoft's
                        Open Database Connectivity (ODBC) interface, the Java Database Connectivity (JDBC) interface, or
                        a CORBA interface broker.</p>

                    <!--Ends Here-->
                </div>

                <div class="tabs-content" id="tab-3">
                    <div class="heading mb-3">Rapid Application Development Base (RAD)</div>
                    <p>Rapid application development (RAD) is a software development methodology that uses minimal
                        planning in favor of rapid prototyping. The "planning" of software developed using RAD is
                        interleaved with writing the software itself. The lack of extensive pre-planning generally
                        allows software to be written much faster, and makes it easier to change requirements.</p>
                    <p>In rapid application development, structured techniques and prototyping are especially used to
                        define users' requirements and to design the final system. The development process starts with
                        the development of preliminary data models and business process models using structured
                        techniques. In the next stage, requirements are verified using prototyping, eventually to refine
                        the data and process models. These stages are repeated iteratively; further development results
                        in "a combined business requirements and technical design statement to be used for constructing
                        new systems".</p>
                    <p>RAD approaches may entail compromises in functionality and performance in exchange for enabling
                        faster development and facilitating application maintenance.</p>
                </div>
                <!--Forms-->
                <div class="tabs-content" id="tab-4">
                    <div class="heading mb-3">Lotus Domino</div>
                    <p>Lotus Domino is an IBM server product that provides enterprise-grade e-mail, collaboration
                        capabilities, and a custom application platform. Domino began life as Lotus Notes Server, the
                        server component of Lotus Development Corporation's client-server messaging technology. It can
                        be used as an application server for Lotus Notes applications and/or as a web server. It also
                        has a built-in database system in the format of NSF. Its directory services can be used for
                        authentication purposes as well.</p>
                    <p>The Lotus Domino server can provide multiple services. The core services include:</p>
                    <div class="program-list">
                        <ul>
                            <li>Email server (supporting Lotus Notes, POP3, IMAP, web browser and Outlook clients and
                                SMTP support)</li>
                            <li>Applications server (the Lotus Notes client provides the runtime)</li>
                            <li>Web server (Lotus Notes data or other surfaced via a web browser)</li>
                            <li>Database server (Notes Storage Facility)</li>
                            <li>Directory server (LDAP)</li>
                        </ul>
                    </div>
                </div>
                <!--Ends-->


                <!--Events-->

                <div class="tabs-content" id="tab-5">
                    <div class="heading mb-3">IBM Rational Functional Tester</div>
                    <p>IBM Rational Functional Tester is software test automation tool used by quality assurance teams
                        to perform automated regression testing. Testers create scripts by using a test recorder which
                        captures a user's actions against their application under test. The recording mechanism creates
                        a test script from the actions. The test script is produced as either a Java or Visual Basic.net
                        application, and with the release of version 8.1, is represented as a series of screen shots
                        that form a visual story board. Testers can edit the script using standard commands and syntax
                        of these languages, or by acting against the screen shots in the story board. Test scripts can
                        then be executed by Rational Functional Tester to validate application functionality. Typically,
                        test scripts are run in a batch mode where several scripts are grouped together and run
                        unattended.</p>
                    <p>During the recording phase, the user must introduce verification points. Verification points
                        capture an expected system state, such as a specific value in a field, or a given property of an
                        object, such as enabled or disabled. During playback, any discrepancies between the baseline
                        captured during recording and the actual result achieved during playback are noted in the
                        Rational Functional Tester log. The tester can then review the log to determine if an actual
                        software bug was discovered.</p>
                </div>
                <!--Ends Here-->
                <div class="tabs-content" id="tab-6">
                    <div class="heading mb-3">IBM Tivoli Directory Server (ITDS)</div>
                    <p>IBM Tivoli Directory Server (ITDS), formerly known as IBM Directory Server, is an IBM
                        implementation of the Lightweight Directory Access Protocol, and is part of the IBM Tivoli
                        Identity &amp; Access Management portfolio.</p>
                    <p>IBM Tivoli Directory Server is a powerful, security-rich and standards-compliant enterprise
                        directory for corporate intranets and the Internet. Directory Server is built to serve as the
                        identity data foundation for rapid development and deployment of Web applications and security
                        and identity management initiatives by including strong management, replication and security
                        features.</p>
                    <p>Several authentication methods are available with IBM Tivoli Directory Server, beyond basic
                        usernames and passwords. ITDS supports digital certificate-based authentication, the Simple
                        Authentication and Security Layer (SASL), Challenge-Response Authentication Mechanism MD5
                        (CRAM-MD5), and Kerberos authentication.</p>
                    <p>IBM Tivoli Directory Server is a powerful LDAP infrastructure that provides a foundation for
                        deploying comprehensive identity management applications and advanced software architectures.
                    </p>
                </div>
                <!--Ends Here-->
                <div class="tabs-content" id="tab-7">
                    <div class="heading mb-3">WebSphere Integration Developer</div>
                    <p>WebSphere Integration Developer is the user-friendly authoring environment for end-to-end
                        integration in your SOA.</p>
                    <div class="subheading">Overview</div>
                    <p>IBM Integration Designer was announced on April 5, 2011, as the follow-on product to WebSphere
                        Dynamic Process Edition.<br /><br />If you are looking for a tool that simplifies integration
                        with visual editors and built-in test support, consider IBM Integration Designer. IBM
                        Integration Designer is a user-friendly Eclipse-based developer tool providing visual
                        drag-and-drop programming and a test environment for WebSphere ESB, WebSphere Adapters and
                        Adapter Toolkit, DataPower, and IBM Business Process Manager Advanced.</p>
                    <p>No.of students certified: 51</p>
                    <p>No.of faculty members certified: 2</p>
                </div>
                <!--Ends Here-->

            </div>
            <div class="dce-right">
                <h2 class="bg-red">News &amp; Events</h2>
                <div class="boxr">
                    <div class="border-bottom bx">
                        <div class="news-event-slide owl-carousel">
                            <div class="item">
                                <p>TECH CLUB is conducting awareness program on “Cloud Computing” on
                                    24-05-2022<br>
                                    <a href="images/techclub.jpg" target="_blank">Click here for Event Details</a><br>

                                    <a href="https://bit.ly/cloud0101" target="_blank">Click here for Event Registration
                                        Form</a>
                                </p>
                            </div>
                            <div class="item">
                                <p>"Student Independence Day Circular 2018<br>
                                    <a href="pdf/swc-Independence-day-circular.pdf" target="_blank"
                                        target="_blank">Click here for Circular Details</a>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>


                <!---Mr. S.Moulali start----->
                <h2 class="bg-red">Contact</h2>
                <div class="boxr">
                    <h3>Mrs. S. Kusuma</h3>

                    <h4>IBM Co-ordinator</h4>
                    <ul>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-location-dot"></i>
                            <p>
                                <span>Address : </span>
                                Madanapalle Institute of Technology & Science</b><br>
                                                            Deemed to be University <br>Madanapalle-Kadiri Road <br> 
                                                            kurabalakota Mandal, Madanapalle-517325 <br>Andhra Pradesh, India
                            </p>
                        </li>
                        <li class="d-flex flex-start border-bottom">
                            <i class="fa-solid fa-phone"></i>
                            <p>
                                <span>Phone : </span>
                                +91-8571-280255 (Extn: 129)
                            </p>
                        </li>
                        <li class="d-flex flex-start">
                            <i class="fa-solid fa-envelope"></i>
                            <p>
                                <span>E Mail : </span>
                                kusumas@mits.ac.in
                            </p>
                        </li>
                    </ul>
                </div>
                <!---Mr. S.Moulali end----->

            </div>
        </div>
    </div>
</div>



@endsection