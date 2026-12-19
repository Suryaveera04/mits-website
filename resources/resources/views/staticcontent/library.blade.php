@extends('layouts.app')
@section('content')
<!-- HTML Content Add-->
<div class="inner-banner">
    <img src="images/inner-banner.jpg" alt="">
    <h1>Library</h1>
</div>
<div class="ex-center">
    <div class="container">
        <div class="submenu border-bottom pb-3">
            <ul class="d-flex flex-start" id="library-tabs">
                <li>
                    <a href="#tab-1" class="active" data-tab="tab-1">Home</a>
                </li>
                <li>
                    <a href="#tab-2" data-tab="tab-2">Library Resources</a>
                </li>
                <li>
                    <a href="#tab-3" data-tab="tab-3">E-Journals</a>
                </li>
                <li>
                    <a href="#tab-4" data-tab="tab-4">Achievements</a>
                </li>
                <li>
                    <a href="#tab-5" data-tab="tab-5">Events </a>
                </li>
                <li>
                    <a href="#tab-6" data-tab="tab-6">Contact</a>
                </li>
            </ul>
        </div>
    </div>
</div>
<div class="library-section tabs-content active" id="tab-1">
    <div class="container">
        <div class="library-flex">
            <div class="left">
                <div class="heading">About Central <span>library</span></div>
            </div>
            <!--<div class="right">
                    <a href="http://172.16.0.250/gdlc/" class="degital-btn">Digital Library</a>
                    <a href="https://mits.ac.in/ugc-autonomous-exam-portal" class="previous-btn">Previous Year's Question Papers</a>
                </div> -->
        </div>
        <div class="contents">
            <p>The library operations such as circulation section, cataloguing section are fully automated using SOUL
                2.0 ILMS software developed by INFLIBINET, Ahmedabad. The reading materials are classified under the
                Dewey Decimal Classification Scheme (23rd edition) The students, teaching faculty and staff are issued a
                single barcode membership
                cum library identity card. The user of the Library can use the same identity card for borrowing books.
            </p>
            <p>The library started its operations in 1998. It is centrally located in the institution with an area of
                1626 sq. mts. It can accommodate more than 500 students/users at a time. The library has a vast
                collection of 61,086 volumes of books with 9,882 titles. There are 587 Back Volumes, 3382 CDs and DVDs
                in the library. MITS subscribed to 147 Print Journals for all the disciplines. The visitors can access
                to 15,410 online Journals and 1,38,821 E-Books in the library.
            </p>
            <p>The institution has developed a state-of-the-art digital Library with Wi-Fi Connectivity. It has
                automated all its services through web-based Library Information Management System Software SOUL 2.0.
                The library provides several services such as open access, lending of books, reference service,
                WEB OPAC etc. It also provides facilities like SC-ST book bank facility, reprographic facility, inter
                library loan facilities. The librarian gives user orientation to users every year for the new batch of
                students. The library is equipped with 31 computers. All these computers are connected to internet with
                84 mbps speed in order to provide various digital mode library services.</p>
            <ul>
                <li>Name of the ILMS Software : Soul (Software for University Libraries)</li>
                <li>Nature of Automation (fully or partially) : Fully</li>
                <li>Version : 2.0.0.11</li>
                <li>Year of Automation : 2013</li>
                <li>Name of the Digital Library Software : GDLC</li>
                <li>Remote Access : J – Gate Federated Search Engine</li>
                <li>Anti-Plagiarism : Urkund</li>
                <li>National Digital Library : Yes</li>
                <li>Swayam : Yes</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">Central Library Services</div>
            <ul>
                <li>Circulation Service</li>
                <li>Document Delivery Service</li>
                <li>Reprographic Service</li>
                <li>Reference Service</li>
                <li>Inter-Library Loan Service – (ILL – DELNET)</li>
                <li>Online Public Access Catalogue – OPAC</li>
                <li>E-Resources access, Internet Service & SMS Alert Service</li>
            </ul>
        </div>
    </div>
</div>
<!--second-tab-->
<div class="library-section tabs-content" id="tab-2">
    <div class="container">
        <div class="library-flex">
            <div class="left">
                <div class="heading">Library <span>Resources</span></div>
            </div>
            <!--<div class="right">
                    <a href="http://172.16.0.250/gdlc/" class="degital-btn">Digital Library</a>
                    <a href="https://mits.ac.in/ugc-autonomous-exam-portal" class="previous-btn">Previous Year's Question Papers</a>
                </div>-->
        </div>
        <div class="contents">
            <table>
                <tr>
                    <th>S.No</th>
                    <th>Library Collection</th>
                    <th>Total Number</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Number of Volumes</td>
                    <td>61,086</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Number of Titles</td>
                    <td>9,882</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>National Journals Print</td>
                    <td>147</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>International (On-line)</td>
                    <td>15,410</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>On Line Data Bases</td>
                    <td>6</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>E-Books</td>
                    <td>1,38,821</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>CD Collection</td>
                    <td>3,382</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Special Collection</td>
                    <td>850</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Back Volumes</td>
                    <td>587</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Daily News Papers</td>
                    <td>14</td>
                </tr>
            </table>
        </div>
        <div class="contents">
            <div class="heading">E-Resources Access:</div>
            <ul>
                <li>IEEE : All Society Periodicals Package - 169</li>
                <li>ASME : American Society for Mechanical Engineering - 29</li>
                <li>NPTEL : National Programme on Technology Enhanced Learning (Open source online video lectures) 390
                    Videos</li>
                <li>E-Books : 1,38,821 (GDLL, N-LIST, DELNET)</li>
                <li>SPRINGER : 776</li>
                <li>J- GATE : 4285</li>
                <li>EBSCO : 1510 (Management Collections)</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">Library Hours:</div>
            <div class="subheading">Reading Hours</div>
            <ul>
                <li>All Working Days : 8 am – 8 pm</li>
                <li>All Working Days (During Examinations) : 8 am – 9 pm</li>
                <li>Public Holidays : 9 am – 5 pm</li>
            </ul>
            <div class="subheading">Book Issue and Return</div>
            <ul>
                <li>All Working Days : 8:30 am – 6:00 pm</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">Books Issue</div>
            <table class="book-table">
                <tr>
                    <th>Category</th>
                    <th>Books Allowed</th>
                    <th>Duration</th>
                    <th>Penalty</th>
                </tr>
                <tr>
                    <td>Faculty</td>
                    <td>6</td>
                    <td>Semester</td>
                    <td>Nil</td>
                </tr>
                <tr>
                    <td>Under Graduates</td>
                    <td>4</td>
                    <td>14 Days</td>
                    <td>Rs.01/- after due date</td>
                </tr>
                <tr>
                    <td>Post Graduates</td>
                    <td>6</td>
                    <td>14 Days</td>
                    <td>Rs.01/- after due date</td>
                </tr>
            </table>
            <h4>PLINTH AREA : 1626 Sq.mts</h4>
            <h4>SEATING CAPACITY : 350</h4>
        </div>
        <div class="contents">
            <div class="heading">STAFF:</div>
            <ul>
                <li>The library is handled by a Librarian, assisted by: Two Assistant Librarians,
                    One Library Assistant, One Computer Operator, One Record Assistant, and four Attendants.</li>
                <li> Library staff is encouraged to participate in seminars, workshops, training programs, and
                    conferences. (Annexure A)</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">REPROGRAPHY FACILITY:</div>
            <ul>
                <li>Reprography facility is available for Library purposes at a subsidized rate (0.60np per page).</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">DELNET:</div>
            <ul>
                <li>Library is part of the “DEVELOPING LIBRARY NETWORK (DELNET)”. Whenever a book is not available in
                    the library, the document is obtained from DELNET through Inter Library Loan (ILL).</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">BOOK BANK COLLECTION:</div>
            <ul>
                <li>Book Bank accounts for a seizable number of books. The S.C. and S.T. students are eligible to borrow
                    from this collection. This extra facility has been found to be of immense value.</li>
            </ul>
        </div>
        <div class="contents">
            <div class="heading">DEPARTMENTAL LIBRARIES:</div>
            <ul>
                <li>Besides the central library, each department maintains a small collection consisting of frequently
                    used materials by staff and students.</li>
            </ul>
        </div>
    </div>
</div>
<!--third-tab-->
<div class="library-section tabs-content" id="tab-3">
    <div class="container">
        <div class="library-flex">
            <div class="left">
                <div class="heading">E-Journals</div>
            </div>
            <!-- <div class="right">
                    <a href="http://172.16.0.250/gdlc/" class="degital-btn">Digital Library</a>
                    <a href="https://mits.ac.in/ugc-autonomous-exam-portal" class="previous-btn">Previous Year's Question Papers</a>
                </div>-->
        </div>
        <div class="contents">
            <table class="journals-table">
                <tr>
                    <th>S.No</th>
                    <th>Publisher Name</th>
                    <th>Login Details</th>
                    <th>Subject</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>IEEE (All Societies)</td>
                    <td><a href="http://www.ieee.org/ieeexplore">http://www.ieee.org/ieeexplore</a></td>
                    <td>CSE, MEC,EEE,ECE</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>ASME</td>
                    <td><a
                            href="http://asmedigitalcollection.asme.org/journals.aspx">http://asmedigitalcollection.asme.org/journals.aspx</a>
                    </td>
                    <td>ME</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>SPRINGER</td>
                    <td><a href="www.springerlink.com">www.springerlink.com</a></td>
                    <td>EEC & ME</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>ELSEVIER (Science Direct)</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>CSE & Engg</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Mc GRAW HILL</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>ALL Subjects</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>J-GATE</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>"Engineering & Technology,Library & Information Sciences" </td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>N-list</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>All Subjects</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Delnet</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>E-Journals & E-books</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Sage Publications</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>Global Business Review,Intl Jnl of Rural Mgmt,Jnl of Entrepreneurship,South Asia Economic
                        Journal</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Knimbus (1 Click) (Platform for many Journal)</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>1 Click for all e-journals</td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>NPTEL</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>All Subjects</td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>indianjournals.com</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>The Journal of Indian Management & Strategy</td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>DALAL STREET</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>MANAGEMENT</td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>MBCET Link</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>ENGG. E-BOOKS</td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>Electronics For You</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td>(Magazine)</td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Spoken English</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td></td>
                </tr>
                <tr>
                    <td>17</td>
                    <td>Engg. E-books</td>
                    <td><a href="http://www.sciencedirect.com">http://www.sciencedirect.com</a></td>
                    <td></td>
                </tr>
            </table>
        </div>
    </div>
</div>
<!--fourth-tab<!--
    <div class="library-section tabs-content" id="tab-4">
        <div class="container">
            <div class="library-flex">
                <div class="left">
                    <div class="heading">Achievements</div>
                </div>
                <!--<div class="right">
                    <a href="http://172.16.0.250/gdlc/" class="degital-btn">Digital Library</a>
                    <a href="https://mits.ac.in/ugc-autonomous-exam-portal" class="previous-btn">Previous Year's Question Papers</a>
                </div>-->
</div>
<div class="contents">
    <div class="achive-flex">
        <div class="left">
            <ul>
                <li>Dr. P. Rama Murthy Librarian I/c & Mr. G. Sudheer Babu attended One Day Workshop on Consortium of
                    Library
                    Resources and DELNET Services organized by Directorate of Faculty Development & IQAC, JNTUA,
                    Ananthapur on 8th May, 2019.</li>
                <li>Mr. L. Husman & Mr. J. Bharat Kumar attended One-Day National Workshop on “DELNET: Resources,
                    Services & Facilities” organised
                    by JSS Academy of Technical Education, Bangalore on 7th May 2013.</li>
                <li>Mr. L. Husman & Mr. J. Bharat Kumar attended Participated in TWO DAY NATIONAL LEVEL WORKSHOP ON
                    “LIBRARY & AUTOMATION " Organized
                    by Sree Vidyanikethan Engineering College, Sree Sainath Nagar, Tirupathi - 517102, A. P. on 19th -
                    20th January 2013.</li>
            </ul>
        </div>
        <div class="right">
            <img src="images/acievement-image.png" alt="">
        </div>
    </div>
</div>
</div>
</div>
<!--fifth-tab-->
<div class="library-section tabs-content" id="tab-5">
    <div class="container">
        <div class="library-flex">
            <div class="left">
                <div class="heading">Events</div>
            </div>
            <div class="right">
                <a href="" class="degital-btn">Digital Library</a>
                <a href="" class="previous-btn">Previous Year's Question Papers</a>
            </div>
        </div>
        <div class="contents">
            <div class="events-flex">
                <div class="event-box">
                    <div class="event-img">
                        <img src="images/event-img1.png" alt="">
                    </div>
                    <div class="detail">
                        <p>An Awareness Program on J-Gate Online Journals was organised by the Library</p>
                        <div class="date"><i class="fa fa-calendar"></i> 25th April, 2019</div>
                        <a href="images/J-Gate online journals-min.pdf" class="click-link" target="_blank">Click here
                            for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>
                    </div>
                </div>
                <!--<div class="event-box">-->
                <!--    <div class="event-img">-->
                <!--        <img src="images/event-img2.png" alt="">-->
                <!--    </div>-->
                <!--    <div class="detail">-->
                <!--        <p>An Awareness Program on J-Gate Online Journals was organised by the Library</p>-->
                <!--        <div class="date"><i class="fa fa-calendar"></i> 25th April, 2019</div>-->
                <!--        <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="event-box">-->
                <!--    <div class="event-img">-->
                <!--        <img src="images/event-img3.png" alt="">-->
                <!--    </div>-->
                <!--    <div class="detail">-->
                <!--        <p>An Awareness Program on J-Gate Online Journals was organised by the Library</p>-->
                <!--        <div class="date"><i class="fa fa-calendar"></i> 25th April, 2019</div>-->
                <!--        <a href="" class="click-link">Click here for Report on Event <i class="fa-solid fa-arrow-right-long"></i></a>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>
    </div>
</div>
<!--six-tab-->
<div class="library-section tabs-content" id="tab-6">
    <div class="container">
        <div class="library-flex">
            <div class="left">
                <div class="heading">Contact <span>Us</span></div>
            </div>
            <div class="right">
                <a href="http://172.16.0.250/gdlc/" class="degital-btn">Digital Library</a>
                <a href="https://mits.ac.in/ugc-autonomous-exam-portal" class="previous-btn">Previous Year's Question
                    Papers</a>
            </div>
        </div>
        <div class="contents">
            <div class="contact-detail">
                <p><span>Dr. P. Rama Murthy</span> I/c Librarian</p>
                <p> Madanapalle Institute of Technology & Science
                    Post Box No: 14, Kadiri Road, Angallu
                    Madanapalle-517325, Andhra Pradesh</p>
                <p><span>Phone:</span>+91-8571-280255; 280706</p>
                <p><span>Email:</span>librarian@mits.ac.in</p>
            </div>
        </div>
    </div>
</div>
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


@endsection